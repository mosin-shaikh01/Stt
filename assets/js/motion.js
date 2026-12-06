/**
 * WebAgency motion engine.
 *
 * Needs GSAP + ScrollTrigger + SplitText and Lenis (vendored, see assets/vendor/).
 * The inline boot script in <head> sets html classes first (see inc/enqueue.php):
 * motion-ok, show-preloader, is-entering. This file adds motion-ready.
 *
 * Markup hooks:
 *   data-reveal="up|down|left|right|fade|scale|stagger"  fade/slide in on scroll
 *                                                       (stagger animates the children)
 *   data-reveal-delay="0.2"                             seconds
 *   data-split="lines|words|chars"                      masked text reveal (SplitText)
 *   data-speed="0.2"                                    parallax; positive lags behind the
 *                                                       scroll, negative runs ahead
 *   data-count="120"                                    count up; keeps the text's prefix
 *                                                       and suffix ("120+" -> 0+ ... 120+)
 *   data-magnetic="0.35"                                pull toward the pointer (strength)
 *   data-cursor="View" | "hide"                         cursor label, or hide the cursor
 *   data-no-transition                                  on a link (or ancestor): skip the
 *                                                       page transition
 *   .card                                               spotlight follows the pointer (--mx/--my)
 *   .marquee--animate                                   speeds up with scroll velocity
 *   data-horizontal + data-horizontal-track             pinned sideways scroll (>= 60em)
 *   data-scrub-line                                     line draws in with the scroll
 *   data-clip="up|down|left|right"                      image frame wipes open (clip-path);
 *                                                       its <img> settles from a zoom
 *
 * Public API: window.webagency.lenis, .ready (Promise, resolves when the preloader
 * or entry transition is done) and the 'webagency:ready' event on document.
 *
 * With prefers-reduced-motion nothing animates, there is no smooth scroll and
 * all content shows immediately.
 */
