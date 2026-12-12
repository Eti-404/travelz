// WPCode ID: 215414 | Title: TravelZ: Empty cart button → Return to Home | Status: publish
// No shop page on this site: send the empty-cart button to the homepage instead.
add_filter( 'woocommerce_return_to_shop_redirect', function () {
	return home_url( '/' );
} );

add_filter( 'woocommerce_return_to_shop_text', function () {
	return 'Return to Home';
} );