<?php
/**
 * Customizer sections (Appearance > Customize): the engine. The sections themselves live in
 * inc/customizer/<id>.php, one file each, returning [ title, description, fields, selector/template or refresh, everywhere ].
 *
 * Each section becomes a Customizer section whose settings are theme mods "tcc_<section>_<key>".
 * Templates read them with tcc_mod( '<section>', '<key>' ) and images with tcc_mod_img(). Changes preview
 * live: the whole template part is re-rendered (selective refresh).
 *
 * To make another section editable: add inc/customizer/<id>.php, add <id> to the list in
 * tcc_customizer_sections() and replace the hard-coded copy in its template part with tcc_mod() calls.
 * Chinese tags (<b lang="zh">) stay hard-coded (AGENTS.md: ask before changing).
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

/**
 * Field definition.
 *
 * @param string     $label    Control label.
 * @param string     $type     text | textarea | html (text allowing <mark>) | url | email | media | number | select.
 * @param string|int $fallback Demo E default. url: full URL, "#anchor" or a Demo page name for tcc_url().
 *                             media: bundled asset path used when no image is chosen.
 * @param bool       $required true = an emptied value falls back to the default; false = empty hides the element.
 * @param array      $extra    select: 'choices' => callable returning [ value => label ] (called only in the Customizer).
 *                             number: 'input_attrs' => [ min, max ]. Any: 'description'.
 */
function tcc_cf( $label, $type, $fallback, $required = false, $extra = array() ) {
	return array_merge(
		array(
			'label'    => $label,
			'type'     => $type,
			'default'  => $fallback,
			'required' => $required || in_array( $type, array( 'url', 'media', 'number', 'select' ), true ),
		),
		$extra
	);
}

/**
 * Choices for the "lead teacher" dropdown.
 */
function tcc_teacher_choices() {
	$choices = array(
		'auto' => __( 'Tự động (giáo viên có đánh dấu "Giáo viên nổi bật")', 'tcc' ),
		'none' => __( 'Không hiển thị khối nổi bật', 'tcc' ),
	);
	foreach ( get_posts( array( 'post_type' => 'giao_vien', 'posts_per_page' => 100, 'orderby' => 'menu_order title', 'order' => 'ASC' ) ) as $tcc_t ) {
		$choices[ (string) $tcc_t->ID ] = get_the_title( $tcc_t );
	}
	return $choices;
}

/**
 * All editable sections.
 */
function tcc_customizer_sections() {
	static $sections = null;
	if ( null !== $sections ) {
		return $sections;
	}

	// One file per section in inc/customizer/<id>.php, each returning [ title, description, fields, … ].
	// Site-wide sections first, then the home sections in page order (= order in the Customizer).
	// Each file runs in its own scope, so helper variables in one file never leak into the next.
	$load     = static function ( $file ) {
		return require $file;
	};
	$sections = array();
	foreach ( array( 'contact', 'header', 'seo', 'hero', 'why', 'teachers', 'roadmap', 'courses', 'results', 'schedule', 'register', 'footer' ) as $id ) {
		$sections[ $id ] = $load( __DIR__ . "/customizer/{$id}.php" );
	}
	return $sections;
}

/**
 * Read a value. Customizer > (hero title/lead only: old SCF field on the homepage) > Demo E default.
 * Optional fields return '' when emptied so the template can hide them.
 * url: resolved to a full URL. media: attachment ID or 0 (use tcc_mod_img() to print).
 *
 * @param string $section Section id.
 * @param string $key     Field key.
 */
function tcc_mod( $section, $key ) {
	$field = tcc_customizer_sections()[ $section ]['fields'][ $key ];
	$value = get_theme_mod( "tcc_{$section}_{$key}", null );

	if ( 'media' === $field['type'] ) {
		return (int) $value;
	}
	if ( 'number' === $field['type'] ) {
		return $value ? max( 1, (int) $value ) : (int) $field['default'];
	}
	if ( null === $value && 'hero' === $section && in_array( $key, array( 'title', 'lead' ), true ) ) {
		$value = tcc_field( "hero_{$key}", (int) get_option( 'page_on_front' ), null );
	}
	if ( null === $value || ( '' === $value && $field['required'] ) ) {
		$value = $field['default'];
		if ( 'url' === $field['type'] && ! preg_match( '~^(#|https?://|/)~', $value ) ) {
			$parts = explode( '#', $value, 2 ); // "hoc-vien#cam-nhan" = page + anchor.
			$value = tcc_url( $parts[0] ) . ( isset( $parts[1] ) ? '#' . $parts[1] : '' );
		}
	}
	return $value;
}

/**
 * Hero shortcut (kept for template-parts/home/hero.php).
 *
 * @param string $key Field key.
 */
function tcc_hero( $key ) {
	return tcc_mod( 'hero', $key );
}

