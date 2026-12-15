<?php
/**
 * Hearth theme setup: one small stylesheet for what theme.json cannot express, and a block style.
 *
 * @package Hearth
 */

declare(strict_types=1);

defined( 'ABSPATH' ) || exit;

add_action(
	'wp_enqueue_scripts',
	static function (): void {
		$path = get_theme_file_path( 'assets/css/theme.css' );
		wp_enqueue_style( 'hearth', get_theme_file_uri( 'assets/css/theme.css' ), array(), (string) filemtime( $path ) );
		// Under 1 KB: with a path WordPress prints it inline instead of costing a render-blocking request.
		wp_style_add_data( 'hearth', 'path', $path );
	}
);

add_action(
	'init',
	static function (): void {
		register_block_style(
			'core/quote',
			array(
				'name'  => 'hearth-sign',
				'label' => __( 'Enamel sign', 'hearth' ),
			)
		);
		add_editor_style( 'assets/css/theme.css' );
	}
);
