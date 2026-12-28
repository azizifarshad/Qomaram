<?php
/**
 * Organization & Qom Cemeteries Introduction (معرفی سازمان / معرفی آرامستان‌های قم)
 * Custom Post Type, Admin Meta Boxes, Directory Search Helper, and Homepage Integration.
 *
 * Mirrors the WP Admin experience of قطعه شهدا while tailoring fields specifically for
 * cemeteries and organizational units (address, phone, visiting hours, highlights, map,
 * and homepage card controls).
 *
 * @package mega-mag-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'QOMARAM_ORG_CPT', 'qomaram_org' );
define( 'QOMARAM_ORG_REWRITE_VER', '1' );
define( 'QOMARAM_DEFAULT_ORG_LOGO', 'https://qomaram.ir/wp-content/uploads/2024/04/1-1.png' );

/**
 * Default fallback photo URL for Qom cemeteries introduction items.
 *
 * @return string
 */
function qomaram_get_default_org_image_url() {
	$local_path = get_stylesheet_directory() . '/assets/images/org-behesht-masoumeh.jpg';
	if ( file_exists( $local_path ) ) {
		return get_stylesheet_directory_uri() . '/assets/images/org-behesht-masoumeh.jpg';
	}
	return 'https://qomaram.ir/wp-content/uploads/2024/12/2134968.jpg';
}

/**
 * Resolve the map fallback URL cleanly without duplicating hardcoded strings.
 *
 * @return string
 */
function qomaram_get_default_org_map_url() {
	if ( defined( 'QOMARAM_DEFAULT_MAP_IMAGE' ) ) {
		return QOMARAM_DEFAULT_MAP_IMAGE;
	}
	return 'https://qomaram.ir/wp-content/uploads/2024/12/%D9%86%D9%82%D8%B4%D9%87-%D8%A2%D8%B1%D8%A7%D9%85%D8%B3%D8%AA%D8%A7%D9%86.jpg';
}

add_filter(
	'qomaram_media_admin_post_types',
	function ( $post_types ) {
		$post_types[] = QOMARAM_ORG_CPT;
		return $post_types;
	}
);

add_action( 'init', 'qomaram_register_org_post_type' );
/**
 * Register the Organization / Qom Cemeteries Introduction (معرفی سازمان) CPT.
 */
function qomaram_register_org_post_type() {
	$labels = array(
		'name'                  => 'معرفی سازمان و آرامستان‌ها',
		'singular_name'         => 'مورد معرفی',
		'menu_name'             => 'معرفی سازمان',
		'name_admin_bar'        => 'معرفی سازمان',
		'add_new'               => 'افزودن مورد جدید',
		'add_new_item'          => 'افزودن آرامستان یا بخش معرفی جدید',
		'new_item'              => 'مورد جدید',
		'edit_item'             => 'ویرایش اطلاعات معرفی',
		'view_item'             => 'مشاهده صفحه معرفی',
		'all_items'             => 'همه موارد معرفی',
		'search_items'          => 'جستجوی آرامستان‌ها و معرفی‌ها',
		'not_found'             => 'موردی یافت نشد.',
		'not_found_in_trash'    => 'موردی در زباله‌دان وجود ندارد.',
		'featured_image'        => 'تصویر شاخص (اختیاری)',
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
			'slug'       => 'organization',
			'with_front' => false,
		),
		'capability_type'     => 'post',
		'has_archive'         => false,
		'hierarchical'        => false,
		'menu_position'       => 5,
		'menu_icon'           => 'dashicons-building',
		'supports'            => array( 'title', 'editor', 'thumbnail', 'page-attributes', 'revisions' ),
	);

	register_post_type( QOMARAM_ORG_CPT, $args );

	if ( QOMARAM_ORG_REWRITE_VER !== get_option( 'qomaram_org_rewrite_version' ) ) {
		flush_rewrite_rules( false );
		update_option( 'qomaram_org_rewrite_version', QOMARAM_ORG_REWRITE_VER );
	}
}

