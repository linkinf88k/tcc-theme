<?php
/**
 * SEO basics without a plugin (PLAN.md phase 5, D5).
 *
 * - Meta description, Open Graph and Twitter card from the theme's own fields (hero lead, excerpt, featured
 *   image…), with the Customizer section "SEO & chia sẻ" for the homepage and the default share image.
 * - JSON-LD: EducationalOrganization + campuses and WebSite on the homepage, BreadcrumbList from the page hero
 *   (template-parts/page-hero.php), Course on course pages, FAQPage from the FAQ repeaters.
 *
 * When an SEO plugin is active (Rank Math, Yoast, SEOPress, AIOSEO) the theme steps back: the plugin prints the
 * meta tags, organization and breadcrumbs; the theme only adds Course and FAQPage, which plugins do not build
 * from these fields. Filter "tcc_schema" (array of nodes) to change or drop nodes.
 *
 * @package tcc
 */

defined( 'ABSPATH' ) || exit;

/**
 * Active SEO plugin: yoast | rankmath | seopress | aioseo | '' (none).
 */
function tcc_seo_plugin() {
	if ( defined( 'WPSEO_VERSION' ) ) {
		return 'yoast';
	}
	if ( defined( 'RANK_MATH_VERSION' ) ) {
		return 'rankmath';
	}
	if ( defined( 'SEOPRESS_VERSION' ) ) {
		return 'seopress';
	}
	if ( defined( 'AIOSEO_VERSION' ) ) {
		return 'aioseo';
	}
	return '';
}

/**
 * Plain text cut to about 160 characters on a word boundary.
 *
 * @param string $text Text (HTML allowed).
 * @param int    $max  Max characters.
 */
function tcc_seo_trim( $text, $max = 160 ) {
	$text = trim( preg_replace( '~\s+~u', ' ', wp_strip_all_tags( strip_shortcodes( (string) $text ) ) ) );
	if ( mb_strlen( $text ) <= $max ) {
		return $text;
	}
	$cut = mb_substr( $text, 0, $max - 1 );
	$pos = mb_strrpos( $cut, ' ' );
	return rtrim( false !== $pos && $pos > $max * 0.6 ? mb_substr( $cut, 0, $pos ) : $cut, ' ,.;:–-' ) . '…';
}

/**
 * Description of the current page (the same text the visitor reads under the H1).
 */
function tcc_seo_description() {
	$text = '';
	if ( is_front_page() ) {
		$text = tcc_mod( 'seo', 'home_description' );
		if ( '' === $text ) {
			$text = tcc_hero( 'lead' );
		}
	} elseif ( is_post_type_archive( 'khoa_hoc' ) ) {
		$text = tcc_opt( 'kh_hero_lead' );
	} elseif ( is_post_type_archive( 'giao_vien' ) ) {
		$text = tcc_opt( 'gv_hero_lead' );
	} elseif ( is_post_type_archive( 'lop_hoc' ) ) {
		$text = tcc_opt( 'lk_hero_lead' );
	} elseif ( is_category() ) {
		$text = term_description();
	} elseif ( is_singular() ) {
		$id = get_queried_object_id();
		if ( has_excerpt( $id ) ) {
			$text = get_the_excerpt( $id );
		} else {
			$keys = array(
				'page'       => array( 'hero_lead' ),
				'khoa_hoc'   => array( 'course_intro' ),
				'giao_vien'  => array( 'teacher_intro' ),
				'cau_chuyen' => array( 'story_lead', 'story_headline' ),
			);
			foreach ( $keys[ get_post_type( $id ) ] ?? array() as $key ) {
				$text = (string) tcc_field( $key, $id );
				if ( '' !== $text ) {
					break;
				}
			}
			if ( '' === $text && 'post' === get_post_type( $id ) ) {
				$text = get_post_field( 'post_content', $id );
			}
		}
	}
	if ( '' === trim( (string) $text ) ) {
		$text = get_bloginfo( 'description' );
	}
	return tcc_seo_trim( $text );
}

/**
 * Share image of the current page: [ url, width, height ] or null.
 */
