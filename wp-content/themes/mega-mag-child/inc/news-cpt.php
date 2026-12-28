<?php
/**
 * Custom Latest News (آخرین مطالب) CPT, Meta Boxes, Built-in SEO & Scoring, Views,
 * Taxonomies, and Retirement of Core WordPress Posts (`نوشته‌ها`).
 *
 * Replaces core `post` completely across Homepage Hero (`6539`), Homepage Latest News,
 * `/blog/` Archive, Category/Tag/Search/RSS Archives, and WP Admin while preserving
 * SEO capabilities, view tracking (`post_views`), and Mega-Mag layout features.
 *
 * @package mega-mag-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'QOMARAM_NEWS_CPT', 'qomaram_news' );
define( 'QOMARAM_NEWS_REWRITE_VER', '2' );
define( 'QOMARAM_DEFAULT_NEWS_IMAGE', 'https://qomaram.ir/wp-content/uploads/2024/12/2134968.jpg' );

add_filter(
	'qomaram_media_admin_post_types',
	function ( $post_types ) {
		$post_types[] = QOMARAM_NEWS_CPT;
		return $post_types;
	}
);

add_action( 'init', 'qomaram_register_news_post_type' );
/**
 * Register the Latest News (آخرین مطالب) CPT with full core-post SEO & taxonomy parity.
 */
function qomaram_register_news_post_type() {
	$labels = array(
		'name'                  => 'آخرین مطالب',
		'singular_name'         => 'مطلب / خبر',
		'menu_name'             => 'آخرین مطالب',
		'name_admin_bar'        => 'مطلب جدید',
		'add_new'               => 'افزودن مطلب جدید',
		'add_new_item'          => 'افزودن خبر / مطلب جدید',
		'new_item'              => 'مطلب جدید',
		'edit_item'             => 'ویرایش مطلب / خبر',
		'view_item'             => 'مشاهده صفحه مطلب',
		'all_items'             => 'همه مطالب',
		'search_items'          => 'جستجوی مطالب',
		'not_found'             => 'مطلبی یافت نشد.',
		'not_found_in_trash'    => 'موردی در زباله‌دان وجود ندارد.',
		'featured_image'        => 'تصویر شاخص (هماهنگ با تصویر خبر)',
		'set_featured_image'    => 'انتخاب تصویر شاخص',
		'remove_featured_image' => 'حذف تصویر شاخص',
	);

	$args = array(
		'labels'              => $labels,
		'public'              => true,
		'publicly_queryable'  => true,
		'exclude_from_search' => false,
		'show_ui'             => true,
		'show_in_menu'        => true,
		'show_in_nav_menus'   => true,
		'show_in_rest'        => true,
		'query_var'           => true,
		'rewrite'             => array(
			'slug'       => 'news',
			'with_front' => false,
		),
		'capability_type'     => 'post',
		'has_archive'         => false,
		'hierarchical'        => false,
		'menu_position'       => 8,
		'menu_icon'           => 'dashicons-megaphone',
		'taxonomies'          => array( 'category', 'post_tag' ),
		'supports'            => array( 'title', 'editor', 'author', 'thumbnail', 'excerpt', 'comments', 'revisions', 'custom-fields' ),
	);

	register_post_type( QOMARAM_NEWS_CPT, $args );

	if ( QOMARAM_NEWS_REWRITE_VER !== get_option( 'qomaram_news_rewrite_version' ) ) {
		flush_rewrite_rules( false );
		update_option( 'qomaram_news_rewrite_version', QOMARAM_NEWS_REWRITE_VER );
	}
}

add_filter( 'enter_title_here', 'qomaram_news_title_placeholder', 10, 2 );
/**
 * Customize title placeholder for Latest News CPT in WP Admin.
 *
 * @param string  $title Default placeholder.
 * @param WP_Post $post Current post object.
 * @return string
 */
function qomaram_news_title_placeholder( $title, $post ) {
	if ( $post && QOMARAM_NEWS_CPT === $post->post_type ) {
		return 'تیتر خبر / مطلب را اینجا وارد کنید...';
	}
	return $title;
}

add_action( 'admin_menu', 'qomaram_hide_default_wp_posts_menu', 999 );
/**
 * Remove the legacy core Posts (`نوشته‌ها`) top-level menu from WP Admin.
 */
function qomaram_hide_default_wp_posts_menu() {
	remove_menu_page( 'edit.php' );
}

add_action( 'admin_bar_menu', 'qomaram_hide_default_wp_posts_admin_bar', 999 );
/**
 * Remove "+ New -> Post" from the WP Admin Bar.
 *
 * @param WP_Admin_Bar $wp_admin_bar Admin bar instance.
 */
function qomaram_hide_default_wp_posts_admin_bar( $wp_admin_bar ) {
	if ( is_object( $wp_admin_bar ) ) {
		$wp_admin_bar->remove_node( 'new-post' );
	}
}

add_action( 'wp_dashboard_setup', 'qomaram_clean_dashboard_posts_widgets' );
/**
 * Remove Quick Draft widget that creates legacy `post` drafts.
 */
function qomaram_clean_dashboard_posts_widgets() {
	remove_meta_box( 'dashboard_quick_press', 'dashboard', 'side' );
}

add_filter( 'dashboard_glance_items', 'qomaram_add_news_to_dashboard_glance' );
/**
 * Display Latest News (`آخرین مطالب`) count inside WP Dashboard "At a Glance".
 *
 * @param array $items Existing glance items.
 * @return array
 */
function qomaram_add_news_to_dashboard_glance( $items ) {
	if ( post_type_exists( QOMARAM_NEWS_CPT ) ) {
		$counts = wp_count_posts( QOMARAM_NEWS_CPT );
		$num    = isset( $counts->publish ) ? absint( $counts->publish ) : 0;
		$label  = sprintf( '%s مطلب منتشرشده', number_format_i18n( $num ) );
		if ( current_user_can( 'edit_posts' ) ) {
			$items[] = sprintf( '<a class="qomaram-glance-news" href="%s">%s</a>', esc_url( admin_url( 'edit.php?post_type=' . QOMARAM_NEWS_CPT ) ), esc_html( $label ) );
		} else {
			$items[] = esc_html( $label );
		}
	}
	return $items;
}