add_filter( 'enter_title_here', 'qomaram_org_title_placeholder', 10, 2 );
/**
 * Customize title placeholder for the Organization CPT in WP Admin.
 *
 * @param string  $title Default title placeholder.
 * @param WP_Post $post Current post object.
 * @return string
 */
function qomaram_org_title_placeholder( $title, $post ) {
	if ( $post && QOMARAM_ORG_CPT === $post->post_type ) {
		return 'نام آرامستان یا عنوان معرفی (مثلاً: آرامستان بهشت معصومه (س)) را وارد کنید...';
	}
	return $title;
}

add_action( 'add_meta_boxes', 'qomaram_register_org_meta_boxes' );
/**
 * Register WP Admin meta boxes matching the structure of قطعه شهدا.
 */
function qomaram_register_org_meta_boxes() {
	add_meta_box(
		'qomaram_org_profile_meta',
		'مشخصات آرامستان و اطلاعات صفحه معرفی (نمایش در فهرست و صفحه کامل)',
		'qomaram_render_org_profile_meta_box',
		QOMARAM_ORG_CPT,
		'normal',
		'high'
	);

	add_meta_box(
		'qomaram_org_home_meta',
		'تصویر و متن اختصاصی کارت «معرفی آرامستان‌های قم» در صفحه اصلی',
		'qomaram_render_org_home_meta_box',
		QOMARAM_ORG_CPT,
		'normal',
		'default'
	);
}

/**
 * Resolve best image URL for an Organization item across attachment ID, fallback asset, or default URL.
 *
 * @param int    $post_id Post ID.
 * @param string $preferred_meta Primary attachment meta key to inspect first.
 * @param string $size WordPress image size slug.
 * @return string
 */
function qomaram_resolve_org_image_url( $post_id, $preferred_meta = '_qomaram_org_main_image_id', $size = 'large' ) {
	$attachment_id = absint( get_post_meta( $post_id, $preferred_meta, true ) );
	if ( ! $attachment_id && '_qomaram_org_main_image_id' !== $preferred_meta ) {
		$attachment_id = absint( get_post_meta( $post_id, '_qomaram_org_main_image_id', true ) );
	}
	if ( $attachment_id ) {
		$url = wp_get_attachment_image_url( $attachment_id, $size );
		if ( $url ) {
			return $url;
		}
	}

	$thumb_url = get_the_post_thumbnail_url( $post_id, $size );
	if ( $thumb_url ) {
		return $thumb_url;
	}

	$asset_file = sanitize_file_name( (string) get_post_meta( $post_id, '_qomaram_org_default_asset', true ) );
	if ( '' !== $asset_file ) {
		$asset_path = get_stylesheet_directory() . '/assets/images/' . $asset_file;
		if ( file_exists( $asset_path ) ) {
			return get_stylesheet_directory_uri() . '/assets/images/' . $asset_file;
		}
	}

	return qomaram_get_default_org_image_url();
}

/**
 * Render Meta Box 1: Cemetery/Organization specifications, images, map, and highlight chips.
 *
 * @param WP_Post $post Current post object.
 */