function tcc_seo_image() {
	$id = is_singular() ? get_queried_object_id() : 0;
	if ( $id && has_post_thumbnail( $id ) ) {
		$img = wp_get_attachment_image_src( get_post_thumbnail_id( $id ), 'large' );
		if ( $img ) {
			return array_slice( $img, 0, 3 );
		}
	}
	$file = $id ? get_post_meta( $id, '_tcc_demo_img', true ) : '';
	$file = $file ? 'img/' . $file : '';
	if ( ! $file ) {
		$att = tcc_mod( 'seo', 'share_image' );
		if ( $att ) {
			$img = wp_get_attachment_image_src( $att, 'large' );
			return $img ? array_slice( $img, 0, 3 ) : null;
		}
		$file = tcc_customizer_sections()['seo']['fields']['share_image']['default'];
	}
	$size = wp_getimagesize( get_theme_file_path( 'assets/' . $file ) );
	return array( tcc_asset( $file ), $size ? $size[0] : 0, $size ? $size[1] : 0 );
}

/**
 * Canonical-ish URL of the current request (core prints <link rel="canonical"> on singular pages).
 */
function tcc_seo_url() {
	if ( is_singular() ) {
		return get_permalink( get_queried_object_id() );
	}
	if ( is_front_page() ) {
		return home_url( '/' );
	}
	if ( is_post_type_archive() ) {
		return get_post_type_archive_link( get_query_var( 'post_type' ) );
	}
	if ( is_category() ) {
		return get_category_link( get_queried_object_id() );
	}
	return '';
}

// Meta description + Open Graph + Twitter card (only without an SEO plugin).
add_action(
	'wp_head',
	function () {
		if ( tcc_seo_plugin() || is_404() || is_search() ) {
			return;
		}
		$desc  = tcc_seo_description();
		$title = wp_get_document_title();
		$image = tcc_seo_image();
		$tags  = array(
			array( 'name', 'description', $desc ),
			array( 'property', 'og:locale', 'vi_VN' ),
			array( 'property', 'og:type', is_singular( 'post' ) ? 'article' : 'website' ),
			array( 'property', 'og:site_name', get_bloginfo( 'name' ) ),
			array( 'property', 'og:title', $title ),
			array( 'property', 'og:description', $desc ),
			array( 'property', 'og:url', tcc_seo_url() ),
		);
		if ( $image ) {
			$tags[] = array( 'property', 'og:image', $image[0] );
			if ( $image[1] ) {
				$tags[] = array( 'property', 'og:image:width', $image[1] );
				$tags[] = array( 'property', 'og:image:height', $image[2] );
			}
		}
		if ( is_singular( 'post' ) ) {
			$tags[] = array( 'property', 'article:published_time', get_the_date( 'c' ) );
			$tags[] = array( 'property', 'article:modified_time', get_the_modified_date( 'c' ) );
		}
		$tags[] = array( 'name', 'twitter:card', $image ? 'summary_large_image' : 'summary' );
		echo "\n<!-- TCC SEO (inc/seo.php) -->\n";
		foreach ( $tags as list( $attr, $key, $value ) ) {
			if ( '' !== (string) $value ) {
				printf( '<meta %s="%s" content="%s">' . "\n", esc_attr( $attr ), esc_attr( $key ), esc_attr( $value ) );
			}
		}
	},
	1
);

/**
 * Organization node: name, contact details, social profiles, campuses (co_so terms).
 */
