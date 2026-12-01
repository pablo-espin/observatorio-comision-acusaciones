/* FEDe Semáforo, front end: side index and mobile bar built from the article's H2 headings,
   popovers for WordPress footnotes and glossary terms. */
( function () {
	var root = document.querySelector( '.fede-sem' );
	if ( ! root ) {
		return;
	}
	var D = window.FEDE_SEM || { i18n: {}, terms: {}, glossaryUrl: '' };
	var t = D.i18n;
	var body = root.querySelector( '.fede-sem-body' );
	var rail = root.querySelector( '.fede-sem-rail' );
	var list = rail.querySelector( 'ol' );
	var cur = root.querySelector( '.fede-sem-cur' );
	var toggle = root.querySelector( '.fede-sem-toggle' );
	var scrim = root.querySelector( '.fede-sem-scrim' );

	/* ---------- index from H2s (not those inside the Posición box or a test item) ---------- */
	function slug( s ) {
		return s.toLowerCase().normalize( 'NFD' ).replace( /[̀-ͯ]/g, '' ).replace( /[^a-z0-9]+/g, '-' ).replace( /^-|-$/g, '' ).slice( 0, 60 ) || 'seccion';
	}
	// Section titles (H2) and subtitles (H3), in page order. Titles inside blocks (tests, cards, tables...) are left out.
	var heads = Array.prototype.filter.call( body.querySelectorAll( 'h2, h3' ), function ( h ) {
		return ! h.closest( '.fede-posicion, .fede-test, .fede-card, .fede-minuto, .fede-tabla, .fede-recuadro, .fede-capsula, .wp-block-details, .wp-block-table' ) && h.textContent.trim();
	} );
	var sections = heads.filter( function ( h ) {
		return h.tagName === 'H2';
	} );

	// Diagnostic only (changes nothing): name any theme element that still stops the index from sticking.
	( function () {
		for ( var n = rail.parentElement; n && n !== document.documentElement; n = n.parentElement ) {
			var cs = getComputedStyle( n );
			if ( /hidden|auto|scroll/.test( cs.overflowX + ' ' + cs.overflowY ) && n !== document.body ) {
				window.console && console.warn( 'FEDe Semáforo: el índice no puede quedar fijo porque este elemento tiene overflow ' + cs.overflowX + '/' + cs.overflowY + ':', n );
			}
		}
	} )();
	if ( sections.length < 2 ) {
		root.classList.add( 'no-index' );
	}
	var used = {};
	var links = heads.map( function ( h ) {
		if ( ! h.id ) {
			var id = slug( h.textContent );
			while ( used[ id ] || document.getElementById( id ) ) {
				id += '-2';
			}
			h.id = id;
		}
		used[ h.id ] = true;
		var li = document.createElement( 'li' );
		if ( h.tagName === 'H3' ) {
			li.className = 'is-sub';
		}
		var a = document.createElement( 'a' );
		a.href = '#' + h.id;
		a.textContent = h.textContent.trim();
		li.appendChild( a );
		list.appendChild( li );
		return a;
	} );
	if ( links.length && cur ) {
		cur.textContent = links[ 0 ].textContent;
	}
	// scrollspy: the current section is the last H2 above 30% of the screen height
	var active = -1;
	var ticking = false;
	function spy() {
		ticking = false;
		var line = window.innerHeight * 0.3;
		var idx = 0;
		for ( var i = 0; i < heads.length; i++ ) {
			if ( heads[ i ].getBoundingClientRect().top <= line ) {
				idx = i;
			}
		}
		if ( idx === active || ! links[ idx ] ) {
			return;
		}
		active = idx;
		links.forEach( function ( a, j ) {
			a.setAttribute( 'aria-current', j === idx ? 'true' : 'false' );
		} );
		if ( cur ) {
			cur.textContent = links[ idx ].textContent;
		}
		// keep the current entry visible when the index is taller than the screen
		if ( rail.scrollHeight > rail.clientHeight ) {
			var a = links[ idx ];
			var top = a.offsetTop; // the rail is positioned (sticky / fixed), so this is relative to it
			if ( top < rail.scrollTop || top + a.offsetHeight > rail.scrollTop + rail.clientHeight ) {
				rail.scrollTop = Math.max( 0, top - rail.clientHeight / 3 );
			}
		}
	}
	window.addEventListener( 'scroll', function () {
		if ( ! ticking ) {
			ticking = true;
			window.requestAnimationFrame( spy );
		}
	}, { passive: true } );
	window.addEventListener( 'resize', spy );
	spy();

	/* ---------- mobile drawer ---------- */
	function setNav( open ) {
		document.body.classList.toggle( 'fede-sem-open', open );
		toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		toggle.setAttribute( 'aria-label', open ? t.closeIndex : t.openIndex );
		if ( open && links[ 0 ] ) {
			links[ 0 ].focus( { preventScroll: true } );
		}
	}
	toggle.addEventListener( 'click', function () {
		setNav( ! document.body.classList.contains( 'fede-sem-open' ) );
	} );
	scrim.addEventListener( 'click', function () {
		setNav( false );
	} );
	links.forEach( function ( a ) {
		a.addEventListener( 'click', function () {
			setNav( false );
		} );
	} );

	/* ---------- "Tabla FEDe": copy each column header onto its cells (data-label), so the stacked
	   layout on small screens can show which column a cell belongs to. Text only, never HTML. ---------- */
	Array.prototype.forEach.call( body.querySelectorAll( '.wp-block-table.is-style-fede table' ), function ( table ) {
		var headRow = table.tHead && table.tHead.rows[ 0 ];
		if ( ! headRow ) {
			return;
		}
		var labels = [];
		Array.prototype.forEach.call( headRow.cells, function ( th ) {
			var copy = th.cloneNode( true );
			Array.prototype.forEach.call( copy.querySelectorAll( 'br' ), function ( br ) {
				br.replaceWith( ' ' );
			} );
			var text = copy.textContent.replace( /\s+/g, ' ' ).trim();
			for ( var k = 0; k < ( th.colSpan || 1 ); k++ ) {
				labels.push( text );
			}
		} );
		Array.prototype.forEach.call( table.tBodies, function ( tb ) {
			Array.prototype.forEach.call( tb.rows, function ( tr ) {
				var col = 0;
				Array.prototype.forEach.call( tr.cells, function ( td ) {
					if ( labels[ col ] ) {
						td.setAttribute( 'data-label', labels[ col ] );
					}
					col += td.colSpan || 1;
				} );
			} );
		} );
	} );

	/* ---------- switch (trámite): buttons [data-m] show the matching flow list and the
	   paragraphs whose extra CSS class is fede-flujo-<m> ---------- */
	Array.prototype.forEach.call( body.querySelectorAll( '.fede-switch' ), function ( sw ) {
		var btns = sw.querySelectorAll( 'button[data-m]' );
		function show( m ) {
			Array.prototype.forEach.call( btns, function ( b ) {
				b.setAttribute( 'aria-pressed', b.getAttribute( 'data-m' ) === m ? 'true' : 'false' );
			} );
			Array.prototype.forEach.call( sw.querySelectorAll( '[data-panel]' ), function ( p ) {
				p.hidden = p.getAttribute( 'data-panel' ) !== m;
			} );
			Array.prototype.forEach.call( btns, function ( b ) {
				var k = b.getAttribute( 'data-m' );
				Array.prototype.forEach.call( body.querySelectorAll( '.fede-flujo-' + k ), function ( p ) {
					p.hidden = k !== m;
				} );
			} );
		}
		Array.prototype.forEach.call( btns, function ( b ) {
			b.addEventListener( 'click', function () {
				show( b.getAttribute( 'data-m' ) );
			} );
		} );
		var first = sw.querySelector( 'button[data-default]' ) || btns[ 0 ];
		if ( first ) {
			show( first.getAttribute( 'data-m' ) );
		}
	} );

	/* ---------- popovers: footnotes and glossary terms ---------- */
	var pop = document.querySelector( '.fede-sem-pop' );
	var anchor = null;
	function make( tag, cls, text ) {
		var n = document.createElement( tag );
		if ( cls ) {
			n.className = cls;
		}
		if ( text ) {
			n.textContent = text;
		}
		return n;
	}
	// Built with DOM methods only: titles, labels and link targets are never parsed as HTML.
	// "content" is either a node (footnotes: a copy of the note's own elements) or the glossary
	// definition, which the server has already filtered with wp_kses_post.
	function openPop( btn, title, content, href, label ) {
		anchor = btn;
		pop.textContent = '';
		var head = make( 'div', 'fede-sem-pop__head' );
		head.appendChild( make( 'span', '', title ) );
		var close = make( 'button', '', '×' );
		close.type = 'button';
		close.setAttribute( 'aria-label', t.close || 'Cerrar' );
		close.addEventListener( 'click', closePop );
		head.appendChild( close );
		pop.appendChild( head );
		var bodyEl = make( 'div', 'fede-sem-pop__body' );
		if ( typeof content === 'string' ) {
			bodyEl.innerHTML = content;
		} else {
			bodyEl.appendChild( content );
		}
		pop.appendChild( bodyEl );
		if ( href ) {
			var more = make( 'div', 'fede-sem-pop__more' );
			var link = make( 'a', '', label );
			link.setAttribute( 'href', href );
			more.appendChild( link );
			pop.appendChild( more );
		}
		pop.hidden = false;
		pop.setAttribute( 'aria-label', title );
		var r = btn.getBoundingClientRect();
		var w = pop.offsetWidth;
		var h = pop.offsetHeight;
		var x = Math.min( Math.max( 16, r.left ), window.innerWidth - w - 16 );
		var y = r.bottom + 8;
		if ( y + h > window.innerHeight - 16 ) {
			y = Math.max( 16, r.top - h - 8 );
		}
		pop.style.left = x + 'px';
		pop.style.top = y + 'px';
	}
	function closePop() {
		if ( pop.hidden ) {
			return;
		}
		pop.hidden = true;
		if ( anchor ) {
			anchor.focus( { preventScroll: true } );
			anchor = null;
		}
	}
	function flash( el ) {
		el.classList.add( 'fede-flash' );
		setTimeout( function () {
			el.classList.remove( 'fede-flash' );
		}, 1800 );
	}

	// glossary terms become keyboard-reachable buttons
	Array.prototype.forEach.call( body.querySelectorAll( '.fede-term[data-term]' ), function ( s ) {
		if ( D.terms[ s.getAttribute( 'data-term' ) ] ) {
			s.setAttribute( 'tabindex', '0' );
			s.setAttribute( 'role', 'button' );
		}
	} );

	function activate( e, target ) {
		var fn = target.closest( 'sup.fn a, sup[data-fn] a' );
		if ( fn && body.contains( fn ) ) {
			// Only a real footnote: a plain id (WordPress uses UUIDs) that points to an item of the
			// footnotes list in this article. Anything else is left as an ordinary link.
			var id = ( fn.getAttribute( 'href' ) || '' ).replace( /^#/, '' );
			if ( ! /^[A-Za-z0-9_-]+$/.test( id ) ) {
				return false;
			}
			var li = document.getElementById( id );
			if ( ! li || ! li.matches( '.wp-block-footnotes li' ) || ! body.contains( li ) ) {
				return false;
			}
			e.preventDefault();
			if ( anchor === fn && ! pop.hidden ) {
				closePop();
				return true;
			}
			var copy = li.cloneNode( true );
			Array.prototype.forEach.call( copy.querySelectorAll( 'a[href$="-link"]' ), function ( back ) {
				back.remove();
			} );
			copy.removeAttribute( 'id' );
			var frag = document.createDocumentFragment();
			while ( copy.firstChild ) {
				frag.appendChild( copy.firstChild );
			}
			openPop( fn, t.note + ' ' + fn.textContent.trim(), frag, '#' + id, t.seeSources );
			return true;
		}
		var term = target.closest( '.fede-term[data-term]' );
		if ( term && body.contains( term ) ) {
			var d = D.terms[ term.getAttribute( 'data-term' ) ];
			if ( ! d ) {
				return false;
			}
			e.preventDefault();
			if ( anchor === term && ! pop.hidden ) {
				closePop();
				return true;
			}
			openPop( term, d.title, d.def, D.glossaryUrl ? D.glossaryUrl + '#' + d.anchor : '', t.seeGlossary );
			return true;
		}
		return false;
	}

	document.addEventListener( 'click', function ( e ) {
		if ( activate( e, e.target ) ) {
			e.stopPropagation();
			return;
		}
		var more = e.target.closest( '.fede-sem-pop__more a' );
		if ( more ) {
			var hash = more.getAttribute( 'href' );
			pop.hidden = true;
			anchor = null;
			if ( hash.charAt( 0 ) === '#' ) {
				var dest = document.getElementById( hash.slice( 1 ) );
				if ( dest ) {
					flash( dest );
				}
			}
			return;
		}
		if ( ! pop.hidden && ! pop.contains( e.target ) ) {
			closePop();
		}
	} );
	document.addEventListener( 'keydown', function ( e ) {
		if ( e.key === 'Escape' ) {
			if ( ! pop.hidden ) {
				closePop();
			} else if ( document.body.classList.contains( 'fede-sem-open' ) ) {
				setNav( false );
				toggle.focus();
			}
		}
		if ( ( e.key === 'Enter' || e.key === ' ' ) && e.target.matches && e.target.matches( '.fede-term[data-term]' ) ) {
			activate( e, e.target );
		}
	} );
	window.addEventListener( 'scroll', function () {
		if ( ! pop.hidden ) {
			pop.hidden = true;
			anchor = null;
		}
	}, { passive: true } );
} )();
