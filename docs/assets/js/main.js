/* Altitude: all motion on the page, no libraries. */
( function () {
	'use strict';

	var doc = document.documentElement;
	var body = document.body;
	var reduce = window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
	var fine = window.matchMedia( '(hover: hover) and (pointer: fine)' ).matches;
	var $ = function ( s, el ) { return ( el || document ).querySelector( s ); };
	var $$ = function ( s, el ) { return Array.prototype.slice.call( ( el || document ).querySelectorAll( s ) ); };
	var clamp = function ( v, a, b ) { return Math.min( b, Math.max( a, v ) ); };
	var lerp = function ( a, b, t ) { return a + ( b - a ) * t; };

	/* ---- Split titles into letters ---- */
	$$( '[data-split], [data-split-scroll]' ).forEach( function ( el, n ) {
		var text = el.textContent;
		el.setAttribute( 'aria-label', text );
		el.textContent = '';
		el.style.setProperty( '--d', ( el.hasAttribute( 'data-split' ) ? n * 110 : ( n % 2 ) * 120 ) + 'ms' );
		// Letters are grouped per word so a line can only break between words.
		var i = 0;
		text.split( ' ' ).forEach( function ( word, w, all ) {
			var wd = document.createElement( 'span' );
			wd.className = 'wd';
			wd.setAttribute( 'aria-hidden', 'true' );
			word.split( '' ).forEach( function ( ch ) {
				var s = document.createElement( 'span' );
				s.className = 'ch';
				s.style.setProperty( '--i', i++ );
				s.textContent = ch;
				wd.appendChild( s );
			} );
			el.appendChild( wd );
			if ( w < all.length - 1 ) { el.appendChild( document.createTextNode( ' ' ) ); i++; }
		} );
	} );

	/* ---- Split the manifesto into words ---- */
	var wordsEl = $( '[data-words]' );
	var words = [];
	if ( wordsEl ) {
		var parts = wordsEl.textContent.trim().split( /\s+/ );
		wordsEl.textContent = '';
		parts.forEach( function ( w ) {
			var s = document.createElement( 'span' );
			s.className = 'w';
			s.textContent = w;
			wordsEl.appendChild( s );
			wordsEl.appendChild( document.createTextNode( ' ' ) );
			words.push( s );
		} );
	}

	/* ---- Loader: count up, then lift ---- */
	var loaderNum = $( '.loader__num' );
	var altimeter = $( '[data-altimeter]' );
	function loaded() {
		body.classList.add( 'is-loaded' );
		if ( altimeter ) { countTo( altimeter, 8849, 2600 ); }
	}
	if ( loaderNum && ! reduce ) {
		var t0 = performance.now();
		( function tick( now ) {
			var p = clamp( ( now - t0 ) / 1500, 0, 1 );
			var eased = 1 - Math.pow( 1 - p, 3 );
			loaderNum.textContent = Math.round( eased * 8849 ).toLocaleString( 'en-US' );
			if ( p < 1 ) { requestAnimationFrame( tick ); } else { setTimeout( loaded, 180 ); }
		} )( t0 );
		setTimeout( loaded, 4000 ); // never leave the page covered
	} else {
		loaded();
	}

	function countTo( el, target, ms ) {
		if ( reduce ) { el.textContent = target.toLocaleString( 'en-US' ); return; }
		var start = performance.now();
		( function step( now ) {
			var p = clamp( ( now - start ) / ms, 0, 1 );
			el.textContent = Math.round( ( 1 - Math.pow( 1 - p, 4 ) ) * target ).toLocaleString( 'en-US' );
			if ( p < 1 ) { requestAnimationFrame( step ); }
		} )( start );
	}

	/* ---- Reveal on scroll ---- */
	var io = new IntersectionObserver( function ( entries ) {
		entries.forEach( function ( e ) {
			if ( ! e.isIntersecting ) { return; }
			e.target.classList.add( 'in' );
			$$( '[data-count]', e.target ).concat( e.target.hasAttribute( 'data-count' ) ? [ e.target ] : [] ).forEach( function ( c ) {
				countTo( c, parseInt( c.getAttribute( 'data-count' ), 10 ), 1800 );
			} );
			io.unobserve( e.target );
		} );
	}, { threshold: 0.18, rootMargin: '0px 0px -6% 0px' } );

	$$( '[data-reveal], [data-clip], [data-split-scroll]' ).forEach( function ( el ) {
		var siblings = $$( ':scope > [data-reveal], :scope > [data-clip]', el.parentNode );
		var i = siblings.indexOf( el );
		if ( i > 0 ) { el.style.setProperty( '--d', ( ( i % 3 ) * 110 ) + 'ms' ); }
		io.observe( el );
	} );

	/* ---- Falling snow in the hero ---- */
	var canvas = $( '.hero__snow' );
	var hero = $( '.hero' );
	var heroVisible = true;
	if ( canvas && ! reduce ) {
		var ctx = canvas.getContext( '2d' );
		var flakes = [];
		var dpr = Math.min( window.devicePixelRatio || 1, 2 );
		var cw = 0, ch = 0;
		var sizeCanvas = function () {
			cw = canvas.clientWidth; ch = canvas.clientHeight;
			canvas.width = cw * dpr; canvas.height = ch * dpr;
			ctx.setTransform( dpr, 0, 0, dpr, 0, 0 );
			var count = Math.round( cw * ch / 9000 );
			flakes = [];
			for ( var i = 0; i < count; i++ ) {
				flakes.push( { x: Math.random() * cw, y: Math.random() * ch, r: Math.random() * 1.6 + 0.3, s: Math.random() * 0.5 + 0.12, a: Math.random() * 6.28 } );
			}
		};
		sizeCanvas();
		window.addEventListener( 'resize', sizeCanvas );
		new IntersectionObserver( function ( e ) { heroVisible = e[ 0 ].isIntersecting; } ).observe( hero );
		( function snow() {
			requestAnimationFrame( snow );
			if ( ! heroVisible ) { return; }
			ctx.clearRect( 0, 0, cw, ch );
			for ( var i = 0; i < flakes.length; i++ ) {
				var f = flakes[ i ];
				f.a += 0.012;
				f.y += f.s;
				f.x += Math.sin( f.a ) * 0.25 + 0.12;
				if ( f.y > ch + 4 ) { f.y = -4; f.x = Math.random() * cw; }
				if ( f.x > cw + 4 ) { f.x = -4; }
				ctx.globalAlpha = 0.35 + Math.sin( f.a * 2 ) * 0.3;
				ctx.fillStyle = '#fff';
				ctx.beginPath();
				ctx.arc( f.x, f.y, f.r, 0, 6.28 );
				ctx.fill();
			}
		} )();
	}

	/* ---- One animation loop for everything tied to scroll or the mouse ---- */
	var progress = $( '.progress' );
	var nav = $( '.nav' );
	var layers = $$( '[data-depth]' );
	var marquee = $( '.marquee__track' );
	var trips = $( '.trips' );
	var track = $( '.trips__track' );
	var stepsEl = $( '.steps' );
	var stepsFill = $( '.steps__line i' );
	var parallax = $$( '.art .photo, .cta > .photo' );
	var cursor = $( '.cursor' );

	var mouse = { x: 0, y: 0, sx: 0, sy: 0, cx: -100, cy: -100, tx: -100, ty: -100 };
	var lastY = window.scrollY, velocity = 0, marqueeX = 0, trackX = 0, vh = window.innerHeight, vw = window.innerWidth;
	var sideways = false, travel = 0;

	function measure() {
		vh = window.innerHeight; vw = window.innerWidth;
		sideways = !! ( trips && track ) && vw > 860 && ! reduce;
		if ( trips ) {
			travel = sideways ? Math.max( 0, track.scrollWidth - vw ) : 0;
			trips.style.height = sideways ? ( vh + travel ) + 'px' : '';
			if ( ! sideways ) { track.style.transform = ''; }
		}
	}
	measure();
	window.addEventListener( 'resize', measure );
	window.addEventListener( 'load', measure );

	if ( fine ) {
		window.addEventListener( 'mousemove', function ( e ) {
			mouse.x = e.clientX / vw - 0.5;
			mouse.y = e.clientY / vh - 0.5;
			mouse.tx = e.clientX; mouse.ty = e.clientY;
		} );
		document.addEventListener( 'mouseover', function ( e ) {
			if ( cursor ) { cursor.classList.toggle( 'is-hover', !! e.target.closest( 'a, button, .card, .tile' ) ); }
		} );
	}

	function frame() {
		requestAnimationFrame( frame );
		var y = window.scrollY;
		var max = doc.scrollHeight - vh;
		velocity = lerp( velocity, y - lastY, 0.12 );

		if ( progress ) { progress.style.transform = 'scaleX(' + ( max > 0 ? y / max : 0 ) + ')'; }

		if ( nav && ! nav.classList.contains( 'is-open' ) ) {
			nav.classList.toggle( 'is-hidden', y > lastY && y > 300 );
			nav.classList.toggle( 'is-solid', y > vh * 0.8 );
		}
		lastY = y;

		if ( reduce ) { return; }

		mouse.sx = lerp( mouse.sx, mouse.x, 0.06 );
		mouse.sy = lerp( mouse.sy, mouse.y, 0.06 );

		// Hero layers drift apart with scroll and lean towards the mouse.
		if ( y < vh * 1.2 ) {
			for ( var i = 0; i < layers.length; i++ ) {
				var d = parseFloat( layers[ i ].getAttribute( 'data-depth' ) );
				layers[ i ].style.transform = 'translate3d(' + ( -mouse.sx * d * 90 ) + 'px,' + ( y * d * 0.55 - mouse.sy * d * 50 ) + 'px,0)';
			}
		}

		// Marquee speeds up and leans with scroll speed.
		if ( marquee ) {
			marqueeX -= 0.9 + Math.abs( velocity ) * 0.35;
			var half = marquee.scrollWidth / 2;
			if ( -marqueeX >= half ) { marqueeX += half; }
			marquee.style.transform = 'translate3d(' + marqueeX + 'px,0,0) skewX(' + clamp( -velocity * 0.25, -12, 12 ) + 'deg)';
		}

		// Manifesto words light up as they pass through the screen.
		if ( wordsEl ) {
			var r = wordsEl.getBoundingClientRect();
			var p = clamp( ( vh * 0.85 - r.top ) / ( r.height + vh * 0.45 ), 0, 1 );
			var lit = Math.round( p * words.length );
			for ( var w = 0; w < words.length; w++ ) { words[ w ].classList.toggle( 'on', w < lit ); }
		}

		// Expeditions: vertical scroll becomes sideways travel.
		if ( sideways ) {
			var tr = trips.getBoundingClientRect();
			var tp = clamp( -tr.top / ( travel || 1 ), 0, 1 );
			trackX = lerp( trackX, -tp * travel, 0.12 );
			track.style.transform = 'translate3d(' + trackX + 'px,0,0)';
		}

		// Approach: the line fills as you read down the steps.
		if ( stepsFill ) {
			var sr = stepsEl.getBoundingClientRect();
			stepsFill.style.transform = 'scaleY(' + clamp( ( vh * 0.6 - sr.top ) / sr.height, 0, 1 ) + ')';
		}

		// Photos slide slightly inside their frames.
		for ( var k = 0; k < parallax.length; k++ ) {
			var pr = parallax[ k ].parentNode.getBoundingClientRect();
			if ( pr.bottom < 0 || pr.top > vh ) { continue; }
			var off = ( ( pr.top + pr.height / 2 ) / vh - 0.5 ) * -40;
			parallax[ k ].style.transform = 'translate3d(0,' + off + 'px,0)';
		}

		if ( cursor && fine ) {
			mouse.cx = lerp( mouse.cx, mouse.tx, 0.2 );
			mouse.cy = lerp( mouse.cy, mouse.ty, 0.2 );
			cursor.style.transform = 'translate3d(' + mouse.cx + 'px,' + mouse.cy + 'px,0)';
		}
	}
	requestAnimationFrame( frame );

	/* ---- Magnetic buttons and tilting cards (mouse only) ---- */
	if ( fine && ! reduce ) {
		$$( '[data-magnetic]' ).forEach( function ( el ) {
			el.addEventListener( 'mousemove', function ( e ) {
				var r = el.getBoundingClientRect();
				el.style.transition = 'transform 0.15s';
				el.style.transform = 'translate(' + ( e.clientX - r.left - r.width / 2 ) * 0.3 + 'px,' + ( e.clientY - r.top - r.height / 2 ) * 0.3 + 'px)';
			} );
			el.addEventListener( 'mouseleave', function () {
				el.style.transition = 'transform 0.7s cubic-bezier(0.2, 0.8, 0.2, 1)';
				el.style.transform = '';
			} );
		} );

		$$( '[data-tilt]' ).forEach( function ( el ) {
			el.addEventListener( 'mousemove', function ( e ) {
				var r = el.getBoundingClientRect();
				var px = ( e.clientX - r.left ) / r.width - 0.5;
				var py = ( e.clientY - r.top ) / r.height - 0.5;
				el.style.transition = 'transform 0.12s';
				el.style.transform = 'perspective(900px) rotateY(' + px * 9 + 'deg) rotateX(' + -py * 9 + 'deg) translateY(-6px)';
			} );
			el.addEventListener( 'mouseleave', function () {
				el.style.transition = '';
				el.style.transform = '';
			} );
		} );
	}

	/* ---- Mobile menu ---- */
	var toggle = $( '.nav__toggle' );
	if ( toggle ) {
		var setOpen = function ( open ) {
			nav.classList.toggle( 'is-open', open );
			toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			body.style.overflow = open ? 'hidden' : '';
		};
		toggle.addEventListener( 'click', function () { setOpen( ! nav.classList.contains( 'is-open' ) ); } );
		$$( '.nav__links a' ).forEach( function ( a ) { a.addEventListener( 'click', function () { setOpen( false ); } ); } );
	}
} )();
