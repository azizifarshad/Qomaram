<?php
/**
 * Mega Mag Child theme setup, assets, and custom Qomaram section shortcodes.
 *
 * @package mega-mag-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'QOMARAM_CHILD_ASSETS_VER', '3.0.1' );

require_once get_stylesheet_directory() . '/inc/martyrs-cpt.php';
require_once get_stylesheet_directory() . '/inc/news-cpt.php';
require_once get_stylesheet_directory() . '/inc/org-cpt.php';

/**
 * Format post publish date in Jalali (Persian) calendar matching parent theme widgets.
 *
 * @param int|WP_Post|null $post_id Post ID or object.
 * @return string
 */
function qomaram_format_jalali_date( $post_id = null ) {
	$raw_date = get_the_date( 'Y-m-d', $post_id );
	if ( function_exists( 'convert_date' ) && '' !== $raw_date ) {
		return convert_date( $raw_date, 'j F Y' );
	}
	return (string) get_the_date( '', $post_id );
}

add_action( 'wp_enqueue_scripts', 'mega_mag_child_enqueue_styles', 20 );
/**
 * Enqueue parent-generated user CSS, child theme stylesheet, and custom section assets.
 */
function mega_mag_child_enqueue_styles() {
	$deps = wp_style_is( 'theme-style', 'enqueued' ) ? array( 'theme-style' ) : array();

	$user_style_rel  = '/assets/css/user-style.css';
	$user_style_path = get_stylesheet_directory() . $user_style_rel;
	if ( file_exists( $user_style_path ) ) {
		wp_enqueue_style(
			'mega-mag-child-user-style',
			get_stylesheet_directory_uri() . $user_style_rel,
			$deps,
			(string) filemtime( $user_style_path )
		);
		$deps[] = 'mega-mag-child-user-style';
	}

	$child_style_path = get_stylesheet_directory() . '/style.css';
	wp_enqueue_style(
		'mega-mag-child-style',
		get_stylesheet_uri(),
		$deps,
		file_exists( $child_style_path ) ? (string) filemtime( $child_style_path ) : '1.0.0'
	);

	$sections_css_rel  = '/assets/css/qomaram-sections.css';
	$sections_css_path = get_stylesheet_directory() . $sections_css_rel;
	if ( file_exists( $sections_css_path ) ) {
		wp_enqueue_style(
			'qomaram-sections-style',
			get_stylesheet_directory_uri() . $sections_css_rel,
			array( 'mega-mag-child-style' ),
			QOMARAM_CHILD_ASSETS_VER . '.' . filemtime( $sections_css_path )
		);
	}

	$sections_js_rel  = '/assets/js/qomaram-sections.js';
	$sections_js_path = get_stylesheet_directory() . $sections_js_rel;
	if ( file_exists( $sections_js_path ) ) {
		$js_deps = array();
		if ( wp_script_is( 'swiper', 'registered' ) || wp_script_is( 'swiper', 'enqueued' ) ) {
			$js_deps[] = 'swiper';
		}
		wp_enqueue_script(
			'qomaram-sections-script',
			get_stylesheet_directory_uri() . $sections_js_rel,
			$js_deps,
			QOMARAM_CHILD_ASSETS_VER . '.' . filemtime( $sections_js_path ),
			true
		);
	}
}

/**
 * Render a child-theme template partial and return its buffered HTML.
 *
 * @param string $slug Relative template path inside the child theme.
 * @param array  $args Template arguments passed via get_template_part().
 * @return string
 */
function qomaram_render_section_partial( $slug, $args = array() ) {
	ob_start();
	get_template_part( $slug, null, $args );
	return ob_get_clean();
}