(function () {
	'use strict';

	var root = document.documentElement;
	var api = (window.webagency = window.webagency || {});
	var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
	var finePointer = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

	/** Drop every class that hides content. */
	function showEverything() {
		root.classList.remove('motion-ok', 'show-preloader', 'is-entering', 'is-leaving');
	}

	/** Run a feature; on failure, log it and make sure nothing stays hidden. */
	function safe(name, fn) {
		try {
			fn();
		} catch (err) {
			showEverything();
			if (window.console) {
				window.console.error('[webagency] ' + name + ' failed:', err);
			}
		}
	}

	function signalReady() {
		document.dispatchEvent(new CustomEvent('webagency:ready'));
	}

	root.classList.add('motion-ready');

	if (reduceMotion || !window.gsap) {
		showEverything();
		api.ready = Promise.resolve();
		signalReady();
		return;
	}

	var gsap = window.gsap;
	var ScrollTrigger = window.ScrollTrigger;
	var SplitText = window.SplitText;
	gsap.registerPlugin.apply(gsap, [ScrollTrigger, SplitText].filter(Boolean));
	gsap.defaults({ ease: 'power3.out', duration: 1 });

	/* =========================================================
	   Smooth scroll (Lenis) synced with ScrollTrigger
	   ========================================================= */
	var lenis = null;

	safe('lenis', function () {
		if (!window.Lenis) {
			return;
		}
		lenis = new window.Lenis({
			autoRaf: false,
			lerp: 0.1,
			anchors: true, // Respects scroll-padding-top, so anchors clear the header.
			stopInertiaOnNavigate: true
		});
		if (ScrollTrigger) {
			lenis.on('scroll', ScrollTrigger.update);
		}
		gsap.ticker.add(function (time) {
			lenis.raf(time * 1000);
		});
		gsap.ticker.lagSmoothing(0);
		api.lenis = lenis;

		document.addEventListener('webagency:menu', function (e) {
			if (e.detail && e.detail.open) {
				lenis.stop();
			} else {
				lenis.start();
			}
		});
	});

	/* =========================================================
	   Preloader (first view of the session)
	   ========================================================= */
	function runPreloader(done) {
		var el = document.querySelector('.preloader');
		if (!el) {
			root.classList.remove('show-preloader');
			done();
			return;
		}

		var count = el.querySelector('.preloader__count');
		var bar = el.querySelector('.preloader__progress');
		var inner = el.querySelector('.preloader__inner');
		var state = { p: 0 };
		var render = function () {
			count.textContent = Math.round(state.p);
			gsap.set(bar, { scaleX: state.p / 100 });
		};

		if (lenis) {
			lenis.stop();
		}

		gsap.from(inner, { autoAlpha: 0, y: 16, duration: 0.6 });
		var intro = gsap.to(state, { p: 86, duration: 1.3, ease: 'power2.out', onUpdate: render });

		var loaded = new Promise(function (resolve) {
			if ('complete' === document.readyState) {
				resolve();
			} else {
				window.addEventListener('load', resolve, { once: true });
			}
		});
		var minTime = new Promise(function (resolve) {
			window.setTimeout(resolve, 1300);
		});
		var maxTime = new Promise(function (resolve) {
			window.setTimeout(resolve, 3200);
		});

		Promise.race([Promise.all([loaded, minTime]), maxTime]).then(function () {
			intro.kill();
			gsap.timeline({
				onComplete: function () {
					root.classList.remove('show-preloader');
					el.remove();
					if (lenis) {
						lenis.start();
					}
				}
			})
				.to(state, { p: 100, duration: 0.45, ease: 'power2.out', onUpdate: render })
				.to(inner, { autoAlpha: 0, y: -16, duration: 0.45, ease: 'power2.in' })
				.to(count, { autoAlpha: 0, duration: 0.3 }, '<')
				.to(el, { yPercent: -100, duration: 1, ease: 'expo.inOut' })
				.add(done, '-=0.55');
		});
	}

	/* =========================================================
	   Page transitions
	   ========================================================= */
	var panel = document.querySelector('.page-transition__panel');
	var panelMark = panel ? panel.querySelector('.page-transition__mark') : null;
	var panelCount = panel ? panel.querySelector('.page-transition__count') : null;
	var inFrame = window.self !== window.top; // Customizer preview and embeds.

	/*
	 * Loader counter under the icon. Leaving counts 0 -> 60 while the panel
	 * covers the page; the next page picks up from there (sessionStorage) and
	 * counts to 100 as it finishes loading, then the panel opens.
	 */
	var transitionCount = { p: 0 };
	var LEAVE_COUNT = 60;

	function renderCount() {
		if (panelCount) {
			panelCount.textContent = Math.round(transitionCount.p);
		}
	}

	function whenLoaded(maxWait) {
		return Promise.race([
			new Promise(function (resolve) {
				if ('complete' === document.readyState) {
					resolve();
				} else {
					window.addEventListener('load', resolve, { once: true });
				}
			}),
			new Promise(function (resolve) {
				window.setTimeout(resolve, maxWait);
			})
		]);
	}

	function runEnter(done) {
		if (!panel) {
			root.classList.remove('is-entering');
			done();
			return;
		}

		var start = LEAVE_COUNT;
		try {
			start = parseInt(window.sessionStorage.getItem('wa-count'), 10) || LEAVE_COUNT;
			window.sessionStorage.removeItem('wa-count');
		} catch (e) {
			// Storage blocked: start from the default.
		}
		transitionCount.p = start;
		renderCount();
		if (panelCount) {
			panelCount.classList.add('is-live');
		}
		var creep = gsap.to(transitionCount, { p: 94, duration: 1.4, ease: 'power1.out', onUpdate: renderCount });

		whenLoaded(1600).then(function () {
			creep.kill();
			gsap.timeline({
				onComplete: function () {
					root.classList.remove('is-entering');
					gsap.set([panel, panelMark], { clearProps: 'all' });
					if (panelCount) {
						panelCount.classList.remove('is-live');
					}
				}
			})
				.to(transitionCount, { p: 100, duration: 0.35, ease: 'power2.out', onUpdate: renderCount })
				.to(panelMark, { autoAlpha: 0, scale: 0.9, duration: 0.3, ease: 'power2.in' }, '+=0.05')
				.set(panel, { transformOrigin: 'center top' })
				.to(panel, { scaleY: 0, duration: 0.9, ease: 'expo.inOut' })
				.add(done, '-=0.5');
		});
	}

	function leaveTo(href) {
		if (root.classList.contains('is-leaving')) {
			return;
		}
		root.classList.add('is-leaving');
		try {
			window.sessionStorage.setItem('wa-transition', '1');
		} catch (e) {
			// Storage blocked: the next page simply shows without the entry animation.
		}
		if (lenis) {
			lenis.stop();
		}
		transitionCount.p = 0;
		renderCount();
		gsap.timeline({
			onComplete: function () {
				try {
					window.sessionStorage.setItem('wa-count', String(Math.round(transitionCount.p)));
				} catch (e) {
					// Ignore.
				}
				window.location.href = href;
			}
		})
			.fromTo(panel, { scaleY: 0, transformOrigin: 'center bottom' }, { scaleY: 1, duration: 0.7, ease: 'expo.inOut' })
			.fromTo(panelMark, { autoAlpha: 0, scale: 0.9 }, { autoAlpha: 1, scale: 1, duration: 0.35 }, '-=0.2')
			.to(transitionCount, { p: LEAVE_COUNT, duration: 0.85, ease: 'power1.inOut', onUpdate: renderCount }, 0);
	}

	function shouldTransition(e, link) {
		if (e.defaultPrevented || 0 !== e.button || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) {
			return false;
		}
		if ((link.target && '_self' !== link.target) || link.hasAttribute('download')) {
			return false;
		}
		if (link.closest('[data-no-transition], #wpadminbar')) {
			return false;
		}
		var url;
		try {
			url = new URL(link.href, window.location.href);
		} catch (err) {
			return false;
		}
		if (url.origin !== window.location.origin || !/^https?:$/.test(url.protocol)) {
			return false;
		}
		// Same page (hash links, or the current URL): let the browser / Lenis handle it.
		if (url.pathname === window.location.pathname && url.search === window.location.search) {
			return false;
		}
		if (/\/wp-(admin|login)|\/feed\/?$|\.(pdf|zip|rar|jpe?g|png|gif|webp|avif|svg|mp4|webm|mp3|docx?|xlsx?|pptx?|csv|txt)$/i.test(url.pathname)) {
			return false;
		}
		return true;
	}

	if (panel && !inFrame) {
		document.addEventListener('click', function (e) {
			var link = e.target.closest ? e.target.closest('a[href]') : null;
			if (link && shouldTransition(e, link)) {
				e.preventDefault();
				leaveTo(link.href);
			}
		});

		// Back/forward cache restores the page as we left it: reset the overlay.
		window.addEventListener('pageshow', function (e) {
			if (e.persisted) {
				root.classList.remove('is-leaving', 'is-entering');
				gsap.set([panel, panelMark], { clearProps: 'all' });
				if (lenis) {
					lenis.start();
				}
				try {
					window.sessionStorage.removeItem('wa-transition');
				} catch (err) {
					// Ignore.
				}
			}
		});
	}

	/* =========================================================
	   Ready: after the preloader or the entry transition
	   ========================================================= */
	var ready = new Promise(function (resolve) {
		safe('intro', function () {
			if (root.classList.contains('show-preloader')) {
				runPreloader(resolve);
			} else if (root.classList.contains('is-entering')) {
				runEnter(resolve);
			} else {
				resolve();
			}
		});
		// Never hold the page longer than this, whatever happens above.
		window.setTimeout(resolve, 5000);
	});
	api.ready = ready;

	/* =========================================================
	   Cursor
	   ========================================================= */
	function initCursor() {
		if (!finePointer) {
			return;
		}
		var cursor = document.createElement('div');
		cursor.className = 'cursor is-hidden';
		cursor.setAttribute('aria-hidden', 'true');
		cursor.innerHTML = '<span class="cursor__ring"><span class="cursor__ring-inner"><span class="cursor__label"></span></span></span><span class="cursor__dot"></span>';
		document.body.appendChild(cursor);

		var dot = cursor.querySelector('.cursor__dot');
		var ring = cursor.querySelector('.cursor__ring');
		var label = cursor.querySelector('.cursor__label');
		var dotX = gsap.quickTo(dot, 'x', { duration: 0.12, ease: 'power3' });
		var dotY = gsap.quickTo(dot, 'y', { duration: 0.12, ease: 'power3' });
		var ringX = gsap.quickTo(ring, 'x', { duration: 0.45, ease: 'power3' });
		var ringY = gsap.quickTo(ring, 'y', { duration: 0.45, ease: 'power3' });
		var interactive = 'a[href], button, [role="button"], label, summary, select, .card';

		window.addEventListener('pointermove', function (e) {
			if ('mouse' !== e.pointerType) {
				return;
			}
			cursor.classList.remove('is-hidden');
			dotX(e.clientX);
			dotY(e.clientY);
			ringX(e.clientX);
			ringY(e.clientY);
		}, { passive: true });

		document.addEventListener('pointerover', function (e) {
			var t = e.target;
			if (!t || !t.closest) {
				return;
			}
			var custom = t.closest('[data-cursor]');
			var value = custom ? custom.getAttribute('data-cursor') : '';
			var isHide = 'hide' === value;
			var hasLabel = !!value && !isHide;

			cursor.classList.toggle('is-masked', isHide);
			cursor.classList.toggle('has-label', hasLabel);
			cursor.classList.toggle('is-hover', !value && !!t.closest(interactive));
			if (hasLabel) {
				label.textContent = value;
			}
		});

		root.addEventListener('mouseleave', function () {
			cursor.classList.add('is-hidden');
		});
		window.addEventListener('pointerdown', function () {
			cursor.classList.add('is-down');
		});
		window.addEventListener('pointerup', function () {
			cursor.classList.remove('is-down');
		});
	}

	/* =========================================================
	   Magnetic elements
	   ========================================================= */
	function initMagnetic() {
		if (!finePointer) {
			return;
		}
		gsap.utils.toArray('[data-magnetic]').forEach(function (el) {
			var strength = parseFloat(el.getAttribute('data-magnetic')) || 0.35;
			var inner = el.querySelector('.btn__label') || el.querySelector('.btn__icon') || el.querySelector(':scope > span:not(.screen-reader-text)');
			var opts = { duration: 0.7, ease: 'power3' };
			var x = gsap.quickTo(el, 'x', opts);
			var y = gsap.quickTo(el, 'y', opts);
			var ix = inner ? gsap.quickTo(inner, 'x', opts) : null;
			var iy = inner ? gsap.quickTo(inner, 'y', opts) : null;

			el.addEventListener('pointermove', function (e) {
				if ('mouse' !== e.pointerType) {
					return;
				}
				var r = el.getBoundingClientRect();
				var dx = e.clientX - (r.left + r.width / 2);
				var dy = e.clientY - (r.top + r.height / 2);
				x(dx * strength);
				y(dy * strength);
				if (ix) {
					ix(dx * strength * 0.35);
					iy(dy * strength * 0.35);
				}
			});
			el.addEventListener('pointerleave', function () {
				x(0);
				y(0);
				if (ix) {
					ix(0);
					iy(0);
				}
			});
		});
	}

	/* =========================================================
	   Card spotlight (delegated, so later cards work too)
	   ========================================================= */
	function initSpotlight() {
		if (!finePointer) {
			return;
		}
		document.addEventListener('pointermove', function (e) {
			var card = e.target.closest ? e.target.closest('.card') : null;
			if (!card) {
				return;
			}
			var r = card.getBoundingClientRect();
			card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
			card.style.setProperty('--my', (e.clientY - r.top) + 'px');
		}, { passive: true });
	}

	/* =========================================================
	   Scroll reveals
	   ========================================================= */
	var revealFrom = {
		up: { y: 48 },
		down: { y: -48 },
		left: { x: -48 },
		right: { x: 48 },
		scale: { scale: 0.92 },
		fade: {}
	};

	function initReveals() {
		gsap.utils.toArray('[data-reveal]').forEach(function (el) {
			var type = el.getAttribute('data-reveal') || 'up';
			var delay = parseFloat(el.getAttribute('data-reveal-delay')) || 0;

			if ('stagger' === type) {
				gsap.fromTo(el.children, { autoAlpha: 0, y: 40 }, {
					autoAlpha: 1,
					y: 0,
					duration: 1,
					delay: delay,
					stagger: 0.1,
					clearProps: 'transform',
					scrollTrigger: { trigger: el, start: 'top 88%', once: true }
				});
				return;
			}

			var from = Object.assign({ autoAlpha: 0 }, revealFrom[type] || revealFrom.up);
			gsap.fromTo(el, from, {
				autoAlpha: 1,
				x: 0,
				y: 0,
				scale: 1,
				duration: 1.1,
				delay: delay,
				clearProps: 'transform',
				scrollTrigger: { trigger: el, start: 'top 90%', once: true }
			});
		});
	}

	function initSplits() {
		var els = gsap.utils.toArray('[data-split]');
		if (!els.length) {
			return;
		}
		if (!SplitText) {
			gsap.set(els, { visibility: 'visible' });
			return;
		}
		els.forEach(function (el) {
			var unit = el.getAttribute('data-split') || 'lines';
			if (['lines', 'words', 'chars'].indexOf(unit) < 0) {
				unit = 'lines';
			}
			var delay = parseFloat(el.getAttribute('data-reveal-delay')) || 0;
			var types = { lines: 'lines', words: 'lines,words', chars: 'lines,words,chars' };
			var stagger = { lines: 0.1, words: 0.035, chars: 0.015 };

			SplitText.create(el, {
				type: types[unit],
				mask: 'lines',
				linesClass: 'split-line',
				wordsClass: 'split-word',
				charsClass: 'split-char',
				autoSplit: true, // Re-split when fonts load or the width changes.
				onSplit: function (self) {
					gsap.set(el, { visibility: 'visible' });
					return gsap.from(self[unit], {
						yPercent: 110,
						duration: 1.2,
						delay: delay,
						stagger: stagger[unit],
						ease: 'expo.out',
						scrollTrigger: { trigger: el, start: 'top 90%', once: true }
					});
				}
			});
		});
	}

	function initParallax() {
		if (!ScrollTrigger) {
			return;
		}
		gsap.utils.toArray('[data-speed]').forEach(function (el) {
			var speed = parseFloat(el.getAttribute('data-speed'));
			if (!speed) {
				return;
			}
			gsap.fromTo(el, {
				y: function () {
					return -speed * window.innerHeight * 0.25;
				}
			}, {
				y: function () {
					return speed * window.innerHeight * 0.25;
				},
				ease: 'none',
				scrollTrigger: {
					trigger: el,
					start: 'top bottom',
					end: 'bottom top',
					scrub: true,
					invalidateOnRefresh: true
				}
			});
		});
	}

	// Opening a <details> (FAQ) changes the page height: re-measure the
	// triggers below it once its height transition has finished.
	function initDetailsRefresh() {
		var timer;
		document.addEventListener('toggle', function (e) {
			if (!e.target || 'DETAILS' !== e.target.nodeName) {
				return;
			}
			window.clearTimeout(timer);
			timer = window.setTimeout(function () {
				ScrollTrigger.refresh();
			}, 450);
		}, true);
	}

	function initCounters() {
		gsap.utils.toArray('[data-count]').forEach(function (el) {
			var raw = el.getAttribute('data-count');
			var target = parseFloat(raw);
			if (isNaN(target)) {
				return;
			}
			var match = el.textContent.trim().match(/^(\D*)[\d.,]+([\s\S]*)$/);
			var prefix = match ? match[1] : '';
			var suffix = match ? match[2] : '';
			var decimals = (String(raw).split('.')[1] || '').length;
			var format = function (v) {
				return prefix + v.toLocaleString(undefined, {
					minimumFractionDigits: decimals,
					maximumFractionDigits: decimals
				}) + suffix;
			};
			var state = { v: 0 };
			var final = el.textContent;

			el.textContent = format(0);
			gsap.to(state, {
				v: target,
				duration: 2,
				ease: 'power2.out',
				onUpdate: function () {
					el.textContent = format(state.v);
				},
				onComplete: function () {
					el.textContent = final;
				},
				scrollTrigger: { trigger: el, start: 'top 90%', once: true }
			});
		});
	}

	/* Marquee runs faster while the page is scrolling. */
	function initMarquee() {
		var tracks = document.querySelectorAll('.marquee--animate .marquee__track');
		if (!tracks.length || !lenis || !tracks[0].getAnimations) {
			return;
		}
		var rate = 1;
		gsap.ticker.add(function () {
			var target = 1 + Math.min(Math.abs(lenis.velocity || 0) / 6, 4);
			var next = rate + (target - rate) * 0.08;
			if (Math.abs(next - rate) < 0.002) {
				return;
			}
			rate = next;
			Array.prototype.forEach.call(tracks, function (track) {
				track.getAnimations().forEach(function (anim) {
					anim.playbackRate = rate;
				});
			});
		});
	}

	/*
	 * [data-horizontal]: pin the section and scroll its [data-horizontal-track]
	 * sideways (desktop only). Below 60em it stays a native swipe row. Adds
	 * .is-pinned to the section while active. Keyboard focus moving into an
	 * off-screen card scrolls the page to it.
	 */
	function initHorizontal() {
		var sections = gsap.utils.toArray('[data-horizontal]');
		if (!sections.length || !ScrollTrigger) {
			return;
		}
		var mm = gsap.matchMedia();
		mm.add('(min-width: 60em)', function () {
			var cleanups = [];
			sections.forEach(function (section) {
				var track = section.querySelector('[data-horizontal-track]');
				if (!track) {
					return;
				}
				var viewport = track.parentElement;
				section.classList.add('is-pinned');

				var distance = function () {
					return Math.max(0, track.scrollWidth - viewport.clientWidth);
				};
				var tween = gsap.to(track, {
					x: function () {
						return -distance();
					},
					ease: 'none',
					scrollTrigger: {
						trigger: section,
						start: 'top top',
						end: function () {
							return '+=' + distance();
						},
						pin: true,
						scrub: 0.8,
						anticipatePin: 1,
						invalidateOnRefresh: true
					}
				});

				var onFocus = function (e) {
					var item = e.target.closest('li');
					var st = tween.scrollTrigger;
					if (!item || !st || !distance()) {
						return;
					}
					var progress = Math.min(1, Math.max(0, (item.offsetLeft - viewport.clientWidth * 0.1) / distance()));
					var y = st.start + (st.end - st.start) * progress;
					if (lenis) {
						lenis.scrollTo(y, { immediate: true });
					} else {
						window.scrollTo(0, y);
					}
				};
				track.addEventListener('focusin', onFocus);

				cleanups.push(function () {
					section.classList.remove('is-pinned');
					track.removeEventListener('focusin', onFocus);
				});
			});
			return function () {
				cleanups.forEach(function (fn) {
					fn();
				});
			};
		});
	}

	/*
	 * [data-clip]: the element wipes open with clip-path (up = from the bottom
	 * edge, left = from the left edge, ...). Its image settles from a slight
	 * zoom unless the image has its own parallax (data-speed).
	 */
	var clipFrom = {
		up: 'inset(100% 0% 0% 0%)',
		down: 'inset(0% 0% 100% 0%)',
		left: 'inset(0% 100% 0% 0%)',
		right: 'inset(0% 0% 0% 100%)'
	};

	function initClips() {
		gsap.utils.toArray('[data-clip]').forEach(function (el) {
			var from = clipFrom[el.getAttribute('data-clip')] || clipFrom.up;
			var st = { trigger: el, start: 'top 85%', once: true };
			// No clearProps: the CSS start state would hide it again.
			gsap.fromTo(el, { clipPath: from }, { clipPath: 'inset(0% 0% 0% 0%)', duration: 1.4, ease: 'expo.inOut', scrollTrigger: st });
			var img = el.querySelector('img');
			if (img && !img.hasAttribute('data-speed')) {
				gsap.fromTo(img, { scale: 1.2 }, { scale: 1, duration: 1.8, ease: 'expo.out', clearProps: 'transform', scrollTrigger: st });
			}
		});
	}

	/* [data-scrub-line]: a line that draws itself (scaleX) as its section scrolls by. */
	function initScrubLines() {
		gsap.utils.toArray('[data-scrub-line]').forEach(function (el) {
			gsap.fromTo(el, { scaleX: 0 }, {
				scaleX: 1,
				ease: 'none',
				scrollTrigger: {
					trigger: el.closest('section') || el,
					start: 'top 65%',
					end: 'bottom 75%',
					scrub: true
				}
			});
		});
	}

	/* =========================================================
	   Boot
	   ========================================================= */
	safe('cursor', initCursor);
	safe('magnetic', initMagnetic);
	safe('spotlight', initSpotlight);
	safe('marquee', initMarquee);

	var fontsReady = document.fonts && document.fonts.ready ? document.fonts.ready : Promise.resolve();

	ready.then(function () {
		return Promise.race([fontsReady, new Promise(function (r) {
			window.setTimeout(r, 1500);
		})]);
	}).then(function () {
		if (!ScrollTrigger) {
			showEverything();
		} else {
			// Pins first, so triggers further down account for the pin spacing.
			safe('horizontal', initHorizontal);
			safe('reveals', initReveals);
			safe('clips', initClips);
			safe('scrub-lines', initScrubLines);
			safe('splits', initSplits);
			safe('parallax', initParallax);
			safe('counters', initCounters);
			safe('details', initDetailsRefresh);
			ScrollTrigger.refresh();
		}
		signalReady();
	});
}());
