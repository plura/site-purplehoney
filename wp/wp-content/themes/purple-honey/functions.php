<?php
// Front-end styles
add_action('wp_enqueue_scripts', function () {
	wp_enqueue_style(
		'ph-tokens',
		get_theme_file_uri('assets/css/tokens.css'),
		[],
		wp_get_theme()->get('Version')
	);

	wp_enqueue_style(
		'ph-base',
		get_theme_file_uri('assets/css/base.css'),
		['ph-tokens'],
		wp_get_theme()->get('Version')
	);

	wp_enqueue_style(
		'ph-schemes',
		get_theme_file_uri('assets/css/schemes.css'),
		['ph-base', 'wp-block-library'],
		wp_get_theme()->get('Version')
	);
});

// Editor styles (ensures editor preview matches front)
add_action('after_setup_theme', function () {
	add_theme_support('editor-styles');
	add_editor_style([
		'assets/css/tokens.css',
		'assets/css/base.css',
		'assets/css/schemes.css',
	]);
});

// Register scheme styles in the Style picker for key container blocks
add_action('init', function () {
	$blocks = [
		'core/group',
		'core/cover',
		'core/columns',
		'core/column',
		'core/media-text',
	];

	$styles = [
		['scheme-light', 'Scheme: Light', true],
		['scheme-dark', 'Scheme: Dark'],
		['scheme-secondary', 'Scheme: Secondary'],
		['scheme-accent', 'Scheme: Accent'],
		['scheme-soft', 'Scheme: Soft'],
		['scheme-neutral', 'Scheme: Neutral'],
		['scheme-bg', 'Scheme: Brand BG'],
		['scheme-white', 'Scheme: White'],
		['scheme-black', 'Scheme: Black'],
		['scheme-outline', 'Scheme: Outline'],
		['scheme-compact', 'Scheme: Compact'],
	];

	foreach ($blocks as $block) {
		foreach ($styles as $s) {
			register_block_style($block, [
				'name'         => $s[0],
				'label'        => $s[1],
				'is_default'   => $s[2] ?? false,
				'style_handle' => 'ph-schemes',
			]);
		}
	}
});
