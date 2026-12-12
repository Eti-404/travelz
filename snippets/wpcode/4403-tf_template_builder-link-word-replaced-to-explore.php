// WPCode ID: 4403 | Title: tf_template_builder link word replaced to explore | Status: publish
/**
 * Use /explore/ for Tourfic Template Builder URLs WITHOUT any redirect hop.
 */
add_action('init', function () {
    // Make /explore/{slug}/ resolve to the tf_template_builder CPT
    add_rewrite_rule(
        '^explore/([^/]+)/?$',
        'index.php?post_type=tf_template_builder&name=$matches[1]',
        'top'
    );
}, 5);

add_filter('post_type_link', function ($permalink, $post) {
    if ($post && $post->post_type === 'tf_template_builder') {
        // Ensure WP generates /explore/{slug}/ links
        $permalink = preg_replace('#/tf_template_builder/#', '/explore/', $permalink);
    }
    return $permalink;
}, 10, 2);
