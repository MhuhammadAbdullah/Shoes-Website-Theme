/**
 * Stride Commerce front-end behavior.
 *
 * Loaded as a native ES module (see inc/enqueue.php), so it runs after the
 * DOM is parsed without an explicit DOMContentLoaded wrapper — but modal
 * triggers/backdrops etc. are looked up defensively in case a template
 * doesn't print them. GSAP, ScrollTrigger and Swiper are enqueued as
 * classic (non-module) scripts ahead of this file and expose window
 * globals, so no bundler/import step is required.
 *
 * @package StrideCommerce
 */

const prefersReducedMotion = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;

/* ------------------------------------------------------------------ */
/* Scroll reveals (GSAP + ScrollTrigger)                               */
/* ------------------------------------------------------------------ */
function initScrollReveals() {
	if ( typeof window.gsap === 'undefined' ) {
		return;
	}

	if ( window.ScrollTrigger ) {
		window.gsap.registerPlugin( window.ScrollTrigger );
	}

	const targets = document.querySelectorAll( '[data-stride-reveal]' );
	if ( ! targets.length ) {
		return;
	}

	if ( prefersReducedMotion ) {
		targets.forEach( ( el ) => el.style.opacity = 1 );
		return;
	}

	targets.forEach( ( el ) => {
		const delay = parseFloat( el.getAttribute( 'data-stride-reveal-delay' ) || '0' );

		window.gsap.fromTo(
			el,
			{ opacity: 0, y: 24 },
			{
				opacity: 1,
				y: 0,
				duration: 0.7,
				delay,
				ease: 'power3.out',
				scrollTrigger: {
					trigger: el,
					start: 'top 88%',
					once: true,
				},
			}
		);
	} );
}

/* ------------------------------------------------------------------ */
/* Swiper carousels                                                    */
/* ------------------------------------------------------------------ */
function initSwipers() {
	if ( typeof window.Swiper === 'undefined' ) {
		return;
	}

	const productEl = document.querySelector( '.stride-product-swiper' );
	if ( productEl ) {
		new window.Swiper( productEl, {
			slidesPerView: 1.15,
			spaceBetween: 16,
			navigation: {
				nextEl: '.stride-swiper-next',
				prevEl: '.stride-swiper-prev',
			},
			breakpoints: {
				480: { slidesPerView: 2, spaceBetween: 20 },
				768: { slidesPerView: 3, spaceBetween: 20 },
				1024: { slidesPerView: 4, spaceBetween: 24 },
			},
		} );
	}

	const testimonialEl = document.querySelector( '.stride-testimonial-swiper' );
	if ( testimonialEl ) {
		new window.Swiper( testimonialEl, {
			slidesPerView: 1,
			spaceBetween: 20,
			loop: true,
			autoplay: prefersReducedMotion ? false : { delay: 6000, disableOnInteraction: true },
			pagination: {
				el: '.stride-testimonial-pagination',
				clickable: true,
				bulletClass: 'stride-swiper-bullet',
				bulletActiveClass: 'is-active',
			},
			breakpoints: {
				768: { slidesPerView: 2, spaceBetween: 24 },
				1024: { slidesPerView: 3, spaceBetween: 24 },
			},
		} );
	}

	const galleryEl = document.querySelector( '.stride-product-gallery-swiper' );
	if ( galleryEl ) {
		new window.Swiper( galleryEl, {
			slidesPerView: 1,
			spaceBetween: 12,
			navigation: {
				nextEl: '.stride-gallery-next',
				prevEl: '.stride-gallery-prev',
			},
		} );
	}
}