add_action( 'admin_init', 'qomaram_redirect_legacy_posts_screens' );
/**
 * Redirect direct visits to legacy Posts screens (`edit.php` / `post-new.php`) to Latest News.
 */
function qomaram_redirect_legacy_posts_screens() {
	if ( wp_doing_ajax() || wp_doing_cron() ) {
		return;
	}
	global $pagenow;
	$requested_type = isset( $_GET['post_type'] ) ? sanitize_key( (string) wp_unslash( $_GET['post_type'] ) ) : '';
	if ( 'edit.php' === $pagenow && ( '' === $requested_type || 'post' === $requested_type ) ) {
		wp_safe_redirect( admin_url( 'edit.php?post_type=' . QOMARAM_NEWS_CPT ) );
		exit;
	}
	if ( 'post-new.php' === $pagenow && ( '' === $requested_type || 'post' === $requested_type ) ) {
		wp_safe_redirect( admin_url( 'post-new.php?post_type=' . QOMARAM_NEWS_CPT ) );
		exit;
	}
}

add_action( 'pre_get_posts', 'qomaram_include_news_in_wp_archives', 105 );
/**
 * Include Latest News (`qomaram_news`) in Category, Tag, Search, Date, Author, and RSS feeds.
 *
 * @param WP_Query $query Main WP_Query object.
 */
function qomaram_include_news_in_wp_archives( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	if ( $query->is_category() || $query->is_tag() || $query->is_date() || $query->is_author() || $query->is_feed() ) {
		$current = $query->get( 'post_type' );
		if ( empty( $current ) || 'post' === $current ) {
			$query->set( 'post_type', array( QOMARAM_NEWS_CPT ) );
		} elseif ( is_array( $current ) && ! in_array( QOMARAM_NEWS_CPT, $current, true ) ) {
			$current[] = QOMARAM_NEWS_CPT;
			$query->set( 'post_type', $current );
		}
	} elseif ( $query->is_search() ) {
		$types = $query->get( 'post_type' );
		if ( empty( $types ) || 'any' === $types || 'post' === $types ) {
			$query->set( 'post_type', array( QOMARAM_NEWS_CPT, 'page', 'qomaram_martyr', 'qomaram_unknown' ) );
		} elseif ( is_array( $types ) ) {
			$types = array_diff( $types, array( 'post' ) );
			if ( ! in_array( QOMARAM_NEWS_CPT, $types, true ) ) {
				$types[] = QOMARAM_NEWS_CPT;
			}
			$query->set( 'post_type', array_values( $types ) );
		}
	}
}

add_filter( 'get_the_excerpt', 'qomaram_news_fallback_excerpt', 10, 2 );
/**
 * Ensure Elementor/Hero post excerpt widgets receive clean summary for `qomaram_news`.
 *
 * @param string       $excerpt Existing excerpt.
 * @param WP_Post|null $post Post object.
 * @return string
 */
function qomaram_news_fallback_excerpt( $excerpt, $post = null ) {
	$post = get_post( $post );
	if ( ! $post || QOMARAM_NEWS_CPT !== $post->post_type ) {
		return $excerpt;
	}
	if ( '' !== trim( (string) $excerpt ) ) {
		return $excerpt;
	}
	return qomaram_get_news_short_excerpt( $post->ID, 22 );
}

add_action( 'add_meta_boxes_' . QOMARAM_NEWS_CPT, 'qomaram_register_news_meta_boxes' );
/**
 * Register WP Admin meta boxes for Latest News fields and On-Page SEO + Score.
 */
function qomaram_register_news_meta_boxes() {
	add_meta_box(
		'qomaram_news_details_meta',
		'تنظیمات تصویر، چکیده و لینک منبع خبر (نمایش در بخش آخرین مطالب و هیرو)',
		'qomaram_render_news_meta_box',
		QOMARAM_NEWS_CPT,
		'normal',
		'high'
	);

	add_meta_box(
		'qomaram_news_seo_meta',
		'تنظیمات سئو و امتیاز بهینه‌سازی (SEO)',
		'qomaram_render_news_seo_meta_box',
		QOMARAM_NEWS_CPT,
		'normal',
		'default'
	);
}

/**
 * Render the Latest News WP Admin meta box.
 *
 * @param WP_Post $post Current news post object.
 */