add_shortcode( 'qomaram_org_intro', 'qomaram_org_intro_shortcode' );
/**
 * Shortcode for the Qomaram Cemeteries Organization introduction block.
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function qomaram_org_intro_shortcode( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'title_light' => 'معرفی',
			'title_bold'  => 'آرامستان‌های قم',
			'subtitle'    => 'سازمان آرامستان‌های بهشت معصومه (س) شهرداری قم',
			'text'        => 'سازمان آرامستان‌های بهشت معصومه (س) شهرداری قم با هدف ارائه خدمات شایسته، دقیق و عزتمندانه به شهروندان و زائران گرامی، مدیریت امور تدفین، ساماندهی و نگهداری قطعات، ثبت و جستجوی الکترونیکی متوفیان و پاسداشت یاد و جایگاه والای شهدا و مفاخر این شهر مقدس را بر عهده دارد.',
			'image'       => function_exists( 'qomaram_get_default_org_image_url' ) ? qomaram_get_default_org_image_url() : 'https://qomaram.ir/wp-content/uploads/2024/12/2134968.jpg',
			'logo'        => 'https://qomaram.ir/wp-content/uploads/2024/04/1-1.png',
			'cta_label'   => 'آشنایی بیشتر با سازمان',
			'cta_url'     => function_exists( 'qomaram_get_org_directory_url' ) ? qomaram_get_org_directory_url() : home_url( '/cemeteries/' ),
		),
		$atts,
		'qomaram_org_intro'
	);

	return qomaram_render_section_partial( 'template-parts/sections/org-intro', $atts );
}

add_shortcode( 'qomaram_org_directory', 'qomaram_org_directory_shortcode' );
/**
 * Shortcode for the searchable Qom Cemeteries & Organization directory (/cemeteries/).
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function qomaram_org_directory_shortcode( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'title_light' => 'معرفی',
			'title_bold'  => 'آرامستان‌های قم',
		),
		$atts,
		'qomaram_org_directory'
	);

	return qomaram_render_section_partial( 'template-parts/sections/org-directory', $atts );
}

add_shortcode( 'qomaram_martyrs_section', 'qomaram_martyrs_section_shortcode' );
/**
 * Shortcode for a martyrs showcase section (poster + descriptive text + category posts slider).
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function qomaram_martyrs_section_shortcode( $atts = array() ) {
	static $instance_seq = 0;
	$instance_seq++;

	$atts = shortcode_atts(
		array(
			'instance_id'    => 'martyrs-' . $instance_seq,
			'source'         => 'posts',
			'martyr_group'   => QOMARAM_GROUP_PLOT,
			'title_light'    => 'قطعه',
			'title_bold'     => 'شهدا',
			'category'       => 'ghate-shohada',
			'posts_per_page' => '8',
			'poster'         => '',
			'poster_badge'   => '',
			'text_title'     => '',
			'text'           => '',
			'more_label'     => 'مشاهده همه مطالب',
			'more_url'       => '',
			'fallback_image' => 'https://qomaram.ir/wp-content/uploads/2024/12/2134968.jpg',
		),
		$atts,
		'qomaram_martyrs_section'
	);

	$atts['posts_per_page'] = max( 1, min( 12, absint( $atts['posts_per_page'] ) ) );
	$atts['martyr_group']   = qomaram_normalize_martyr_group( $atts['martyr_group'] );

	if ( '' === trim( $atts['poster'] ) ) {
		$poster_file    = ( QOMARAM_GROUP_UNKNOWN === $atts['martyr_group'] ) ? 'poster-shohada-gomnam.jpg' : 'poster-ghate-shohada.jpg';
		$atts['poster'] = get_stylesheet_directory_uri() . '/assets/images/' . $poster_file;
	}

	if ( '' === trim( $atts['more_url'] ) && 'martyrs' === $atts['source'] ) {
		$atts['more_url'] = qomaram_get_group_directory_url( $atts['martyr_group'] );
	}

	if ( '' === trim( $atts['more_url'] ) && '' !== trim( $atts['category'] ) ) {
		$term = get_category_by_slug( sanitize_title( $atts['category'] ) );
		if ( $term && ! is_wp_error( $term ) ) {
			$term_link = get_category_link( $term->term_id );
			if ( ! is_wp_error( $term_link ) ) {
				$atts['more_url'] = $term_link;
			}
		}
	}

	return qomaram_render_section_partial( 'template-parts/sections/martyrs-showcase', $atts );
}

add_shortcode( 'qomaram_virtual_ziyarat', 'qomaram_virtual_ziyarat_shortcode' );
/**
 * Shortcode for the dedicated Virtual Pilgrimage "Coming Soon" blurred showcase.
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function qomaram_virtual_ziyarat_shortcode( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'badge'      => 'به‌زودی',
			'title'      => 'زیارت مجازی آرامستان بهشت معصومه (س)',
			'text'       => 'سامانهٔ زیارت مجازی مزار مطهر شهدا، علما و درگذشتگان بهشت معصومه (س) با امکان مشاهدهٔ تصویری قطعات در حال آماده‌سازی است و به‌زودی در دسترس زائران گرامی قرار می‌گیرد.',
			'image'      => 'https://qomaram.ir/wp-content/uploads/2024/12/2134968.jpg',
			'cta_label'  => 'جستجوی درگذشتگان در قمیار',
			'cta_url'    => 'https://my.qom.ir/service/dead',
			'home_label' => 'بازگشت به صفحه اصلی',
			'home_url'   => home_url( '/' ),
		),
		$atts,
		'qomaram_virtual_ziyarat'
	);

	return qomaram_render_section_partial( 'template-parts/sections/virtual-ziyarat', $atts );
}

add_shortcode( 'qomaram_plot_types', 'qomaram_plot_types_shortcode' );
/**
 * Shortcode for the Cemetery Plot Types hub (انواع قطعات).
 *
 * @return string
 */