/* ------------------------------------------------------------------ */
/* Generic dialog helpers (mobile menu, search overlay, quick view)    */
/* ------------------------------------------------------------------ */
function openDialog( el, trigger ) {
	if ( ! el ) {
		return;
	}
	el.classList.remove( 'hidden' );
	document.body.classList.add( 'overflow-hidden' );
	if ( trigger ) {
		trigger.setAttribute( 'aria-expanded', 'true' );
		el.dataset.strideTrigger = trigger === document.activeElement ? '' : '';
	}
	const focusable = el.querySelector( 'input, button, [href]' );
	if ( focusable ) {
		focusable.focus();
	}
}

function closeDialog( el, trigger ) {
	if ( ! el ) {
		return;
	}
	el.classList.add( 'hidden' );
	document.body.classList.remove( 'overflow-hidden' );
	if ( trigger ) {
		trigger.setAttribute( 'aria-expanded', 'false' );
		trigger.focus();
	}
}

function initMobileMenu() {
	const menu   = document.getElementById( 'stride-mobile-menu' );
	const toggle = document.querySelector( '[data-stride-mobile-toggle]' );
	if ( ! menu || ! toggle ) {
		return;
	}

	toggle.addEventListener( 'click', () => openDialog( menu, toggle ) );
	menu.querySelectorAll( '[data-stride-mobile-close]' ).forEach( ( btn ) => {
		btn.addEventListener( 'click', () => closeDialog( menu, toggle ) );
	} );
	document.addEventListener( 'keydown', ( e ) => {
		if ( 'Escape' === e.key && ! menu.classList.contains( 'hidden' ) ) {
			closeDialog( menu, toggle );
		}
	} );
}

function initSearchOverlay() {
	const overlay = document.getElementById( 'stride-search-overlay' );
	const toggle  = document.querySelector( '[data-stride-search-toggle]' );
	if ( ! overlay || ! toggle ) {
		return;
	}

	toggle.addEventListener( 'click', () => openDialog( overlay, toggle ) );
	overlay.querySelectorAll( '[data-stride-search-close]' ).forEach( ( btn ) => {
		btn.addEventListener( 'click', () => closeDialog( overlay, toggle ) );
	} );
	overlay.addEventListener( 'click', ( e ) => {
		if ( e.target === overlay ) {
			closeDialog( overlay, toggle );
		}
	} );
	document.addEventListener( 'keydown', ( e ) => {
		if ( 'Escape' === e.key && ! overlay.classList.contains( 'hidden' ) ) {
			closeDialog( overlay, toggle );
		}
	} );
}

/* ------------------------------------------------------------------ */
/* Wishlist (Ajax)                                                     */
/* ------------------------------------------------------------------ */
function updateWishlistCountBadges( count ) {
	document.querySelectorAll( '.stride-wishlist-count' ).forEach( ( badge ) => {
		badge.textContent = count;
		badge.classList.toggle( 'hidden', count < 1 );
	} );
}

function initWishlist() {
	document.addEventListener( 'click', ( e ) => {
		const btn = e.target.closest( '.stride-wishlist-toggle' );
		if ( ! btn || typeof window.StrideData === 'undefined' ) {
			return;
		}
		e.preventDefault();

		const productId = btn.getAttribute( 'data-product-id' );
		const body       = new URLSearchParams( {
			action: 'stride_toggle_wishlist',
			nonce: window.StrideData.wishlistNonce,
			product_id: productId,
		} );

		fetch( window.StrideData.ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
			body: body.toString(),
		} )
			.then( ( res ) => res.json() )
			.then( ( json ) => {
				if ( ! json.success ) {
					return;
				}
				btn.classList.toggle( 'is-active', json.data.inWishlist );
				btn.classList.toggle( 'text-accent', json.data.inWishlist );
				btn.setAttribute( 'aria-pressed', json.data.inWishlist ? 'true' : 'false' );
				const svg = btn.querySelector( 'svg' );
				if ( svg ) {
					svg.setAttribute( 'fill', json.data.inWishlist ? 'currentColor' : 'none' );
				}
				updateWishlistCountBadges( json.data.count );
			} )
			.catch( () => {} );
	} );
}