function tcc_schema_organization() {
	$org = array(
		'@type' => 'EducationalOrganization',
		'@id'   => home_url( '/#organization' ),
		'name'  => get_bloginfo( 'name' ),
		'url'   => home_url( '/' ),
	);
	if ( get_site_icon_url() ) {
		$org['logo'] = get_site_icon_url( 512 );
	}
	if ( tcc_contact( 'hotline' ) ) {
		$org['telephone'] = tcc_contact( 'hotline' );
	}
	if ( tcc_contact( 'email' ) ) {
		$org['email'] = tcc_contact( 'email' );
	}
	$same = array();
	foreach ( array( 'facebook_url', 'tiktok_url' ) as $key ) {
		$url = tcc_contact( $key );
		if ( $url && str_starts_with( $url, 'http' ) ) {
			$same[] = $url;
		}
	}
	if ( $same ) {
		$org['sameAs'] = $same;
	}
	$places = array();
	foreach ( tcc_campuses() as $campus ) {
		if ( $campus['online'] || '' === $campus['address'] ) {
			continue;
		}
		$place = array(
			'@type'   => 'Place',
			'name'    => $campus['name'],
			'address' => array(
				'@type'          => 'PostalAddress',
				'streetAddress'  => $campus['address'],
				'addressCountry' => 'VN',
			),
		);
		if ( $campus['phone'] ) {
			$place['telephone'] = $campus['phone'];
		}
		if ( $campus['map'] && str_starts_with( $campus['map'], 'http' ) ) {
			$place['hasMap'] = $campus['map'];
		}
		$places[] = $place;
	}
	if ( $places ) {
		$org['location'] = $places;
	}
	return $org;
}

/**
 * FAQPage node from a repeater with question/answer rows.
 *
 * @param array[] $rows Rows.
 */
function tcc_schema_faq( $rows ) {
	$items = array();
	foreach ( (array) $rows as $row ) {
		if ( ! empty( $row['question'] ) && ! empty( $row['answer'] ) ) {
			$items[] = array(
				'@type'          => 'Question',
				'name'           => wp_strip_all_tags( $row['question'] ),
				'acceptedAnswer' => array(
					'@type' => 'Answer',
					'text'  => wp_strip_all_tags( $row['answer'] ),
				),
			);
		}
	}
	return $items ? array(
		'@type'      => 'FAQPage',
		'@id'        => tcc_seo_url() . '#faq',
		'mainEntity' => $items,
	) : null;
}

/**
 * Course node for a khoa_hoc post, with its upcoming classes as course instances.
 *
 * @param int $id Course ID.
 */
function tcc_schema_course( $id ) {
	$course = array(
		'@type'       => 'Course',
		'@id'         => get_permalink( $id ) . '#course',
		'name'        => get_the_title( $id ),
		'description' => tcc_seo_description(),
		'url'         => get_permalink( $id ),
		'inLanguage'  => 'zh',
		'provider'    => array(
			'@type'  => 'EducationalOrganization',
			'@id'    => home_url( '/#organization' ),
			'name'   => get_bloginfo( 'name' ),
			'sameAs' => home_url( '/' ),
		),
	);
	$level = (string) tcc_field( 'course_level', $id );
	if ( '' !== $level ) {
		$course['educationalLevel'] = $level;
	}
	$image = tcc_seo_image();
	if ( $image ) {
		$course['image'] = $image[0];
	}
	// Price is free text ("4.500.000đ / khóa", "Liên hệ"): only a plain number becomes an offer.
	$digits = preg_replace( '~\D~', '', (string) tcc_field( 'course_price', $id ) );
	if ( strlen( $digits ) >= 5 ) {
		$course['offers'] = array(
			'@type'         => 'Offer',
			'category'      => 'Paid',
			'price'         => (int) $digits,
			'priceCurrency' => 'VND',
			'url'           => get_permalink( $id ),
		);
	}
	$instances = array();
	foreach ( tcc_upcoming_classes( array( $id ), 10 ) as $class ) {
		$date = DateTime::createFromFormat( 'Ymd', (string) tcc_field( 'class_start_date', $class->ID ) );
		$mode = tcc_field( 'class_mode', $class->ID, 'offline' );
		$item = array(
			'@type'      => 'CourseInstance',
			'name'       => get_the_title( $class ),
			'courseMode' => 'online' === $mode ? 'Online' : 'Onsite',
		);
		if ( $date ) {
			$item['startDate'] = $date->format( 'Y-m-d' );
		}
		if ( tcc_field( 'class_time', $class->ID ) ) {
			$item['courseSchedule'] = array(
				'@type'       => 'Schedule',
				'description' => (string) tcc_field( 'class_time', $class->ID ),
			);
		}
		$campus = get_the_terms( $class, 'co_so' );
		if ( 'online' !== $mode && $campus && ! is_wp_error( $campus ) ) {
			$item['location'] = $campus[0]->name;
		}
		$instances[] = $item;
	}
	if ( $instances ) {
		$course['hasCourseInstance'] = $instances;
	}
	return $course;
}