function qomaram_plot_types_shortcode() {
	return qomaram_render_section_partial( 'template-parts/sections/plot-types' );
}

add_shortcode( 'qomaram_martyrs_directory', 'qomaram_martyrs_directory_shortcode' );
/**
 * Shortcode for searchable Martyrs or Unknown Martyrs directory pages.
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function qomaram_martyrs_directory_shortcode( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'group'       => QOMARAM_GROUP_PLOT,
			'title_light' => '',
			'title_bold'  => '',
		),
		$atts,
		'qomaram_martyrs_directory'
	);

	$atts['group'] = qomaram_normalize_martyr_group( $atts['group'] );
	if ( '' === trim( $atts['title_light'] ) && '' === trim( $atts['title_bold'] ) ) {
		if ( QOMARAM_GROUP_UNKNOWN === $atts['group'] ) {
			$atts['title_light'] = 'شهدای';
			$atts['title_bold']  = 'گمنام';
		} else {
			$atts['title_light'] = 'قطعه';
			$atts['title_bold']  = 'شهدا';
		}
	}

	return qomaram_render_section_partial( 'template-parts/sections/martyrs-directory', $atts );
}

add_shortcode( 'qomaram_latest_news_section', 'qomaram_latest_news_section_shortcode' );
/**
 * Shortcode for the custom Homepage Latest News (آخرین مطالب) carousel section.
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function qomaram_latest_news_section_shortcode( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'instance_id'    => 'akharin-mataleb',
			'title_light'    => 'آخرین',
			'title_bold'     => 'مطالب',
			'posts_per_page' => '8',
			'more_label'     => 'ادامه مطالب',
			'more_url'       => '',
		),
		$atts,
		'qomaram_latest_news_section'
	);

	$atts['posts_per_page'] = max( 1, min( 16, absint( $atts['posts_per_page'] ) ) );
	if ( '' === trim( $atts['more_url'] ) && function_exists( 'qomaram_get_news_archive_url' ) ) {
		$atts['more_url'] = qomaram_get_news_archive_url();
	}

	return qomaram_render_section_partial( 'template-parts/sections/latest-news', $atts );
}

add_shortcode( 'qomaram_news_archive', 'qomaram_news_archive_shortcode' );
/**
 * Shortcode for the full Latest News archive & keyword search page (/blog/).
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function qomaram_news_archive_shortcode( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'title_light' => 'آخرین',
			'title_bold'  => 'مطالب',
		),
		$atts,
		'qomaram_news_archive'
	);

	return qomaram_render_section_partial( 'template-parts/sections/news-archive', $atts );
}

add_shortcode( 'qomaram_hero_section', 'qomaram_hero_section_shortcode' );
/**
 * Shortcode for the modern redesigned Homepage Hero (Hadith + Latest News slider).
 *
 * @param array $atts Shortcode attributes.
 * @return string
 */
function qomaram_hero_section_shortcode( $atts = array() ) {
	$atts = shortcode_atts(
		array(
			'instance_id'    => 'qomaram-hero',
			'posts_per_page' => '5',
			'hadith_title'   => 'امام جعفر صادق (علیه‌السلام):',
			'hadith_ar'      => 'اَكثِرِالزّادَ فَإنَّ السَّفَر بَعیدٌ!',
			'hadith_fa'      => 'همراه خود توشه و ساز و برگ را زیاد بردار که سفر، طولانی و دور و دراز است!',
		),
		$atts,
		'qomaram_hero_section'
	);

	return qomaram_render_section_partial( 'template-parts/sections/hero', $atts );
}