/* ------------------------------------------------------------------ */
/* Quick View (Ajax)                                                   */
/* ------------------------------------------------------------------ */
function initQuickView() {
	const modal = document.getElementById( 'stride-quick-view' );
	if ( ! modal ) {
		return;
	}
	const content = modal.querySelector( '.stride-quick-view-content' );

	document.addEventListener( 'click', ( e ) => {
		const trigger = e.target.closest( '.stride-quick-view-trigger' );
		if ( ! trigger || typeof window.StrideData === 'undefined' ) {
			return;
		}
		e.preventDefault();

		openDialog( modal, trigger );
		content.innerHTML = '<div class="flex h-64 items-center justify-center text-ink-300"><svg class="h-8 w-8 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="2" stroke-dasharray="40" stroke-linecap="round"/></svg></div>';

		const body = new URLSearchParams( {
			action: 'stride_quick_view',
			nonce: window.StrideData.nonce,
			product_id: trigger.getAttribute( 'data-product-id' ),
		} );

		fetch( window.StrideData.ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
			body: body.toString(),
		} )
			.then( ( res ) => res.json() )
			.then( ( json ) => {
				content.innerHTML = json.success
					? json.data.html
					: '<p class="py-12 text-center text-ink-500">' + window.StrideData.strings.quickViewError + '</p>';
			} )
			.catch( () => {
				content.innerHTML = '<p class="py-12 text-center text-ink-500">' + window.StrideData.strings.quickViewError + '</p>';
			} );
	} );

	modal.querySelectorAll( '[data-stride-quick-view-close]' ).forEach( ( btn ) => {
		btn.addEventListener( 'click', () => closeDialog( modal ) );
	} );
	document.addEventListener( 'keydown', ( e ) => {
		if ( 'Escape' === e.key && ! modal.classList.contains( 'hidden' ) ) {
			closeDialog( modal );
		}
	} );
}

/* ------------------------------------------------------------------ */
/* Newsletter signup (Ajax)                                            */
/* ------------------------------------------------------------------ */
function initNewsletterForm() {
	const form = document.querySelector( '.stride-newsletter-form' );
	if ( ! form || typeof window.StrideData === 'undefined' ) {
		return;
	}

	const message = form.parentElement.querySelector( '.stride-newsletter-message' );

	form.addEventListener( 'submit', ( e ) => {
		e.preventDefault();
		const email = form.querySelector( 'input[name="email"]' ).value;

		const body = new URLSearchParams( {
			action: 'stride_newsletter_signup',
			nonce: window.StrideData.nonce,
			email,
		} );

		fetch( window.StrideData.ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
			body: body.toString(),
		} )
			.then( ( res ) => res.json() )
			.then( ( json ) => {
				if ( message ) {
					message.textContent = json.data && json.data.message ? json.data.message : '';
				}
				if ( json.success ) {
					form.reset();
				}
			} )
			.catch( () => {} );
	} );
}

/* ------------------------------------------------------------------ */
/* Sticky header shadow-on-scroll                                      */
/* ------------------------------------------------------------------ */
function initStickyHeader() {
	const header = document.getElementById( 'masthead' );
	if ( ! header ) {
		return;
	}
	const toggleShadow = () => {
		header.classList.toggle( 'shadow-sm', window.scrollY > 8 );
		header.classList.toggle( 'bg-white/95', window.scrollY > 8 || 'true' !== header.dataset.transparent );
		header.classList.toggle( 'backdrop-blur-sm', window.scrollY > 8 );
	};
	toggleShadow();
	window.addEventListener( 'scroll', toggleShadow, { passive: true } );
}

/* ------------------------------------------------------------------ */
/* Init                                                                 */
/* ------------------------------------------------------------------ */
initScrollReveals();
initSwipers();
initMobileMenu();
initSearchOverlay();
initWishlist();
initQuickView();
initNewsletterForm();
initStickyHeader();