function qomaram_render_news_meta_box( $post ) {
	wp_nonce_field( 'qomaram_save_news_meta', 'qomaram_news_nonce' );

	$image_id    = absint( get_post_meta( $post->ID, '_qomaram_news_image_id', true ) );
	if ( ! $image_id ) {
		$image_id = absint( get_post_thumbnail_id( $post->ID ) );
	}
	$source_url  = get_post_meta( $post->ID, '_qomaram_news_source_url', true );
	$source_name = get_post_meta( $post->ID, '_qomaram_news_source_name', true );
	$click_mode  = get_post_meta( $post->ID, '_qomaram_news_click_mode', true );
	$excerpt     = get_post_meta( $post->ID, '_qomaram_news_excerpt', true );

	if ( ! in_array( $click_mode, array( 'internal', 'external' ), true ) ) {
		$click_mode = 'internal';
	}
	?>
	<div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:10px 14px;margin-bottom:16px;color:#14532d;">
		<strong>راهنمای سریع:</strong> تیتر خبر را در فیلد عنوان بالای صفحه، متن کامل خبر را در ویرایشگر متن اصلی، و تصویر، خلاصه کوتاه کارت و لینک منبع را در فیلدهای زیر ثبت کنید. دسته‌بندی و برچسب‌ها هم در ستون کناری مثل «نوشته‌ها» فعال هستند.
	</div>

	<?php
	if ( function_exists( 'qomaram_render_media_picker_field' ) ) {
		qomaram_render_media_picker_field(
			'_qomaram_news_image_id',
			$image_id,
			'تصویر خبر (هماهنگ با تصویر شاخص در صفحه اصلی، هیرو و سئو)',
			'تصویر انتخاب‌شده به‌صورت خودکار به‌عنوان تصویر شاخص سئو و کارت بنر بالای سایت نیز ثبت می‌شود.'
		);
	}
	?>

	<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:16px;margin-bottom:16px;">
		<div>
			<label for="qomaram_news_source_url" style="display:block;font-weight:700;margin-bottom:6px;">لینک منبع خبر (URL صفحه خبر اصلی)</label>
			<input type="url" id="qomaram_news_source_url" name="_qomaram_news_source_url" value="<?php echo esc_attr( $source_url ); ?>" class="widefat" dir="ltr" placeholder="https://example.com/news/12345" />
			<p class="description">آدرس کامل صفحه خبر در سایت منبع را وارد کنید (در صفحه خبر به‌صورت دکمه نمایش داده می‌شود).</p>
		</div>
		<div>
			<label for="qomaram_news_source_name" style="display:block;font-weight:700;margin-bottom:6px;">نام منبع (اختیاری)</label>
			<input type="text" id="qomaram_news_source_name" name="_qomaram_news_source_name" value="<?php echo esc_attr( $source_name ); ?>" class="widefat" placeholder="مثلاً: خبرگزاری ایمنا / پورتال شهرداری قم" />
			<p class="description">در صورت خالی بودن، از عنوان دامنهٔ لینک یا عبارت «منبع خبر» استفاده می‌شود.</p>
		</div>
	</div>

	<div style="margin-bottom:16px;padding:12px 14px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;">
		<span style="display:block;font-weight:700;margin-bottom:8px;">نحوه باز شدن هنگام کلیک روی کارت در صفحه اصلی:</span>
		<label style="display:inline-flex;align-items:center;gap:6px;margin-left:20px;font-weight:600;">
			<input type="radio" name="_qomaram_news_click_mode" value="internal" <?php checked( $click_mode, 'internal' ); ?> />
			باز شدن صفحه اختصاصی خبر در همین سایت (به‌همراه دکمه لینک منبع)
		</label>
		<label style="display:inline-flex;align-items:center;gap:6px;font-weight:600;">
			<input type="radio" name="_qomaram_news_click_mode" value="external" <?php checked( $click_mode, 'external' ); ?> />
			هدایت مستقیم به آدرس «لینک منبع»
		</label>
	</div>

	<div>
		<label for="qomaram_news_excerpt" style="display:block;font-weight:700;margin-bottom:6px;">متن کوتاه برای نمایش در کارت «آخرین مطالب» و هیرو (اختیاری)</label>
		<textarea id="qomaram_news_excerpt" name="_qomaram_news_excerpt" rows="3" class="widefat" placeholder="خلاصه کوتاه ۱ تا ۲ خطی برای نمایش زیر تیتر در صفحه اصلی..."><?php echo esc_textarea( $excerpt ); ?></textarea>
		<p class="description">اگر این کادر خالی بماند، بخش کوتاهی از ابتدای متن خبر به‌طور خودکار نمایش داده می‌شود.</p>
	</div>
	<?php
}

/**
 * Compute an SEO score (0-100) and checklist for a Latest News post.
 *
 * @param int $post_id News post ID.
 * @return array{score:int,color:string,label:string,checks:array}
 */