function qomaram_render_org_profile_meta_box( $post ) {
	wp_nonce_field( 'qomaram_save_org_meta', 'qomaram_org_nonce' );

	$org_type       = get_post_meta( $post->ID, '_qomaram_org_type', true );
	$address        = get_post_meta( $post->ID, '_qomaram_org_address', true );
	$visiting_hours = get_post_meta( $post->ID, '_qomaram_org_visiting_hours', true );
	$phone          = get_post_meta( $post->ID, '_qomaram_org_phone', true );
	$highlights     = get_post_meta( $post->ID, '_qomaram_org_highlights', true );
	$map_url        = get_post_meta( $post->ID, '_qomaram_org_map_url', true );
	$main_image_id  = get_post_meta( $post->ID, '_qomaram_org_main_image_id', true );
	$map_image_id   = get_post_meta( $post->ID, '_qomaram_org_map_image_id', true );
	?>
	<p class="description" style="margin-bottom:14px;">
		نام آرامستان یا بخش سازمانی را در فیلد عنوان بالای صفحه و متن معرفی، تاریخچه و توضیحات کامل را در ویرایشگر متن اصلی وارد کنید.
	</p>
	<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px;margin-bottom:16px;">
		<div>
			<label for="qomaram_org_type" style="display:block;font-weight:700;margin-bottom:4px;">نوع / جایگاه</label>
			<input type="text" id="qomaram_org_type" name="_qomaram_org_type" value="<?php echo esc_attr( $org_type ); ?>" class="widefat" placeholder="مثلاً: آرامستان اصلی و ستاد سازمان" />
		</div>
		<div>
			<label for="qomaram_org_phone" style="display:block;font-weight:700;margin-bottom:4px;">تلفن تماس / پاسخگویی</label>
			<input type="text" id="qomaram_org_phone" name="_qomaram_org_phone" value="<?php echo esc_attr( $phone ); ?>" class="widefat" placeholder="مثلاً: ۰۲۵-۳۶۶۲۰۰۰۰" />
		</div>
		<div>
			<label for="qomaram_org_visiting_hours" style="display:block;font-weight:700;margin-bottom:4px;">ساعات بازدید و پذیرش</label>
			<input type="text" id="qomaram_org_visiting_hours" name="_qomaram_org_visiting_hours" value="<?php echo esc_attr( $visiting_hours ); ?>" class="widefat" placeholder="مثلاً: همه‌روزه از ساعت ۷ تا ۱۹" />
		</div>
		<div>
			<label for="qomaram_org_address" style="display:block;font-weight:700;margin-bottom:4px;">نشانی / موقعیت مکانی</label>
			<input type="text" id="qomaram_org_address" name="_qomaram_org_address" value="<?php echo esc_attr( $address ); ?>" class="widefat" placeholder="مثلاً: قم، کیلومتر ۶ جاده قدیم قم - تهران..." />
		</div>
	</div>

	<div style="margin-bottom:16px;">
		<label for="qomaram_org_highlights" style="display:block;font-weight:700;margin-bottom:4px;">خدمات و ویژگی‌های شاخص (هر مورد در یک خط)</label>
		<textarea id="qomaram_org_highlights" name="_qomaram_org_highlights" rows="3" class="widefat" placeholder="جستجو و راهنمایی الکترونیکی قبور&#10;تکریم خانواده شهدا و مفاخر&#10;خدمات تدفین و ساماندهی قطعات"><?php echo esc_textarea( $highlights ); ?></textarea>
		<p class="description">این موارد به‌صورت برچسب‌های معرفی در صفحه اختصاصی آرامستان نمایش داده می‌شوند.</p>
	</div>

	<div style="margin-bottom:16px;">
		<label for="qomaram_org_map_url" style="display:block;font-weight:700;margin-bottom:4px;">لینک مسیریابی روی نقشه (اختیاری)</label>
		<input type="url" id="qomaram_org_map_url" name="_qomaram_org_map_url" value="<?php echo esc_attr( $map_url ); ?>" class="widefat" dir="ltr" placeholder="https://maps.google.com/?q=..." />
		<p class="description">در صورت خالی بودن، نقشه در صفحه معرفی با حالت «به‌زودی» نمایش داده می‌شود.</p>
	</div>
	<?php
	if ( function_exists( 'qomaram_render_media_picker_field' ) ) {
		$default_asset = sanitize_file_name( (string) get_post_meta( $post->ID, '_qomaram_org_default_asset', true ) );
		$main_help     = 'این تصویر در فهرست «معرفی آرامستان‌های قم» و صفحه جزئیات نمایش داده می‌شود. اگر خالی بماند از تصویر شاخص یا تصویر پیش‌فرض استفاده می‌شود.';
		if ( ! absint( $main_image_id ) && '' !== $default_asset ) {
			$main_help = 'تصویر پیش‌فرض باکیفیت قالب هم‌اکنون فعال است؛ با دکمه «انتخاب / تغییر تصویر» می‌توانید هر زمان تصویر دلخواه خود را جایگزین کنید.';
		}
		qomaram_render_media_picker_field(
			'_qomaram_org_main_image_id',
			$main_image_id,
			'تصویر اصلی آرامستان / بخش',
			$main_help
		);
		qomaram_render_media_picker_field(
			'_qomaram_org_map_image_id',
			$map_image_id,
			'تصویر نقشه موقعیت (اختیاری)',
			'تصویر پس‌زمینه بخش موقعیت روی نقشه در صفحه معرفی. اگر خالی بماند تصویر پیش‌فرض نقشه آرامستان نمایش داده می‌شود.'
		);
	}
}

