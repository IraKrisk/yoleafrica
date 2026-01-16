<?php

// Multisite setting - check if current site is NOT site ID 4 (yoleafrica), then bail out early
if ( get_current_blog_id() !== 4 ) {
    return; // Stop execution on all other sites
}

// register taxonomy - portfolio category
function ya_create_my_taxonomy() {

    register_taxonomy(
        'portfolio_category',
        'portfolio',
        array(
            'label' => __( 'Portfolio Category' ),
            'rewrite' => array( 'slug' => 'portfolio-category' ),
            'hierarchical' => true,
            'show_in_rest' => true,
            'show_admin_column' => true,
        )
    );
}
add_action( 'init', 'ya_create_my_taxonomy' );


 // Pportfolio post type
function yole_post_type() {
 
  register_post_type('portfolio', array(
    'show_in_rest' => true,
    'supports' => array('title', 'editor', 'excerpt', 'author', 'thumbnail', 'revisions', 'custom-fields' ),
    'rewrite' => array('slug' => 'portfolio'),
    'has_archive' => true,
    'public' => true,
    'labels' => array(
      'name' => 'Portfolio',
      'add_new_item' => 'Add New Item',
      'edit_item' => 'Edit Item',
      'all_items' => 'All Items',
      'singular_name' => 'Portfolio'
    ),
    'taxonomies' => array( 'portfolio_category' ),
    'menu_icon' => 'dashicons-calendar'
  ));
}

add_action('init', 'yole_post_type', 9 );


add_action( 'init', function() {
	register_taxonomy_for_object_type( 'category', 'portfolio-category' );
}, 50 );