function qomaram_calculate_news_seo_score( $post_id ) {
	$post = get_post( $post_id );
	if ( ! $post ) {
		return array(
			'score'  => 0,
			'color'  => '#dc2626',
			'label'  => 'نامشخص',
			'checks' => array(),
		);
	}

	$focus_kw   = trim( (string) get_post_meta( $post_id, '_qomaram_seo_focus_kw', true ) );
	$seo_title  = trim( (string) get_post_meta( $post_id, '_qomaram_seo_title', true ) );
	$seo_desc   = trim( (string) get_post_meta( $post_id, '_qomaram_seo_desc', true ) );
	$post_title = trim( (string) $post->post_title );
	$eff_title  = '' !== $seo_title ? $seo_title : $post_title;
	$eff_desc   = '' !== $seo_desc ? $seo_desc : qomaram_get_news_short_excerpt( $post_id, 26 );

	$content_text = trim( (string) wp_strip_all_tags( strip_shortcodes( (string) $post->post_content ) ) );
	$word_count   = '' !== $content_text ? count( preg_split( '/\s+/u', $content_text ) ) : 0;

	$has_image = ( absint( get_post_meta( $post_id, '_qomaram_news_image_id', true ) ) > 0 || absint( get_post_thumbnail_id( $post_id ) ) > 0 );
	$has_cats  = ! empty( wp_get_post_categories( $post_id ) );
	$has_src   = '' !== trim( (string) get_post_meta( $post_id, '_qomaram_news_source_url', true ) );

	$score  = 0;
	$checks = array();

	// 1. Focus keyword set & present in title/desc.
	$kw_ok = '' !== $focus_kw;
	if ( $kw_ok ) {
		$score += 15;
	}
	$checks[] = array(
		'ok'   => $kw_ok,
		'text' => 'تعیین کلمه کلیدی کانونی (+15)',
	);

	$kw_in_title = $kw_ok && ( false !== mb_stripos( $eff_title, $focus_kw, 0, 'UTF-8' ) );
	if ( $kw_in_title ) {
		$score += 20;
	}
	$checks[] = array(
		'ok'   => $kw_in_title,
		'text' => 'استفاده از کلمه کلیدی در تیتر یا عنوان سئو (+20)',
	);

	$kw_in_desc = $kw_ok && ( false !== mb_stripos( $eff_desc, $focus_kw, 0, 'UTF-8' ) );
	if ( $kw_in_desc ) {
		$score += 10;
	}
	$checks[] = array(
		'ok'   => $kw_in_desc,
		'text' => 'استفاده از کلمه کلیدی در توضیحات متا (+10)',
	);

	// 2. SEO / Post title length.
	$title_len = mb_strlen( $eff_title, 'UTF-8' );
	$title_ok  = ( $title_len >= 15 && $title_len <= 68 );
	if ( $title_ok ) {
		$score += 15;
	} elseif ( $title_len > 0 ) {
		$score += 7;
	}
	$checks[] = array(
		'ok'   => $title_ok,
		'text' => sprintf( 'طول مناسب عنوان سئو: %d کاراکتر (بهترین: ۱۵ تا ۶۸) (+15)', $title_len ),
	);

	// 3. Meta description length.
	$desc_len = mb_strlen( $eff_desc, 'UTF-8' );
	$desc_ok  = ( $desc_len >= 70 && $desc_len <= 170 );
	if ( $desc_ok ) {
		$score += 15;
	} elseif ( $desc_len >= 30 ) {
		$score += 8;
	}
	$checks[] = array(
		'ok'   => $desc_ok,
		'text' => sprintf( 'طول توضیحات متا: %d کاراکتر (بهترین: ۷۰ تا ۱۷۰) (+15)', $desc_len ),
	);

	// 4. Content richness.
	$content_ok = ( $word_count >= 100 );
	if ( $content_ok ) {
		$score += 15;
	} elseif ( $word_count >= 40 ) {
		$score += 8;
	}
	$checks[] = array(
		'ok'   => $content_ok,
		'text' => sprintf( 'غنای متن خبر: %d کلمه (حداقل ۱۰۰ کلمه) (+15)', $word_count ),
	);

	// 5. Image & taxonomy/source signals.
	if ( $has_image ) {
		$score += 5;
	}
	$checks[] = array(
		'ok'   => $has_image,
		'text' => 'انتخاب تصویر شاخص / تصویر خبر (+5)',
	);

	$cat_or_src = ( $has_cats || $has_src );
	if ( $cat_or_src ) {
		$score += 5;
	}
	$checks[] = array(
		'ok'   => $cat_or_src,
		'text' => 'تعیین دسته‌بندی یا لینک منبع (+5)',
	);

	$score = min( 100, max( 0, $score ) );
	if ( $score >= 75 ) {
		$color = '#017a5c';
		$label = 'عالی';
	} elseif ( $score >= 45 ) {
		$color = '#d97706';
		$label = 'متوسط';
	} else {
		$color = '#dc2626';
		$label = 'نیاز به بهبود';
	}

	return array(
		'score'  => $score,
		'color'  => $color,
		'label'  => $label,
		'checks' => $checks,
	);
}

/**
 * Render the On-Page SEO & Live Score meta box on `qomaram_news`.
 *
 * @param WP_Post $post Current news post object.
 */
function qomaram_render_news_seo_meta_box( $post ) {
	$focus_kw  = (string) get_post_meta( $post->ID, '_qomaram_seo_focus_kw', true );
	$seo_title = (string) get_post_meta( $post->ID, '_qomaram_seo_title', true );
	$seo_desc  = (string) get_post_meta( $post->ID, '_qomaram_seo_desc', true );
	$robots    = (string) get_post_meta( $post->ID, '_qomaram_seo_robots', true );
	if ( ! in_array( $robots, array( 'index, follow', 'noindex, follow' ), true ) ) {
		$robots = 'index, follow';
	}

	$seo_report = qomaram_calculate_news_seo_score( $post->ID );
	$views      = function_exists( 'get_post_view' ) ? get_post_view( $post->ID ) : absint( get_post_meta( $post->ID, 'post_views', true ) );
	?>
	<div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;padding:12px 14px;background:#f8fafc;border:1px solid #e2e8f0;border-radius:8px;margin-bottom:16px;">
		<div>
			<strong>امتیاز فعلی سئو:</strong>
			<span style="display:inline-block;padding:3px 10px;border-radius:999px;background:<?php echo esc_attr( $seo_report['color'] ); ?>;color:#fff;font-weight:700;margin-right:6px;">
				<?php echo esc_html( sprintf( '%d / 100 (%s)', $seo_report['score'], $seo_report['label'] ) ); ?>
			</span>
		</div>
		<div>
			<strong>تعداد بازدید ثبت‌شده:</strong>
			<span style="font-weight:700;color:#0f172a;"><?php echo esc_html( $views ); ?></span>
		</div>
	</div>

	<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:16px;margin-bottom:16px;">
		<div>
			<label for="qomaram_seo_focus_kw" style="display:block;font-weight:700;margin-bottom:6px;">کلمه کلیدی کانونی (Focus Keyword)</label>
			<input type="text" id="qomaram_seo_focus_kw" name="_qomaram_seo_focus_kw" value="<?php echo esc_attr( $focus_kw ); ?>" class="widefat" placeholder="مثلاً: مرمت قبور بهشت معصومه" />
		</div>
		<div>
			<label for="qomaram_seo_robots" style="display:block;font-weight:700;margin-bottom:6px;">وضعیت ایندکس در گوگل (Robots)</label>
			<select id="qomaram_seo_robots" name="_qomaram_seo_robots" class="widefat">
				<option value="index, follow" <?php selected( $robots, 'index, follow' ); ?>>نمایه و دنبال‌کردن (index, follow - پیشنهادی)</option>
				<option value="noindex, follow" <?php selected( $robots, 'noindex, follow' ); ?>>عدم نمایه در گوگل (noindex, follow)</option>
			</select>
		</div>
	</div>

	<div style="margin-bottom:14px;">
		<label for="qomaram_seo_title" style="display:block;font-weight:700;margin-bottom:6px;">عنوان سئو (Meta Title - اختیاری)</label>
		<input type="text" id="qomaram_seo_title" name="_qomaram_seo_title" value="<?php echo esc_attr( $seo_title ); ?>" class="widefat" placeholder="اگر خالی بماند، تیتر اصلی خبر به‌عنوان عنوان سئو استفاده می‌شود..." />
	</div>

	<div style="margin-bottom:16px;">
		<label for="qomaram_seo_desc" style="display:block;font-weight:700;margin-bottom:6px;">توضیحات متا (Meta Description - نمایش در نتایج گوگل)</label>
		<textarea id="qomaram_seo_desc" name="_qomaram_seo_desc" rows="2" class="widefat" placeholder="خلاصهٔ سئوشده بین ۷۰ تا ۱۶۰ کاراکتر برای نمایش زیر تیتر در جستجوی گوگل..."><?php echo esc_textarea( $seo_desc ); ?></textarea>
	</div>

	<?php if ( ! empty( $seo_report['checks'] ) ) : ?>
		<ul style="margin:0;padding:12px 16px;background:#ffffff;border:1px solid #e2e8f0;border-radius:8px;list-style:none;display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:8px;">
			<?php foreach ( $seo_report['checks'] as $chk ) : ?>
				<li style="margin:0;color:<?php echo $chk['ok'] ? '#017a5c' : '#64748b'; ?>;font-weight:<?php echo $chk['ok'] ? '600' : '400'; ?>;">
					<?php echo $chk['ok'] ? '✔ ' : '○ '; ?><?php echo esc_html( $chk['text'] ); ?>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
	<?php
}