/**
 * Render Meta Box 2: Homepage card overrides & visibility toggle.
 *
 * @param WP_Post $post Current post object.
 */
function qomaram_render_org_home_meta_box( $post ) {
	$show_on_home  = get_post_meta( $post->ID, '_qomaram_org_show_on_home', true );
	$home_eyebrow  = get_post_meta( $post->ID, '_qomaram_org_home_eyebrow', true );
	$home_image_id = get_post_meta( $post->ID, '_qomaram_org_home_image_id', true );
	$home_text     = get_post_meta( $post->ID, '_qomaram_org_home_text', true );
	$cta_label     = get_post_meta( $post->ID, '_qomaram_org_cta_label', true );
	$cta_url       = get_post_meta( $post->ID, '_qomaram_org_cta_url', true );
	?>
	<div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:10px 14px;margin-bottom:14px;color:#14532d;">
		<strong>نکته مهم:</strong> تصویر، متن و دکمه این بخش مستقیماً کارت <strong>«معرفی آرامستان‌های قم»</strong> را در صفحه اصلی کنترل می‌کنند. در صورت فعال بودن چند مورد، اولین مورد بر اساس «ترتیب» (و سپس جدیدترین تاریخ) نمایش داده می‌شود.
	</div>
	<p style="margin-bottom:14px;">
		<label style="font-weight:700;">
			<input type="checkbox" name="_qomaram_org_show_on_home" value="1" <?php checked( $show_on_home, '1' ); ?> />
			نمایش این مورد در کارت «معرفی آرامستان‌های قم» در صفحهٔ اصلی
		</label>
	</p>
	<div style="margin-bottom:16px;">
		<label for="qomaram_org_home_eyebrow" style="display:block;font-weight:700;margin-bottom:4px;">تیتر بالای کارت در صفحه اصلی (اختیاری)</label>
		<input type="text" id="qomaram_org_home_eyebrow" name="_qomaram_org_home_eyebrow" value="<?php echo esc_attr( $home_eyebrow ); ?>" class="widefat" placeholder="مثلاً: سازمان آرامستان‌های بهشت معصومه (س) شهرداری قم" />
	</div>
	<?php
	if ( function_exists( 'qomaram_render_media_picker_field' ) ) {
		qomaram_render_media_picker_field(
			'_qomaram_org_home_image_id',
			$home_image_id,
			'تصویر اختصاصی کارت صفحه اصلی (اختیاری)',
			'در صورت انتخاب نشدن، از تصویر اصلی یا تصویر شاخص همین مورد استفاده می‌شود.'
		);
	}
	?>
	<div style="margin-bottom:16px;">
		<label for="qomaram_org_home_text" style="display:block;font-weight:700;margin-bottom:6px;">متن خلاصه برای نمایش در کارت صفحه اصلی</label>
		<textarea id="qomaram_org_home_text" name="_qomaram_org_home_text" rows="4" class="widefat" placeholder="متن کوتاه یا معرفی رسمی برای نمایش در صفحه اصلی..."><?php echo esc_textarea( $home_text ); ?></textarea>
	</div>
	<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:14px;">
		<div>
			<label for="qomaram_org_cta_label" style="display:block;font-weight:700;margin-bottom:4px;">متن دکمه کارت (اختیاری)</label>
			<input type="text" id="qomaram_org_cta_label" name="_qomaram_org_cta_label" value="<?php echo esc_attr( $cta_label ); ?>" class="widefat" placeholder="پیش‌فرض: آشنایی بیشتر و جزئیات کامل" />
		</div>
		<div>
			<label for="qomaram_org_cta_url" style="display:block;font-weight:700;margin-bottom:4px;">لینک دلخواه دکمه (اختیاری)</label>
			<input type="url" id="qomaram_org_cta_url" name="_qomaram_org_cta_url" value="<?php echo esc_attr( $cta_url ); ?>" class="widefat" dir="ltr" placeholder="در صورت خالی بودن به صفحه اختصاصی همین مورد لینک می‌شود" />
		</div>
	</div>
	<?php
}