/**
 * Print a Customizer image: chosen attachment (with srcset) or the bundled default.
 *
 * @param string $section Section id.
 * @param string $key     Media field key.
 * @param array  $attr    Attributes (alt, loading, fetchpriority...). Lazy by default; pass 'loading' => 'eager' above the fold.
 * @param string $size    Image size of a chosen attachment (e.g. 'tcc-card' for small thumbnails).
 */
function tcc_mod_img( $section, $key, $attr = array(), $size = 'large' ) {
	$id = tcc_mod( $section, $key );
	if ( $id && wp_attachment_is_image( $id ) ) {
		return wp_get_attachment_image( $id, $size, false, $attr );
	}
	return tcc_asset_img( tcc_customizer_sections()[ $section ]['fields'][ $key ]['default'], $attr );
}

/**
 * Allow only <mark class="…">.
 *
 * @param string $value Raw value.
 */
function tcc_sanitize_mark( $value ) {
	return wp_kses( $value, array( 'mark' => array( 'class' => true ) ) );
}

add_action(
	'customize_register',
	function ( WP_Customize_Manager $wp_customize ) {
		$sanitizers = array(
			'html'     => 'tcc_sanitize_mark',
			'textarea' => 'sanitize_textarea_field',
			'url'      => 'esc_url_raw',
			'media'    => 'absint',
			'number'   => 'absint',
			'text'     => 'sanitize_text_field',
			'email'    => 'sanitize_email',
		);
		$priority   = 30;

		foreach ( tcc_customizer_sections() as $section => $conf ) {
			$wp_customize->add_section(
				"tcc_{$section}",
				array(
					'title'           => $conf['title'],
					'description'     => $conf['description'],
					'priority'        => $priority++,
					'active_callback' => empty( $conf['everywhere'] ) ? 'is_front_page' : '__return_true',
				)
			);

			$ids = array();
			foreach ( $conf['fields'] as $key => $field ) {
				$id    = "tcc_{$section}_{$key}";
				$ids[] = $id;

				if ( 'media' === $field['type'] ) {
					$default = 0;
				} elseif ( 'hero' === $section && in_array( $key, array( 'title', 'lead' ), true ) ) {
					$default = tcc_mod( $section, $key ); // Shows old SCF content if any.
				} else {
					$default = $field['default'];
				}

				$choices = 'select' === $field['type'] ? call_user_func( $field['choices'] ) : array();
				if ( 'select' === $field['type'] ) {
					$sanitize = function ( $value, $setting ) use ( $choices ) {
						return isset( $choices[ (string) $value ] ) ? (string) $value : $setting->default;
					};
				} else {
					$sanitize = $sanitizers[ $field['type'] ];
				}

				$wp_customize->add_setting(
					$id,
					array(
						'default'           => $default,
						'sanitize_callback' => $sanitize,
						'transport'         => empty( $conf['refresh'] ) ? 'postMessage' : 'refresh',
					)
				);

				if ( 'media' === $field['type'] ) {
					$wp_customize->add_control(
						new WP_Customize_Media_Control(
							$wp_customize,
							$id,
							array(
								'label'       => $field['label'],
								'description' => __( 'Để trống sẽ dùng ảnh mẫu Demo E.', 'tcc' ),
								'section'     => "tcc_{$section}",
								'mime_type'   => 'image',
							)
						)
					);
				} else {
					$wp_customize->add_control(
						$id,
						array(
							'label'       => $field['label'],
							'description' => isset( $field['description'] ) ? $field['description'] : '',
							'section'     => "tcc_{$section}",
							'type'        => 'html' === $field['type'] ? 'text' : $field['type'],
							'choices'     => $choices,
							'input_attrs' => isset( $field['input_attrs'] ) ? $field['input_attrs'] : array(),
						)
					);
				}
			}

			if ( ! empty( $conf['refresh'] ) ) {
				continue;
			}

			// Live preview: re-render the whole template part when any of its settings changes.
			$template = $conf['template'];
			$wp_customize->selective_refresh->add_partial(
				"tcc_{$section}",
				array(
					'selector'            => $conf['selector'],
					'container_inclusive' => true,
					'settings'            => $ids,
					'render_callback'     => function () use ( $template ) {
						get_template_part( $template );
					},
				)
			);
		}
	}
);

// Re-rendered parts miss the scroll fade-in / timeline draw-in (script.js runs once), so show them right away.
add_action(
	'wp_enqueue_scripts',
	function () {
		if ( ! is_customize_preview() ) {
			return;
		}
		wp_add_inline_script(
			'customize-selective-refresh',
			'wp.customize.selectiveRefresh.bind("partial-content-rendered",function(p){if(p.container){p.container.find("[data-reveal],[data-draw]").addBack("[data-reveal],[data-draw]").addClass("is-in");}});'
		);
	},
	20
);