add_action( 'save_post_' . QOMARAM_NEWS_CPT, 'qomaram_save_news_meta' );
/**
 * Persist Latest News fields, SEO meta, and sync WP featured image + excerpt.
 *
 * @param int $post_id Saved post ID.
 */
function qomaram_save_news_meta( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) ) {
		return;
	}
	if ( ! isset( $_POST['qomaram_news_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['qomaram_news_nonce'] ) ), 'qomaram_save_news_meta' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	// Sync news image with core WordPress Featured Image (_thumbnail_id) for Hero/SEO/OG parity.
	$image_id = isset( $_POST['_qomaram_news_image_id'] ) ? absint( $_POST['_qomaram_news_image_id'] ) : 0;
	$thumb_id = absint( get_post_thumbnail_id( $post_id ) );

	if ( $image_id > 0 ) {
		update_post_meta( $post_id, '_qomaram_news_image_id', $image_id );
		if ( $thumb_id !== $image_id ) {
			set_post_thumbnail( $post_id, $image_id );
		}
	} elseif ( $thumb_id > 0 ) {
		update_post_meta( $post_id, '_qomaram_news_image_id', $thumb_id );
	} else {
		delete_post_meta( $post_id, '_qomaram_news_image_id' );
	}

	$raw_url    = isset( $_POST['_qomaram_news_source_url'] ) ? trim( (string) wp_unslash( $_POST['_qomaram_news_source_url'] ) ) : '';
	$source_url = '' !== $raw_url ? esc_url_raw( $raw_url, array( 'http', 'https' ) ) : '';
	if ( '' !== $source_url ) {
		update_post_meta( $post_id, '_qomaram_news_source_url', $source_url );
	} else {
		delete_post_meta( $post_id, '_qomaram_news_source_url' );
	}

	$source_name = isset( $_POST['_qomaram_news_source_name'] ) ? sanitize_text_field( wp_unslash( $_POST['_qomaram_news_source_name'] ) ) : '';
	update_post_meta( $post_id, '_qomaram_news_source_name', $source_name );

	$click_mode = isset( $_POST['_qomaram_news_click_mode'] ) ? sanitize_key( (string) wp_unslash( $_POST['_qomaram_news_click_mode'] ) ) : 'internal';
	if ( ! in_array( $click_mode, array( 'internal', 'external' ), true ) ) {
		$click_mode = 'internal';
	}
	update_post_meta( $post_id, '_qomaram_news_click_mode', $click_mode );

	$excerpt = isset( $_POST['_qomaram_news_excerpt'] ) ? sanitize_textarea_field( wp_unslash( $_POST['_qomaram_news_excerpt'] ) ) : '';
	update_post_meta( $post_id, '_qomaram_news_excerpt', $excerpt );

	// Persist SEO fields.
	$focus_kw  = isset( $_POST['_qomaram_seo_focus_kw'] ) ? sanitize_text_field( wp_unslash( $_POST['_qomaram_seo_focus_kw'] ) ) : '';
	$seo_title = isset( $_POST['_qomaram_seo_title'] ) ? sanitize_text_field( wp_unslash( $_POST['_qomaram_seo_title'] ) ) : '';
	$seo_desc  = isset( $_POST['_qomaram_seo_desc'] ) ? sanitize_textarea_field( wp_unslash( $_POST['_qomaram_seo_desc'] ) ) : '';
	$robots    = isset( $_POST['_qomaram_seo_robots'] ) ? sanitize_text_field( wp_unslash( $_POST['_qomaram_seo_robots'] ) ) : 'index, follow';
	if ( ! in_array( $robots, array( 'index, follow', 'noindex, follow' ), true ) ) {
		$robots = 'index, follow';
	}
	update_post_meta( $post_id, '_qomaram_seo_focus_kw', $focus_kw );
	update_post_meta( $post_id, '_qomaram_seo_title', $seo_title );
	update_post_meta( $post_id, '_qomaram_seo_desc', $seo_desc );
	update_post_meta( $post_id, '_qomaram_seo_robots', $robots );

	// Initialize `post_views` key if missing so views sorting includes newly published news.
	if ( '' === get_post_meta( $post_id, 'post_views', true ) ) {
		update_post_meta( $post_id, 'post_views', 0 );
	}

	// Sync custom card excerpt into core `post_excerpt` when empty so Elementor Hero/feeds match.
	$post_obj = get_post( $post_id );
	if ( $post_obj && '' !== trim( $excerpt ) && trim( (string) $post_obj->post_excerpt ) !== trim( $excerpt ) ) {
		remove_action( 'save_post_' . QOMARAM_NEWS_CPT, 'qomaram_save_news_meta' );
		wp_update_post(
			array(
				'ID'           => $post_id,
				'post_excerpt' => $excerpt,
			)
		);
		add_action( 'save_post_' . QOMARAM_NEWS_CPT, 'qomaram_save_news_meta' );
	}
}

/**
 * Determine whether an external dedicated SEO plugin (Yoast, RankMath, AIOSEO) is active.
 *
 * @return bool
 */
function qomaram_has_third_party_seo_plugin() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' );
}

add_filter( 'pre_get_document_title', 'qomaram_news_custom_document_title', 20 );
/**
 * Apply custom SEO Meta Title for single `qomaram_news` pages when no external SEO plugin overrides it.
 *
 * @param string $title Default document title.
 * @return string
 */
function qomaram_news_custom_document_title( $title ) {
	if ( ! is_singular( QOMARAM_NEWS_CPT ) || qomaram_has_third_party_seo_plugin() ) {
		return $title;
	}
	$post_id   = get_queried_object_id();
	$seo_title = $post_id ? trim( (string) get_post_meta( $post_id, '_qomaram_seo_title', true ) ) : '';
	if ( '' !== $seo_title ) {
		return $seo_title . ' – ' . get_bloginfo( 'name' );
	}
	return $title;
}

add_action( 'wp_head', 'qomaram_output_news_seo_head', 5 );
/**
 * Output meta description, robots, OpenGraph, Twitter card, and NewsArticle Schema JSON-LD.
 */
function qomaram_output_news_seo_head() {
	if ( ! is_singular( QOMARAM_NEWS_CPT ) || qomaram_has_third_party_seo_plugin() ) {
		return;
	}

	$post_id = get_queried_object_id();
	if ( ! $post_id ) {
		return;
	}

	$item      = qomaram_get_news_item_data( $post_id );
	$seo_title = trim( (string) get_post_meta( $post_id, '_qomaram_seo_title', true ) );
	$seo_desc  = trim( (string) get_post_meta( $post_id, '_qomaram_seo_desc', true ) );
	$robots    = trim( (string) get_post_meta( $post_id, '_qomaram_seo_robots', true ) );

	$eff_title = '' !== $seo_title ? $seo_title : $item['title'];
	$eff_desc  = '' !== $seo_desc ? $seo_desc : qomaram_get_news_short_excerpt( $post_id, 28 );
	if ( ! in_array( $robots, array( 'index, follow', 'noindex, follow' ), true ) ) {
		$robots = 'index, follow';
	}

	echo '<meta name="description" content="' . esc_attr( $eff_desc ) . '" />' . "\n";
	echo '<meta property="og:type" content="article" />' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $eff_title ) . '" />' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $eff_desc ) . '" />' . "\n";
	echo '<meta property="og:url" content="' . esc_url( $item['permalink'] ) . '" />' . "\n";
	echo '<meta property="og:image" content="' . esc_url( $item['image_url'] ) . '" />' . "\n";
	echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
	echo '<meta name="twitter:title" content="' . esc_attr( $eff_title ) . '" />' . "\n";
	echo '<meta name="twitter:description" content="' . esc_attr( $eff_desc ) . '" />' . "\n";
	echo '<meta name="twitter:image" content="' . esc_url( $item['image_url'] ) . '" />' . "\n";

	$schema = array(
		'@context'         => 'https://schema.org',
		'@type'            => 'NewsArticle',
		'headline'         => $eff_title,
		'description'      => $eff_desc,
		'image'            => array( $item['image_url'] ),
		'datePublished'    => get_the_date( DATE_W3C, $post_id ),
		'dateModified'     => get_the_modified_date( DATE_W3C, $post_id ),
		'mainEntityOfPage' => array(
			'@type' => 'WebPage',
			'@id'   => $item['permalink'],
		),
		'publisher'        => array(
			'@type' => 'Organization',
			'name'  => get_bloginfo( 'name' ),
		),
	);
	if ( '' !== $item['source_url'] ) {
		$schema['isBasedOn'] = $item['source_url'];
	}
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
}