add_action( 'save_post_' . QOMARAM_ORG_CPT, 'qomaram_save_org_meta' );
/**
 * Persist sanitized Organization CPT meta fields.
 *
 * @param int $post_id Saved post ID.
 */
function qomaram_save_org_meta( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) ) {
		return;
	}
	if ( ! isset( $_POST['qomaram_org_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['qomaram_org_nonce'] ) ), 'qomaram_save_org_meta' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$text_fields = array(
		'_qomaram_org_type',
		'_qomaram_org_address',
		'_qomaram_org_visiting_hours',
		'_qomaram_org_phone',
		'_qomaram_org_home_eyebrow',
		'_qomaram_org_cta_label',
	);
	foreach ( $text_fields as $key ) {
		$value = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
		update_post_meta( $post_id, $key, $value );
	}

	$textarea_fields = array(
		'_qomaram_org_highlights',
		'_qomaram_org_home_text',
	);
	foreach ( $textarea_fields as $key ) {
		$value = isset( $_POST[ $key ] ) ? sanitize_textarea_field( wp_unslash( $_POST[ $key ] ) ) : '';
		update_post_meta( $post_id, $key, $value );
	}

	$url_fields = array(
		'_qomaram_org_map_url',
		'_qomaram_org_cta_url',
	);
	foreach ( $url_fields as $key ) {
		$url = isset( $_POST[ $key ] ) ? esc_url_raw( trim( wp_unslash( $_POST[ $key ] ) ) ) : '';
		if ( '' !== $url ) {
			update_post_meta( $post_id, $key, $url );
		} else {
			delete_post_meta( $post_id, $key );
		}
	}

	$media_fields = array(
		'_qomaram_org_main_image_id',
		'_qomaram_org_map_image_id',
		'_qomaram_org_home_image_id',
	);
	foreach ( $media_fields as $key ) {
		$id = isset( $_POST[ $key ] ) ? absint( $_POST[ $key ] ) : 0;
		if ( $id > 0 ) {
			update_post_meta( $post_id, $key, $id );
		} else {
			delete_post_meta( $post_id, $key );
		}
	}

	if ( isset( $_POST['_qomaram_org_show_on_home'] ) ) {
		update_post_meta( $post_id, '_qomaram_org_show_on_home', '1' );
	} else {
		delete_post_meta( $post_id, '_qomaram_org_show_on_home' );
	}
}

add_filter( 'manage_' . QOMARAM_ORG_CPT . '_posts_columns', 'qomaram_org_admin_columns' );
/**
 * Add informative columns to the معرفی سازمان WP Admin table.
 *
 * @param array $columns Default columns.
 * @return array
 */
function qomaram_org_admin_columns( $columns ) {
	$new_columns = array();
	foreach ( $columns as $key => $label ) {
		$new_columns[ $key ] = $label;
		if ( 'title' === $key ) {
			$new_columns['qomaram_org_type']    = 'نوع / جایگاه';
			$new_columns['qomaram_org_contact'] = 'نشانی و ساعات بازدید';
			$new_columns['qomaram_org_home']    = 'صفحه اصلی';
		}
	}
	return $new_columns;
}

add_action( 'manage_' . QOMARAM_ORG_CPT . '_posts_custom_column', 'qomaram_org_admin_column_values', 10, 2 );
/**
 * Render custom admin column values for معرفی سازمان items.
 *
 * @param string $column Column key.
 * @param int    $post_id Post ID.
 */
function qomaram_org_admin_column_values( $column, $post_id ) {
	if ( 'qomaram_org_type' === $column ) {
		$val = get_post_meta( $post_id, '_qomaram_org_type', true );
		echo esc_html( '' !== $val ? $val : '—' );
	} elseif ( 'qomaram_org_contact' === $column ) {
		$address = (string) get_post_meta( $post_id, '_qomaram_org_address', true );
		$hours   = (string) get_post_meta( $post_id, '_qomaram_org_visiting_hours', true );
		$parts   = array_filter( array( $address, $hours ) );
		echo esc_html( ! empty( $parts ) ? wp_trim_words( implode( ' | ', $parts ), 14, '...' ) : '—' );
	} elseif ( 'qomaram_org_home' === $column ) {
		$on_home = '1' === get_post_meta( $post_id, '_qomaram_org_show_on_home', true );
		echo $on_home ? '<span style="color:#017a5c;font-weight:700;">فعال</span>' : '<span style="color:#646970;">خیر</span>';
	}
}

/**
 * Parse newline-delimited highlight lines into clean chips.
 *
 * @param string $raw Raw meta value.
 * @return array
 */
function qomaram_parse_org_highlights( $raw ) {
	$lines = preg_split( '/[\r\n]+/u', (string) $raw );
	if ( ! is_array( $lines ) ) {
		return array();
	}
	$clean = array();
	foreach ( $lines as $line ) {
		$line = trim( (string) $line );
		if ( '' !== $line ) {
			$clean[] = $line;
		}
	}
	return array_values( array_unique( $clean ) );
}

/**
 * Resolve the Organization / Cemeteries directory page URL (/cemeteries/).
 *
 * @return string
 */
function qomaram_get_org_directory_url() {
	static $cached_url = null;
	if ( null !== $cached_url ) {
		return $cached_url;
	}

	$pages = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			's'              => '[qomaram_org_directory',
			'fields'         => 'ids',
		)
	);
	if ( ! empty( $pages ) ) {
		$cached_url = get_permalink( $pages[0] );
		return $cached_url;
	}

	$page = get_page_by_path( 'cemeteries' );
	if ( $page && 'publish' === $page->post_status ) {
		$cached_url = get_permalink( $page->ID );
		return $cached_url;
	}

	$cached_url = home_url( '/cemeteries/' );
	return $cached_url;
}

