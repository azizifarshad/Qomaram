<?php
/**
 * Custom Latest News (آخرین مطالب) CPT, Meta Box, and Query Helpers.
 *
 * Mirrors the WP Admin workflow of قطعه شهدا and شهدای گمنام, providing dedicated
 * controls for news photo, title, short card excerpt, full news text, source URL,
 * source name, and click behavior (internal single news page + source button vs
 * direct source redirect).
 *
 * @package mega-mag-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'QOMARAM_NEWS_CPT', 'qomaram_news' );
define( 'QOMARAM_NEWS_REWRITE_VER', '1' );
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
 * Register the Latest News (آخرین مطالب) custom post type.
 */
function qomaram_register_news_post_type() {
	$labels = array(
		'name'                  => 'آخرین مطالب',
		'singular_name'         => 'خبر / مطلب',
		'menu_name'             => 'آخرین مطالب',
		'name_admin_bar'        => 'مطلب جدید',
		'add_new'               => 'افزودن خبر جدید',
		'add_new_item'          => 'افزودن خبر / مطلب جدید',
		'new_item'              => 'خبر جدید',
		'edit_item'             => 'ویرایش خبر / مطلب',
		'view_item'             => 'مشاهده صفحه خبر',
		'all_items'             => 'همه مطالب و اخبار',
		'search_items'          => 'جستجوی مطالب',
		'not_found'             => 'مطلبی یافت نشد.',
		'not_found_in_trash'    => 'موردی در زباله‌دان وجود ندارد.',
		'featured_image'        => 'تصویر شاخص (اختیاری)',
		'set_featured_image'    => 'انتخاب تصویر شاخص',
		'remove_featured_image' => 'حذف تصویر شاخص',
	);

	$args = array(
		'labels'             => $labels,
		'public'             => true,
		'publicly_queryable' => true,
		'show_ui'            => true,
		'show_in_menu'       => true,
		'show_in_rest'       => true,
		'query_var'          => true,
		'rewrite'            => array(
			'slug'       => 'news',
			'with_front' => false,
		),
		'capability_type'    => 'post',
		'has_archive'        => false,
		'hierarchical'       => false,
		'menu_position'      => 8,
		'menu_icon'          => 'dashicons-megaphone',
		'supports'           => array( 'title', 'editor', 'thumbnail', 'revisions' ),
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

add_action( 'add_meta_boxes_' . QOMARAM_NEWS_CPT, 'qomaram_register_news_meta_boxes' );
/**
 * Register WP Admin meta box for Latest News fields.
 */
function qomaram_register_news_meta_boxes() {
	add_meta_box(
		'qomaram_news_details_meta',
		'تنظیمات تصویر، چکیده و لینک منبع خبر (نمایش در بخش آخرین مطالب)',
		'qomaram_render_news_meta_box',
		QOMARAM_NEWS_CPT,
		'normal',
		'high'
	);
}

/**
 * Render the Latest News WP Admin meta box.
 *
 * @param WP_Post $post Current news post object.
 */
function qomaram_render_news_meta_box( $post ) {
	wp_nonce_field( 'qomaram_save_news_meta', 'qomaram_news_nonce' );

	$image_id    = get_post_meta( $post->ID, '_qomaram_news_image_id', true );
	$source_url  = get_post_meta( $post->ID, '_qomaram_news_source_url', true );
	$source_name = get_post_meta( $post->ID, '_qomaram_news_source_name', true );
	$click_mode  = get_post_meta( $post->ID, '_qomaram_news_click_mode', true );
	$excerpt     = get_post_meta( $post->ID, '_qomaram_news_excerpt', true );

	if ( ! in_array( $click_mode, array( 'internal', 'external' ), true ) ) {
		$click_mode = 'internal';
	}
	?>
	<div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:10px 14px;margin-bottom:16px;color:#14532d;">
		<strong>راهنمای سریع:</strong> تیتر خبر را در فیلد عنوان بالای صفحه، متن کامل خبر را در ویرایشگر متن اصلی، و تصویر، خلاصه کوتاه کارت و لینک منبع را در فیلدهای زیر ثبت کنید.
	</div>

	<?php
	if ( function_exists( 'qomaram_render_media_picker_field' ) ) {
		qomaram_render_media_picker_field(
			'_qomaram_news_image_id',
			$image_id,
			'تصویر خبر (نمایش در کارت صفحه اصلی و صفحه خبر)',
			'اگر خالی بماند و تصویر شاخص انتخاب شده باشد، از تصویر شاخص استفاده می‌شود.'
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
		<label for="qomaram_news_excerpt" style="display:block;font-weight:700;margin-bottom:6px;">متن کوتاه برای نمایش در کارت «آخرین مطالب» (اختیاری)</label>
		<textarea id="qomaram_news_excerpt" name="_qomaram_news_excerpt" rows="3" class="widefat" placeholder="خلاصه کوتاه ۱ تا ۲ خطی برای نمایش زیر تیتر در صفحه اصلی..."><?php echo esc_textarea( $excerpt ); ?></textarea>
		<p class="description">اگر این کادر خالی بماند، بخش کوتاهی از ابتدای متن خبر به‌طور خودکار در کارت نمایش داده می‌شود.</p>
	</div>
	<?php
}

add_action( 'save_post_' . QOMARAM_NEWS_CPT, 'qomaram_save_news_meta' );
/**
 * Persist sanitized Latest News meta fields on post save.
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

	$image_id = isset( $_POST['_qomaram_news_image_id'] ) ? absint( $_POST['_qomaram_news_image_id'] ) : 0;
	if ( $image_id > 0 ) {
		update_post_meta( $post_id, '_qomaram_news_image_id', $image_id );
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
}

add_filter( 'manage_' . QOMARAM_NEWS_CPT . '_posts_columns', 'qomaram_news_admin_columns' );
/**
 * Add informative columns to the Latest News WP Admin table.
 *
 * @param array $columns Default columns.
 * @return array
 */
function qomaram_news_admin_columns( $columns ) {
	$new_columns = array();
	foreach ( $columns as $key => $label ) {
		if ( 'cb' === $key ) {
			$new_columns[ $key ]              = $label;
			$new_columns['qomaram_news_img']  = 'تصویر';
			continue;
		}
		$new_columns[ $key ] = $label;
		if ( 'title' === $key ) {
			$new_columns['qomaram_news_source'] = 'لینک منبع';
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

	// Remove optional lead heading block when content is migrated from news portals.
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