add_filter( 'wp_robots', 'qomaram_filter_news_robots' );
/**
 * Apply explicit per-article noindex via WordPress core `wp_robots` filter (avoids duplicate tags).
 *
 * @param array $robots Associative array of robots directives.
 * @return array
 */
function qomaram_filter_news_robots( $robots ) {
	if ( ! is_singular( QOMARAM_NEWS_CPT ) || qomaram_has_third_party_seo_plugin() ) {
		return $robots;
	}
	$post_id = get_queried_object_id();
	$setting = $post_id ? trim( (string) get_post_meta( $post_id, '_qomaram_seo_robots', true ) ) : '';
	if ( 'noindex, follow' === $setting ) {
		unset( $robots['index'] );
		$robots['noindex'] = true;
		$robots['follow']  = true;
	}
	return $robots;
}

add_filter( 'elementor/widget/render_content', 'qomaram_fix_hero_news_publish_date_widget', 10, 2 );
/**
 * Fix parent theme `ar_post_publish_date` hardcoding post_type=`post` so Hero shows Jalali dates for `qomaram_news`.
 *
 * @param string                 $content Rendered widget HTML.
 * @param \Elementor\Widget_Base $widget Elementor widget instance.
 * @return string
 */
function qomaram_fix_hero_news_publish_date_widget( $content, $widget ) {
	if ( is_object( $widget ) && method_exists( $widget, 'get_name' ) && 'ar_post_publish_date' === $widget->get_name() ) {
		if ( '' === trim( (string) $content ) && QOMARAM_NEWS_CPT === get_post_type() ) {
			$date_str = function_exists( 'qomaram_format_jalali_date' ) ? qomaram_format_jalali_date( get_the_ID() ) : get_the_date();
			return '<p class="post-dates">' . esc_html( $date_str ) . '</p>';
		}
	}
	return $content;
}

/**
 * Shared renderer for news cards in /blog/ and category/tag/date archives.
 *
 * @param array $item Structured news data from qomaram_get_news_item_data().
 */