/**
 * BreadcrumbList node from the page hero crumbs.
 *
 * @param array[] $crumbs  [ [ label, url ], … ] without the home page.
 * @param string  $current Current page label.
 */
function tcc_schema_breadcrumbs( $crumbs, $current ) {
	$items = array( array( __( 'Trang chủ', 'tcc' ), home_url( '/' ) ) );
	foreach ( (array) $crumbs as $crumb ) {
		$items[] = array( $crumb[0], $crumb[1] );
	}
	$id = is_singular() ? get_queried_object_id() : 0;
	if ( $id && wp_strip_all_tags( $current ) !== wp_strip_all_tags( get_the_title( $id ) ) ) {
		// The visible trail ends at a parent label (article category, "Câu chuyện học viên"): link it when it is a
		// category (Google allows no URL only on the last item), then add the page itself.
		$cats = is_singular( 'post' ) ? get_the_category( $id ) : array();
		if ( $cats ) {
			$items[] = array( $current, get_category_link( $cats[0] ) );
		}
		$items[] = array( get_the_title( $id ), get_permalink( $id ) );
	} else {
		$items[] = array( $current, tcc_seo_url() );
	}
	$list = array();
	foreach ( $items as $i => $item ) {
		$list[] = array_filter(
			array(
				'@type'    => 'ListItem',
				'position' => $i + 1,
				'name'     => wp_strip_all_tags( $item[0] ),
				'item'     => $item[1], // May be empty for the last item (allowed by Google).
			)
		);
	}
	return array(
		'@type'           => 'BreadcrumbList',
		'itemListElement' => $list,
	);
}

/**
 * Whether the theme prints the breadcrumb schema (plugins print their own: Yoast always, Rank Math when its
 * breadcrumbs are enabled).
 */
function tcc_schema_breadcrumbs_wanted() {
	$plugin = tcc_seo_plugin();
	if ( 'rankmath' === $plugin && class_exists( '\RankMath\Helper' ) && method_exists( '\RankMath\Helper', 'is_breadcrumbs_enabled' ) ) {
		return ! \RankMath\Helper::is_breadcrumbs_enabled();
	}
	return '' === $plugin;
}

/**
 * Print a JSON-LD graph.
 *
 * @param array $nodes Nodes (null entries are skipped).
 */
function tcc_schema_print( $nodes ) {
	$nodes = array_values( array_filter( (array) apply_filters( 'tcc_schema', $nodes ) ) );
	if ( ! $nodes ) {
		return;
	}
	$json = wp_json_encode(
		array(
			'@context' => 'https://schema.org',
			'@graph'   => $nodes,
		),
		JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG
	);
	echo "\n<script type=\"application/ld+json\">" . $json . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- JSON with JSON_HEX_TAG.
}

// Organization / WebSite (home, without plugin), Course and FAQPage (always).
add_action(
	'wp_head',
	function () {
		$nodes = array();
		if ( is_front_page() && ! tcc_seo_plugin() ) {
			$nodes[] = tcc_schema_organization();
			$nodes[] = array(
				'@type'      => 'WebSite',
				'@id'        => home_url( '/#website' ),
				'url'        => home_url( '/' ),
				'name'       => get_bloginfo( 'name' ),
				'inLanguage' => 'vi',
				'publisher'  => array( '@id' => home_url( '/#organization' ) ),
			);
		}
		if ( is_singular( 'khoa_hoc' ) ) {
			$id      = get_queried_object_id();
			$nodes[] = tcc_schema_course( $id );
			$nodes[] = tcc_schema_faq( tcc_rows( 'course_faq', $id ) );
		}
		if ( is_page() && (int) tcc_page_id( 'lien-he' ) === get_queried_object_id() ) {
			$nodes[] = tcc_schema_faq( tcc_rows( 'contact_faq', get_queried_object_id() ) );
		}
		tcc_schema_print( $nodes );
	},
	20
);
