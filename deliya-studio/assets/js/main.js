/* Deliya Studio — front-end interactions */
(function () {
	'use strict';

	var prefersReducedMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var hasFinePointer = window.matchMedia( '(pointer: fine)' ).matches;

	document.addEventListener( 'DOMContentLoaded', function () {
		initHeaderScroll();
		initMobileMenu();
		initScrollReveal();
		initParallaxHero();
		initHeroSlideshow();
		initTiltCards();
		initCounters();
		initGalleryFilter();
		initLightbox();
		initBookingForm();
		initContactForm();
		initBookingWizard();
		initBeforeAfterSliders();
		initFaqAccordion();
		initPreloader();
		initCustomCursor();
		initPageTransitions();
		initScrollProgress();
		initMagneticButtons();
		initThemeToggle();
	} );

	/* Light/dark theme toggle, persisted in localStorage */
	function initThemeToggle() {
		var btn = document.getElementById( 'theme-toggle' );
		if ( ! btn ) return;
		var root = document.documentElement;

		var getTheme = function () {
			return root.getAttribute( 'data-theme' ) === 'light' ? 'light' : 'dark';
		};

		btn.addEventListener( 'click', function () {
			var next = getTheme() === 'light' ? 'dark' : 'light';
			root.setAttribute( 'data-theme', next );
			try {
				localStorage.setItem( 'deliya-theme', next );
			} catch ( e ) {}
		} );
	}

	/* Sticky header shrink on scroll */
	function initHeaderScroll() {
		var header = document.getElementById( 'site-header' );
		if ( ! header ) return;
		var onScroll = function () {
			header.classList.toggle( 'is-scrolled', window.scrollY > 40 );
		};
		window.addEventListener( 'scroll', onScroll, { passive: true } );
		onScroll();
	}

	/* Glass mobile menu toggle */
	function initMobileMenu() {
		var toggle = document.getElementById( 'menu-toggle' );
		var menu = document.getElementById( 'mobile-menu' );
		if ( ! toggle || ! menu ) return;

		toggle.addEventListener( 'click', function () {
			var isOpen = menu.classList.toggle( 'is-open' );
			toggle.classList.toggle( 'is-active', isOpen );
			toggle.setAttribute( 'aria-expanded', isOpen ? 'true' : 'false' );
			document.body.style.overflow = isOpen ? 'hidden' : '';
		} );

		menu.querySelectorAll( 'a' ).forEach( function ( link ) {
			link.addEventListener( 'click', function () {
				menu.classList.remove( 'is-open' );
				toggle.classList.remove( 'is-active' );
				document.body.style.overflow = '';
			} );
		} );
	}

	/* Scroll-triggered reveal animations */
	function initScrollReveal() {
		var items = document.querySelectorAll( '.reveal-up' );
		if ( ! items.length ) return;

		if ( ! ( 'IntersectionObserver' in window ) ) {
			items.forEach( function ( el ) { el.classList.add( 'is-visible' ); } );
			return;
		}

		var observer = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					entry.target.classList.add( 'is-visible' );
					observer.unobserve( entry.target );
				}
			} );
		}, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' } );

		items.forEach( function ( el ) { observer.observe( el ); } );
	}

	/* Hero parallax layers on mouse move + scroll */
	function initParallaxHero() {
		var hero = document.getElementById( 'hero' );
		var layers = document.querySelectorAll( '.hero-layer' );
		if ( ! hero || ! layers.length ) return;

		hero.addEventListener( 'mousemove', function ( e ) {
			var xPct = ( e.clientX / window.innerWidth - 0.5 );
			var yPct = ( e.clientY / window.innerHeight - 0.5 );
			layers.forEach( function ( layer ) {
				var depth = parseFloat( layer.dataset.depth ) || 0.1;
				var moveX = xPct * depth * 60;
				var moveY = yPct * depth * 60;
				if ( layer.classList.contains( 'hero-slide' ) ) {
					layer.style.setProperty( '--px', moveX + 'px' );
					layer.style.setProperty( '--py', moveY + 'px' );
				} else {
					layer.style.transform = 'translate3d(' + moveX + 'px,' + moveY + 'px,0) scale(1.08)';
				}
			} );
		} );

		window.addEventListener( 'scroll', function () {
			var scrollY = window.scrollY;
			if ( scrollY > window.innerHeight ) return;
			layers.forEach( function ( layer ) {
				var depth = parseFloat( layer.dataset.depth ) || 0.1;
				var moveY = scrollY * depth * 0.4;
				if ( layer.classList.contains( 'hero-slide' ) ) {
					layer.style.setProperty( '--py', moveY + 'px' );
				} else {
					layer.style.transform = 'translate3d(0,' + moveY + 'px,0) scale(1.08)';
				}
			} );
		}, { passive: true } );
	}

	/* Hero background slideshow — smooth crossfade every 3 seconds */
	function initHeroSlideshow() {
		var slides = document.querySelectorAll( '#hero-slideshow .hero-slide' );
		if ( slides.length < 2 ) return;

		var current = 0;
		setInterval( function () {
			slides[ current ].classList.remove( 'is-active' );
			current = ( current + 1 ) % slides.length;
			slides[ current ].classList.add( 'is-active' );
		}, 3000 );
	}

	/* 3D tilt effect on cards */
	function initTiltCards() {
		var cards = document.querySelectorAll( '.tilt-card' );
		if ( ! cards.length || window.matchMedia( '(pointer: coarse)' ).matches ) return;

		cards.forEach( function ( card ) {
			card.addEventListener( 'mousemove', function ( e ) {
				var rect = card.getBoundingClientRect();
				var x = ( e.clientX - rect.left ) / rect.width - 0.5;
				var y = ( e.clientY - rect.top ) / rect.height - 0.5;
				card.style.transform = 'perspective(900px) rotateY(' + ( x * 10 ) + 'deg) rotateX(' + ( y * -10 ) + 'deg) translateY(-4px)';
				card.style.setProperty( '--gx', ( ( x + 0.5 ) * 100 ) + '%' );
				card.style.setProperty( '--gy', ( ( y + 0.5 ) * 100 ) + '%' );
			} );
			card.addEventListener( 'mouseleave', function () {
				card.style.transform = '';
			} );
		} );
	}

	/* Animated stat counters */
	function initCounters() {
		var counters = document.querySelectorAll( '.stat-number' );
		if ( ! counters.length ) return;

		var animate = function ( el ) {
			var target = parseInt( el.dataset.count, 10 ) || 0;
			var duration = 1400;
			var startTime = null;

			var step = function ( timestamp ) {
				if ( ! startTime ) startTime = timestamp;
				var progress = Math.min( ( timestamp - startTime ) / duration, 1 );
				var eased = 1 - Math.pow( 1 - progress, 3 );
				el.textContent = Math.floor( eased * target );
				if ( progress < 1 ) {
					requestAnimationFrame( step );
				} else {
					el.textContent = target;
				}
			};
			requestAnimationFrame( step );
		};

		if ( ! ( 'IntersectionObserver' in window ) ) {
			counters.forEach( animate );
			return;
		}

		var observer = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					animate( entry.target );
					observer.unobserve( entry.target );
				}
			} );
		}, { threshold: 0.5 } );

		counters.forEach( function ( el ) { observer.observe( el ); } );
	}

	/* Gallery category filter */
	function initGalleryFilter() {
		var buttons = document.querySelectorAll( '.filter-btn' );
		var items = document.querySelectorAll( '.gallery-item' );
		var emptyMsg = document.getElementById( 'gallery-empty-msg' );
		if ( ! buttons.length || ! items.length ) return;

		buttons.forEach( function ( btn ) {
			btn.addEventListener( 'click', function () {
				buttons.forEach( function ( b ) { b.classList.remove( 'is-active' ); } );
				btn.classList.add( 'is-active' );

				var filter = btn.dataset.filter;
				var visibleCount = 0;

				items.forEach( function ( item ) {
					var cats = ( item.dataset.categories || '' ).split( ' ' );
					var show = filter === 'all' || cats.indexOf( filter ) !== -1;

					if ( show ) {
						visibleCount++;
						item.classList.remove( 'is-removed' );
						requestAnimationFrame( function () {
							item.classList.remove( 'is-hidden' );
						} );
					} else {
						item.classList.add( 'is-hidden' );
						setTimeout( function () {
							if ( item.classList.contains( 'is-hidden' ) ) {
								item.classList.add( 'is-removed' );
							}
						}, prefersReducedMotion ? 0 : 350 );
					}
				} );

				if ( emptyMsg ) emptyMsg.hidden = visibleCount !== 0;
			} );
		} );
	}

	/* Lightbox for gallery images */
	function initLightbox() {
		var lightbox = document.getElementById( 'lightbox' );
		var img = document.getElementById( 'lightbox-img' );
		var caption = document.getElementById( 'lightbox-caption' );
		var closeBtn = document.getElementById( 'lightbox-close' );
		var triggers = document.querySelectorAll( '.gallery-lightbox-trigger' );
		if ( ! lightbox || ! triggers.length ) return;

		triggers.forEach( function ( trigger ) {
			trigger.addEventListener( 'click', function ( e ) {
				var href = trigger.getAttribute( 'href' );
				if ( ! href ) return;
				e.preventDefault();
				img.src = href;
				caption.textContent = trigger.dataset.caption || '';
				lightbox.classList.add( 'is-open' );
				document.body.style.overflow = 'hidden';
			} );
		} );

		var close = function () {
			lightbox.classList.remove( 'is-open' );
			document.body.style.overflow = '';
		};
		if ( closeBtn ) closeBtn.addEventListener( 'click', close );
		lightbox.addEventListener( 'click', function ( e ) {
			if ( e.target === lightbox ) close();
		} );
		document.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' ) close();
		} );
	}

	/* AJAX helper */
	function postAjax( action, formData, onSuccess, onError ) {
		if ( typeof deliyaData === 'undefined' ) {
			onError( 'Configuration error. Please refresh and try again.' );
			return;
		}
		formData.append( 'action', action );
		formData.append( 'nonce', deliyaData.nonce );

		fetch( deliyaData.ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			body: formData,
		} )
			.then( function ( res ) { return res.json(); } )
			.then( function ( data ) {
				if ( data.success ) {
					onSuccess( data.data.message );
				} else {
					onError( ( data.data && data.data.message ) || 'Something went wrong.' );
				}
			} )
			.catch( function () {
				onError( 'Network error. Please try again.' );
			} );
	}

	function showFeedback( el, message, isSuccess ) {
		el.hidden = false;
		el.textContent = message;
		el.classList.remove( 'is-success', 'is-error' );
		el.classList.add( isSuccess ? 'is-success' : 'is-error' );
	}

	/* Booking form submission */
	function initBookingForm() {
		var form = document.getElementById( 'deliya-booking-form' );
		var feedback = document.getElementById( 'booking-form-feedback' );
		if ( ! form ) return;

		form.addEventListener( 'submit', function ( e ) {
			e.preventDefault();
			var submitBtn = form.querySelector( 'button[type="submit"]' );
			submitBtn.disabled = true;
			submitBtn.textContent = 'Submitting…';

			postAjax(
				'deliya_submit_booking',
				new FormData( form ),
				function ( message ) {
					showFeedback( feedback, message, true );
					form.reset();
					submitBtn.disabled = false;
					submitBtn.textContent = 'Submit Booking Request';
				},
				function ( message ) {
					showFeedback( feedback, message, false );
					submitBtn.disabled = false;
					submitBtn.textContent = 'Submit Booking Request';
				}
			);
		} );
	}

	/* Contact form submission */
	function initContactForm() {
		var form = document.getElementById( 'deliya-contact-form' );
		var feedback = document.getElementById( 'contact-form-feedback' );
		if ( ! form ) return;

		form.addEventListener( 'submit', function ( e ) {
			e.preventDefault();
			var submitBtn = form.querySelector( 'button[type="submit"]' );
			submitBtn.disabled = true;
			submitBtn.textContent = 'Sending…';

			postAjax(
				'deliya_submit_contact',
				new FormData( form ),
				function ( message ) {
					showFeedback( feedback, message, true );
					form.reset();
					submitBtn.disabled = false;
					submitBtn.textContent = 'Send Message';
				},
				function ( message ) {
					showFeedback( feedback, message, false );
					submitBtn.disabled = false;
					submitBtn.textContent = 'Send Message';
				}
			);
		} );
	}

	/* Preloader — fades out on window load with a minimum display floor */
	function initPreloader() {
		var preloader = document.getElementById( 'preloader' );
		if ( ! preloader ) return;

		if ( prefersReducedMotion ) {
			preloader.remove();
			return;
		}

		var startTime = Date.now();
		var minDisplay = 400;

		window.addEventListener( 'load', function () {
			var elapsed = Date.now() - startTime;
			var wait = Math.max( 0, minDisplay - elapsed );
			setTimeout( function () {
				preloader.classList.add( 'is-done' );
				setTimeout( function () { preloader.remove(); }, 700 );
			}, wait );
		} );
	}

	/* Custom cursor — desktop only, native cursor untouched otherwise */
	function initCustomCursor() {
		var dot = document.getElementById( 'cursor-dot' );
		var ring = document.getElementById( 'cursor-ring' );
		if ( ! dot || ! ring || ! hasFinePointer || prefersReducedMotion ) return;

		document.body.classList.add( 'cursor-enabled' );

		var ringX = 0, ringY = 0, targetX = 0, targetY = 0;

		document.addEventListener( 'mousemove', function ( e ) {
			targetX = e.clientX;
			targetY = e.clientY;
			dot.style.transform = 'translate3d(' + targetX + 'px,' + targetY + 'px,0) translate(-50%,-50%)';
		} );

		function animateRing() {
			ringX += ( targetX - ringX ) * 0.18;
			ringY += ( targetY - ringY ) * 0.18;
			ring.style.transform = 'translate3d(' + ringX + 'px,' + ringY + 'px,0) translate(-50%,-50%)' + ( ring.classList.contains( 'is-active' ) ? ' scale(1.7)' : '' );
			requestAnimationFrame( animateRing );
		}
		requestAnimationFrame( animateRing );

		var interactiveSelector = 'a, button, input, textarea, select, .tilt-card';
		document.addEventListener( 'mouseover', function ( e ) {
			if ( e.target.closest( interactiveSelector ) ) {
				ring.classList.add( 'is-active' );
			}
		} );
		document.addEventListener( 'mouseout', function ( e ) {
			if ( e.target.closest( interactiveSelector ) ) {
				ring.classList.remove( 'is-active' );
			}
		} );
	}

	/* Page-exit transition — simple fade before a normal navigation */
	function initPageTransitions() {
		var overlay = document.getElementById( 'page-transition' );
		if ( ! overlay || prefersReducedMotion ) return;

		document.addEventListener( 'click', function ( e ) {
			var link = e.target.closest( 'a' );
			if ( ! link ) return;
			if ( e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey ) return;
			if ( link.target && link.target !== '' && link.target !== '_self' ) return;
			if ( link.hasAttribute( 'download' ) ) return;

			var href = link.getAttribute( 'href' );
			if ( ! href || href.charAt( 0 ) === '#' || href.indexOf( 'mailto:' ) === 0 || href.indexOf( 'tel:' ) === 0 ) return;
			if ( link.origin !== window.location.origin ) return;
			if ( link.href === window.location.href ) return;

			e.preventDefault();
			overlay.classList.add( 'is-active' );

			var navigated = false;
			var goNow = function () {
				if ( navigated ) return;
				navigated = true;
				window.location = link.href;
			};
			setTimeout( goNow, 320 );
			setTimeout( goNow, 600 ); // safety fallback
		} );
	}

	/* Scroll-linked progress bar */
	function initScrollProgress() {
		var bar = document.getElementById( 'scroll-progress' );
		if ( ! bar ) return;

		var update = function () {
			var docHeight = document.documentElement.scrollHeight - window.innerHeight;
			var pct = docHeight > 0 ? ( window.scrollY / docHeight ) * 100 : 0;
			bar.style.width = pct + '%';
		};
		window.addEventListener( 'scroll', update, { passive: true } );
		window.addEventListener( 'resize', update, { passive: true } );
		update();
	}

	/* Magnetic pull effect on primary buttons */
	function initMagneticButtons() {
		if ( ! hasFinePointer || prefersReducedMotion ) return;

		var buttons = document.querySelectorAll( '.btn-primary' );
		buttons.forEach( function ( btn ) {
			btn.classList.add( 'magnetic-active' );

			btn.addEventListener( 'mousemove', function ( e ) {
				var rect = btn.getBoundingClientRect();
				var x = e.clientX - ( rect.left + rect.width / 2 );
				var y = e.clientY - ( rect.top + rect.height / 2 );
				var pullX = Math.max( -10, Math.min( 10, x * 0.25 ) );
				var pullY = Math.max( -10, Math.min( 10, y * 0.25 ) );
				btn.style.transform = 'translate3d(' + pullX + 'px,' + pullY + 'px,0)';
			} );

			btn.addEventListener( 'mouseleave', function () {
				btn.style.transform = 'translate3d(0,0,0)';
			} );
		} );
	}

	/* Booking wizard — multi-step, progressive enhancement */
	function initBookingWizard() {
		var form = document.getElementById( 'deliya-booking-form' );
		if ( ! form ) return;
		var steps = form.querySelectorAll( '.wizard-step' );
		if ( ! steps.length ) return;

		form.classList.add( 'js-wizard-active' );
		var current = 0;
		var progressItems = document.querySelectorAll( '.wizard-progress li' );

		function showStep( index, direction ) {
			steps.forEach( function ( step, i ) {
				step.classList.toggle( 'is-hidden', i !== index );
				step.classList.remove( 'slide-in-right', 'slide-out-left' );
			} );
			progressItems.forEach( function ( item, i ) {
				item.classList.toggle( 'is-active', i === index );
				item.classList.toggle( 'is-complete', i < index );
			} );
			if ( index === steps.length - 1 ) {
				populateReview();
			}
		}

		function populateReview() {
			var review = document.getElementById( 'wizard-review' );
			if ( ! review ) return;
			var fields = [
				{ name: 'service', label: 'Service' },
				{ name: 'organization', label: 'University / Company' },
				{ name: 'preferred_date', label: 'Preferred Date' },
				{ name: 'name', label: 'Full Name' },
				{ name: 'phone', label: 'Phone Number' },
				{ name: 'email', label: 'Email' },
				{ name: 'message', label: 'Message' },
			];
			var html = '';
			fields.forEach( function ( f ) {
				var el = form.elements[ f.name ];
				var value = el ? el.value : '';
				if ( value ) {
					html += '<div class="wizard-review-row"><span>' + f.label + '</span><strong>' + escapeHtml( value ) + '</strong></div>';
				}
			} );
			review.innerHTML = html || '<p>Please fill in the form to see a summary.</p>';
		}

		function escapeHtml( str ) {
			var div = document.createElement( 'div' );
			div.textContent = str;
			return div.innerHTML;
		}

		function validateStep( index ) {
			var fields = steps[ index ].querySelectorAll( 'input, select, textarea' );
			for ( var i = 0; i < fields.length; i++ ) {
				if ( ! fields[ i ].checkValidity() ) {
					fields[ i ].reportValidity();
					return false;
				}
			}
			return true;
		}

		form.querySelectorAll( '.wizard-next' ).forEach( function ( btn ) {
			btn.addEventListener( 'click', function () {
				if ( ! validateStep( current ) ) return;
				if ( current < steps.length - 1 ) {
					current++;
					showStep( current );
				}
			} );
		} );

		form.querySelectorAll( '.wizard-back' ).forEach( function ( btn ) {
			btn.addEventListener( 'click', function () {
				if ( current > 0 ) {
					current--;
					showStep( current );
				}
			} );
		} );

		showStep( 0 );
	}

	/* Before/after comparison sliders */
	function initBeforeAfterSliders() {
		var sliders = document.querySelectorAll( '.ba-slider' );
		if ( ! sliders.length ) return;

		sliders.forEach( function ( slider ) {
			var range = slider.querySelector( '.ba-range' );
			var after = slider.querySelector( '.ba-slider-after' );
			var handle = slider.querySelector( '.ba-handle' );
			if ( ! range || ! after ) return;

			var update = function () {
				var val = range.value;
				after.style.clipPath = 'inset(0 ' + ( 100 - val ) + '% 0 0)';
				if ( handle ) handle.style.left = val + '%';
			};
			range.addEventListener( 'input', update );
			update();
		} );
	}

	/* FAQ accordion — progressive enhancement over native <details> */
	function initFaqAccordion() {
		var items = document.querySelectorAll( '.faq-item' );
		if ( ! items.length ) return;

		items.forEach( function ( item ) {
			var answer = item.querySelector( '.faq-answer' );
			if ( ! answer ) return;

			item.addEventListener( 'toggle', function () {
				if ( item.open ) {
					items.forEach( function ( other ) {
						if ( other !== item ) other.open = false;
					} );
				}
			} );
		} );
	}
} )();
