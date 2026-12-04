<?php
add_action(
	'after_setup_theme',
	function () {
		add_theme_support( 'title-tag' );
	}
);

add_action(
	'wp_enqueue_scripts',
	function () {
		$uri = get_template_directory_uri();
		wp_enqueue_style( 'marvel-main', $uri . '/css/main.css', array(), '1.0.0' );
		wp_enqueue_style( 'marvel-form', $uri . '/css/form.css', array( 'marvel-main' ), '1.0.0' );
		wp_enqueue_script( 'marvel-main', $uri . '/js/main.js', array(), '1.0.0', true );
	}
);