/**
 * Build full profile payload for Directory cards and Single pages.
 *
 * @param int $post_id Organization post ID.
 * @return array
 */
function qomaram_get_org_profile_data( $post_id ) {
	$map_image_id  = absint( get_post_meta( $post_id, '_qomaram_org_map_image_id', true ) );
	$map_image_url = $map_image_id ? wp_get_attachment_image_url( $map_image_id, 'large' ) : '';
	if ( ! $map_image_url ) {
		$map_image_url = qomaram_get_default_org_map_url();
	}

	$home_text = trim( (string) get_post_meta( $post_id, '_qomaram_org_home_text', true ) );
	$raw_body  = trim( wp_strip_all_tags( (string) get_post_field( 'post_content', $post_id ) ) );
	$excerpt   = '' !== $home_text ? wp_trim_words( $home_text, 24, '...' ) : wp_trim_words( $raw_body, 24, '...' );

	return array(
		'id'             => $post_id,
		'title'          => get_the_title( $post_id ),
		'org_type'       => (string) get_post_meta( $post_id, '_qomaram_org_type', true ),
		'address'        => (string) get_post_meta( $post_id, '_qomaram_org_address', true ),
		'visiting_hours' => (string) get_post_meta( $post_id, '_qomaram_org_visiting_hours', true ),
		'phone'          => (string) get_post_meta( $post_id, '_qomaram_org_phone', true ),
		'highlights'     => qomaram_parse_org_highlights( get_post_meta( $post_id, '_qomaram_org_highlights', true ) ),
		'map_url'        => (string) get_post_meta( $post_id, '_qomaram_org_map_url', true ),
		'main_image_url' => qomaram_resolve_org_image_url( $post_id, '_qomaram_org_main_image_id', 'large' ),
		'map_image_url'  => $map_image_url,
		'excerpt'        => $excerpt,
		'permalink'      => get_permalink( $post_id ),
	);
}

