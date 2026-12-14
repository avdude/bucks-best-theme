/* Bucks Best Theme: marks the header once the page scrolls, for its shadow. */
( function () {
	var root = document.body;
	if ( ! root || ! root.classList.contains( 'bbt-sticky-header' ) ) {
		return;
	}
	var ticking = false;
	function update() {
		root.classList.toggle( 'bbt-scrolled', window.scrollY > 8 );
		ticking = false;
	}
	window.addEventListener( 'scroll', function () {
		if ( ! ticking ) {
			window.requestAnimationFrame( update );
			ticking = true;
		}
	}, { passive: true } );
	update();
}() );
