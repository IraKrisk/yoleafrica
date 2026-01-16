<?php

// enqueue scripts

add_action( 'wp_enqueue_scripts', 'yole_africa_style' );

				function yole_africa_style() {
					wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
					wp_enqueue_style( 'child-style', get_stylesheet_directory_uri() . '/style.css', array('parent-style') ); 
				}


// update CSS for admin dashboard

function ya_admin_style() {
    wp_enqueue_style('admin-styles', get_bloginfo( 'stylesheet_directory' ) . '/admin.css');
}

add_action('admin_enqueue_scripts', 'ya_admin_style');	


// register category taxonomy for portfolio

add_action( 'init', function() {
	register_taxonomy_for_object_type( 'category', 'portfolio' );
}, 50 );


// enable webp upload

function allow_webp_uploads($mimes) {
    $mimes['webp'] = 'image/webp';
    return $mimes;
}

add_filter('upload_mimes', 'allow_webp_uploads');