/**
 * Retrieve active featured item(s) for the Homepage «معرفی آرامستان‌های قم» wide card.
 *
 * @param int $limit Max featured items to load (defaults to 1 single featured item).
 * @return array
 */
function qomaram_get_org_home_items( $limit = 1 ) {
	if ( ! post_type_exists( QOMARAM_ORG_CPT ) ) {
		return array();
	}

	$query = new WP_Query(
		array(
			'post_type'      => QOMARAM_ORG_CPT,
			'post_status'    => 'publish',
			'posts_per_page' => max( 1, absint( $limit ) ),
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
			'meta_query'     => array(
				array(
					'key'   => '_qomaram_org_show_on_home',
					'value' => '1',
				),
			),
		)
	);

	if ( ! $query->have_posts() ) {
		wp_reset_postdata();
		$query = new WP_Query(
			array(
				'post_type'      => QOMARAM_ORG_CPT,
				'post_status'    => 'publish',
				'posts_per_page' => 1,
				'orderby'        => array(
					'menu_order' => 'ASC',
					'date'       => 'DESC',
				),
			)
		);
	}

	$items = array();
	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			$pid     = get_the_ID();
			$eyebrow = trim( (string) get_post_meta( $pid, '_qomaram_org_home_eyebrow', true ) );
			if ( '' === $eyebrow ) {
				$eyebrow = get_the_title( $pid );
			}

			$text = trim( (string) get_post_meta( $pid, '_qomaram_org_home_text', true ) );
			if ( '' === $text ) {
				$text = wp_trim_words( wp_strip_all_tags( (string) get_the_content() ), 52, '...' );
			}

			$cta_label = trim( (string) get_post_meta( $pid, '_qomaram_org_cta_label', true ) );
			if ( '' === $cta_label ) {
				$cta_label = 'مشاهده معرفی کامل';
			}

			$cta_url = trim( (string) get_post_meta( $pid, '_qomaram_org_cta_url', true ) );
			if ( '' === $cta_url ) {
				$cta_url = get_permalink( $pid );
			}

			$highlights = qomaram_parse_org_highlights( get_post_meta( $pid, '_qomaram_org_highlights', true ) );
			$highlights = array_slice( $highlights, 0, 3 );

			$items[] = array(
				'id'             => $pid,
				'title'          => get_the_title( $pid ),
				'eyebrow'        => $eyebrow,
				'text'           => $text,
				'highlights'     => $highlights,
				'address'        => (string) get_post_meta( $pid, '_qomaram_org_address', true ),
				'visiting_hours' => (string) get_post_meta( $pid, '_qomaram_org_visiting_hours', true ),
				'image_url'      => qomaram_resolve_org_image_url( $pid, '_qomaram_org_home_image_id', 'large' ),
				'cta_label'      => $cta_label,
				'cta_url'        => $cta_url,
			);
		}
		wp_reset_postdata();
	}

	return $items;
}

/**
 * Collect distinct non-empty type labels across published Organization items.
 *
 * @return array
 */