function qomaram_render_news_archive_card( $item ) {
	?>
	<article class="qomaram-post-card qomaram-post-card--color qomaram-news-card">
		<a
			class="qomaram-post-card__thumb qomaram-news-card__thumb"
			href="<?php echo esc_url( $item['card_href'] ); ?>"
			<?php echo $item['card_external'] ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
		>
			<img src="<?php echo esc_url( $item['thumb_url'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" loading="lazy" />
			<?php if ( '' !== $item['source_name'] ) : ?>
				<span class="qomaram-news-card__source-badge"><?php echo esc_html( $item['source_name'] ); ?></span>
			<?php endif; ?>
		</a>

		<div class="qomaram-post-card__body">
			<div class="qomaram-news-card__date-row">
				<span class="qomaram-post-card__date"><?php echo esc_html( $item['date'] ); ?></span>
			</div>

			<h3 class="qomaram-post-card__title">
				<a
					href="<?php echo esc_url( $item['card_href'] ); ?>"
					<?php echo $item['card_external'] ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
				>
					<?php echo esc_html( $item['title'] ); ?>
				</a>
			</h3>

			<?php if ( '' !== $item['excerpt'] ) : ?>
				<p class="qomaram-post-card__excerpt qomaram-news-card__excerpt"><?php echo esc_html( $item['excerpt'] ); ?></p>
			<?php endif; ?>

			<div class="qomaram-news-archive__actions">
				<a class="qomaram-btn qomaram-btn--primary" href="<?php echo esc_url( $item['permalink'] ); ?>">
					مشاهده متن کامل
				</a>
				<?php if ( '' !== $item['source_url'] ) : ?>
					<a class="qomaram-btn qomaram-btn--outline" href="<?php echo esc_url( $item['source_url'] ); ?>" target="_blank" rel="noopener noreferrer">
						لینک منبع ↗
					</a>
				<?php endif; ?>
			</div>
		</div>
	</article>
	<?php
}

add_filter( 'manage_' . QOMARAM_NEWS_CPT . '_posts_columns', 'qomaram_news_admin_columns' );
/**
 * Add image, source, SEO score, view count, and click mode columns to the Admin list table.
 *
 * @param array $columns Default columns.
 * @return array
 */
function qomaram_news_admin_columns( $columns ) {
	$new_columns = array();
	foreach ( $columns as $key => $label ) {
		if ( 'cb' === $key ) {
			$new_columns[ $key ]             = $label;
			$new_columns['qomaram_news_img'] = 'تصویر';
			continue;
		}
		$new_columns[ $key ] = $label;
		if ( 'title' === $key ) {
			$new_columns['qomaram_news_source'] = 'لینک منبع';
			$new_columns['qomaram_news_seo']    = 'امتیاز سئو';
			$new_columns['qomaram_news_views']  = 'بازدید';
			$new_columns['qomaram_news_mode']   = 'رفتار کلیک';
		}
	}
	return $new_columns;
}

add_action( 'manage_' . QOMARAM_NEWS_CPT . '_posts_custom_column', 'qomaram_news_admin_column_values', 10, 2 );
/**
 * Render custom column cells in the Latest News WP Admin list table.
 *
 * @param string $column Column key.
 * @param int    $post_id News post ID.
 */
function qomaram_news_admin_column_values( $column, $post_id ) {
	if ( 'qomaram_news_img' === $column ) {
		$img_id = absint( get_post_meta( $post_id, '_qomaram_news_image_id', true ) );
		$url    = $img_id ? wp_get_attachment_image_url( $img_id, 'thumbnail' ) : get_the_post_thumbnail_url( $post_id, 'thumbnail' );
		if ( $url ) {
			echo '<img src="' . esc_url( $url ) . '" alt="" style="width:48px;height:36px;object-fit:cover;border-radius:6px;display:block;" />';
		} else {
			echo '<span style="color:#94a3b8;">—</span>';
		}
	} elseif ( 'qomaram_news_source' === $column ) {
		$source_url  = (string) get_post_meta( $post_id, '_qomaram_news_source_url', true );
		$source_name = trim( (string) get_post_meta( $post_id, '_qomaram_news_source_name', true ) );
		if ( '' !== $source_url ) {
			$label = '' !== $source_name ? $source_name : wp_parse_url( $source_url, PHP_URL_HOST );
			echo '<a href="' . esc_url( $source_url ) . '" target="_blank" rel="noopener noreferrer">' . esc_html( $label ? $label : $source_url ) . '</a>';
		} else {
			echo esc_html( '' !== $source_name ? $source_name : '—' );
		}
	} elseif ( 'qomaram_news_seo' === $column ) {
		$report = qomaram_calculate_news_seo_score( $post_id );
		echo '<span style="display:inline-block;padding:2px 9px;border-radius:999px;background:' . esc_attr( $report['color'] ) . ';color:#fff;font-size:11px;font-weight:700;">' . esc_html( $report['score'] . '/100' ) . '</span>';
	} elseif ( 'qomaram_news_views' === $column ) {
		$views = function_exists( 'get_post_view' ) ? get_post_view( $post_id ) : absint( get_post_meta( $post_id, 'post_views', true ) );
		echo esc_html( (string) $views );
	} elseif ( 'qomaram_news_mode' === $column ) {
		$mode = (string) get_post_meta( $post_id, '_qomaram_news_click_mode', true );
		if ( 'external' === $mode ) {
			echo '<span style="color:#b45309;font-weight:700;">مستقیم به منبع</span>';
		} else {
			echo '<span style="color:#017a5c;font-weight:700;">صفحه داخلی خبر</span>';
		}
	}
}

/**
 * Resolve the Latest News archive page URL (page ID 204 /blog/).
 *
 * @return string
 */
