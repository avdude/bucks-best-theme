( function () {
	var header = document.getElementById( 'bbt-header' );
	if ( ! header ) { return; }

	function wire( btnId, cls, focusSel ) {
		var btn = document.getElementById( btnId );
		if ( ! btn ) { return; }
		btn.addEventListener( 'click', function () {
			var open = header.classList.toggle( cls );
			btn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			if ( open && focusSel ) {
				var f = header.querySelector( focusSel );
				if ( f ) { f.focus(); }
			}
		} );
	}
	wire( 'bbt-menu-toggle', 'bbt-nav-open' );
	wire( 'bbt-search-toggle', 'bbt-search-open', '#bbt-search-form input[type="search"]' );

	document.addEventListener( 'keydown', function ( e ) {
		if ( e.key === 'Escape' ) {
			header.classList.remove( 'bbt-nav-open', 'bbt-search-open' );
		}
	} );
}() );