function qomaram_get_org_types_list() {
	global $wpdb;

	$values = $wpdb->get_col(
		$wpdb->prepare(
			"SELECT DISTINCT pm.meta_value
			FROM {$wpdb->postmeta} pm
			INNER JOIN {$wpdb->posts} p ON p.ID = pm.post_id
			WHERE p.post_type = %s
			  AND p.post_status = 'publish'
			  AND pm.meta_key = '_qomaram_org_type'
			  AND pm.meta_value <> ''
			ORDER BY pm.meta_value ASC",
			QOMARAM_ORG_CPT
		)
	);

	return is_array( $values ) ? array_values( array_filter( array_map( 'trim', $values ) ) ) : array();
}

/**
 * Query Organization / Qom Cemeteries directory with normalized Persian keyword & meta filters.
 *
 * @param array $filters GET filters (`q`, `type`, `addr`).
 * @param int   $paged Current page.
 * @param int   $per_page Items per page.
 * @return WP_Query
 */
function qomaram_query_org_directory( $filters, $paged = 1, $per_page = 9 ) {
	$meta_query = array( 'relation' => 'AND' );
	$build_vars = function_exists( 'qomaram_build_search_variants' )
		? 'qomaram_build_search_variants'
		: function ( $v ) {
			return '' !== trim( (string) $v ) ? array( trim( (string) $v ) ) : array();
		};

	if ( ! empty( $filters['type'] ) ) {
		$variants = call_user_func( $build_vars, $filters['type'] );
		if ( ! empty( $variants ) ) {
			$or_group = array( 'relation' => 'OR' );
			foreach ( $variants as $variant ) {
				$or_group[] = array(
					'key'     => '_qomaram_org_type',
					'value'   => $variant,
					'compare' => 'LIKE',
				);
			}
			$meta_query[] = $or_group;
		}
	}

	if ( ! empty( $filters['addr'] ) ) {
		$variants = call_user_func( $build_vars, $filters['addr'] );
		if ( ! empty( $variants ) ) {
			$or_group = array( 'relation' => 'OR' );
			foreach ( $variants as $variant ) {
				$or_group[] = array(
					'key'     => '_qomaram_org_address',
					'value'   => $variant,
					'compare' => 'LIKE',
				);
			}
			$meta_query[] = $or_group;
		}
	}

	$query_args = array(
		'post_type'      => QOMARAM_ORG_CPT,
		'post_status'    => 'publish',
		'posts_per_page' => max( 1, absint( $per_page ) ),
		'paged'          => max( 1, absint( $paged ) ),
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'DESC',
		),
	);

	if ( count( $meta_query ) > 1 ) {
		$query_args['meta_query'] = $meta_query;
	}

	$keyword_tokens = array();
	if ( ! empty( $filters['q'] ) ) {
		$raw_tokens = preg_split( '/\s+/u', trim( $filters['q'] ) );
		if ( is_array( $raw_tokens ) ) {
			foreach ( $raw_tokens as $tok ) {
				$variants = call_user_func( $build_vars, $tok );
				if ( ! empty( $variants ) ) {
					$keyword_tokens[] = $variants;
				}
			}
		}
	}

	$where_filter = null;
	if ( ! empty( $keyword_tokens ) ) {
		$where_filter = function ( $where ) use ( $keyword_tokens ) {
			global $wpdb;
			foreach ( $keyword_tokens as $variants ) {
				$clauses = array();
				foreach ( $variants as $variant ) {
					$like      = '%' . $wpdb->esc_like( $variant ) . '%';
					$clauses[] = $wpdb->prepare(
						"({$wpdb->posts}.post_title LIKE %s OR {$wpdb->posts}.post_content LIKE %s OR EXISTS (SELECT 1 FROM {$wpdb->postmeta} qpm WHERE qpm.post_id = {$wpdb->posts}.ID AND qpm.meta_key IN ('_qomaram_org_address','_qomaram_org_highlights','_qomaram_org_home_text','_qomaram_org_type') AND qpm.meta_value LIKE %s))",
						$like,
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

	$query = new WP_Query( $query_args );
	if ( $where_filter ) {
		remove_filter( 'posts_where', $where_filter );
	}

	return $query;
}