function qomaram_get_news_archive_url() {
	static $cached = null;
	if ( null !== $cached ) {
		return $cached;
	}

	$url = get_permalink( 204 );
	if ( $url ) {
		$cached = $url;
		return $cached;
	}

	$page = get_page_by_path( 'blog' );
	if ( $page && 'publish' === $page->post_status ) {
		$cached = get_permalink( $page->ID );
		return $cached;
	}

	$cached = home_url( '/blog/' );
	return $cached;
}

/**
 * Build a clean short excerpt from explicit news summary or main content.
 *
 * @param int $post_id News post ID.
 * @param int $word_limit Word count cap.
 * @return string
 */
function qomaram_get_news_short_excerpt( $post_id, $word_limit = 22 ) {
	$custom = trim( (string) get_post_meta( $post_id, '_qomaram_news_excerpt', true ) );
	if ( '' !== $custom ) {
		return wp_trim_words( $custom, $word_limit, '...' );
	}

	$post = get_post( $post_id );
	if ( ! $post ) {
		return '';
	}

	$raw = (string) $post->post_excerpt;
	if ( '' === trim( $raw ) ) {
		$raw = (string) $post->post_content;
	}

	$clean = preg_replace( '/<h1[^>]*>.*?<\/h1>/is', ' ', $raw );
	$plain = wp_strip_all_tags( strip_shortcodes( (string) $clean ), true );
	$plain = str_replace( "\xc2\xa0", ' ', $plain );
	$plain = trim( (string) preg_replace( '/\s+/u', ' ', $plain ) );

	if ( '' === $plain ) {
		return '';
	}

	return wp_trim_words( $plain, $word_limit, '...' );
}

/**
 * Return structured card/single display data for a Latest News item.
 *
 * @param int $post_id News post ID.
 * @return array
 */
function qomaram_get_news_item_data( $post_id ) {
	$image_id  = absint( get_post_meta( $post_id, '_qomaram_news_image_id', true ) );
	$image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'large' ) : '';
	if ( ! $image_url ) {
		$image_url = get_the_post_thumbnail_url( $post_id, 'large' );
	}
	if ( ! $image_url ) {
		$image_url = QOMARAM_DEFAULT_NEWS_IMAGE;
	}

	$thumb_url = $image_id ? wp_get_attachment_image_url( $image_id, 'medium_large' ) : '';
	if ( ! $thumb_url ) {
		$thumb_url = get_the_post_thumbnail_url( $post_id, 'medium_large' );
	}
	if ( ! $thumb_url ) {
		$thumb_url = $image_url;
	}

	$source_url  = trim( (string) get_post_meta( $post_id, '_qomaram_news_source_url', true ) );
	$source_name = trim( (string) get_post_meta( $post_id, '_qomaram_news_source_name', true ) );
	if ( '' === $source_name && '' !== $source_url ) {
		$host        = wp_parse_url( $source_url, PHP_URL_HOST );
		$source_name = $host ? preg_replace( '/^www\./i', '', (string) $host ) : 'منبع خبر';
	}

	$click_mode    = (string) get_post_meta( $post_id, '_qomaram_news_click_mode', true );
	$card_external = ( 'external' === $click_mode && '' !== $source_url );
	$permalink     = get_permalink( $post_id );
	$views         = function_exists( 'get_post_view' ) ? get_post_view( $post_id ) : absint( get_post_meta( $post_id, 'post_views', true ) );

	return array(
		'id'            => $post_id,
		'title'         => get_the_title( $post_id ),
		'permalink'     => $permalink,
		'image_url'     => $image_url,
		'thumb_url'     => $thumb_url,
		'excerpt'       => qomaram_get_news_short_excerpt( $post_id, 22 ),
		'source_url'    => $source_url,
		'source_name'   => $source_name,
		'click_mode'    => $card_external ? 'external' : 'internal',
		'card_href'     => $card_external ? $source_url : $permalink,
		'card_external' => $card_external,
		'views'         => $views,
		'date'          => function_exists( 'qomaram_format_jalali_date' ) ? qomaram_format_jalali_date( $post_id ) : get_the_date( '', $post_id ),
	);
}

/**
 * Query Latest News items for the /blog/ archive with optional keyword search.
 *
 * @param string $search Optional search term.
 * @param int    $paged Current page number.
 * @param int    $per_page Items per page.
 * @return WP_Query
 */
function qomaram_query_news_archive( $search = '', $paged = 1, $per_page = 9 ) {
	$args = array(
		'post_type'      => QOMARAM_NEWS_CPT,
		'post_status'    => 'publish',
		'posts_per_page' => max( 1, absint( $per_page ) ),
		'paged'          => max( 1, absint( $paged ) ),
		'orderby'        => 'date',
		'order'          => 'DESC',
	);

	$tokens = array();
	$search = trim( (string) $search );
	if ( '' !== $search && function_exists( 'qomaram_build_search_variants' ) ) {
		$parts = preg_split( '/\s+/u', $search );
		if ( is_array( $parts ) ) {
			foreach ( $parts as $tok ) {
				$variants = qomaram_build_search_variants( $tok );
				if ( ! empty( $variants ) ) {
					$tokens[] = $variants;
				}
			}
		}
	}

	$where_filter = null;
	if ( ! empty( $tokens ) ) {
		$where_filter = function ( $where ) use ( $tokens ) {
			global $wpdb;
			foreach ( $tokens as $variants ) {
				$clauses = array();
				foreach ( $variants as $variant ) {
					$like      = '%' . $wpdb->esc_like( $variant ) . '%';
					$clauses[] = $wpdb->prepare(
						"({$wpdb->posts}.post_title LIKE %s OR {$wpdb->posts}.post_content LIKE %s)",
						$like,
						$like
					);
				}
				if ( ! empty( $clauses ) ) {
					$where .= ' AND (' . implode( ' OR ', $clauses ) . ')';
				}
			}
			return $where;
		};
		add_filter( 'posts_where', $where_filter );
	}

	$query = new WP_Query( $args );

	if ( $where_filter ) {
		remove_filter( 'posts_where', $where_filter );
	}

	return $query;
}
