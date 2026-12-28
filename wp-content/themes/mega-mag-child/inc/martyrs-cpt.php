<?php
/**
 * Martyrs (قطعه شهدا) and Unknown Martyrs (شهدای گمنام) CPTs, Meta Boxes, and Query Helpers.
 *
 * @package mega-mag-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'QOMARAM_MARTYR_CPT', 'qomaram_martyr' );
define( 'QOMARAM_UNKNOWN_CPT', 'qomaram_unknown' );
define( 'QOMARAM_MARTYR_REWRITE_VER', '2' );
define( 'QOMARAM_GROUP_PLOT', 'ghate-shohada' );
define( 'QOMARAM_GROUP_UNKNOWN', 'shohada-gomnam' );
define( 'QOMARAM_DEFAULT_MAP_IMAGE', 'https://qomaram.ir/wp-content/uploads/2024/12/%D9%86%D9%82%D8%B4%D9%87-%D8%A2%D8%B1%D8%A7%D9%85%D8%B3%D8%AA%D8%A7%D9%86.jpg' );
define( 'QOMARAM_DEFAULT_GRAVE_IMAGE', 'https://qomaram.ir/wp-content/uploads/2024/12/2134968.jpg' );

/**
 * Registry mapping group slugs to CPT names, labels, and URL slugs.
 *
 * @return array
 */
function qomaram_get_martyr_cpt_configs() {
	return array(
		QOMARAM_GROUP_PLOT    => array(
			'post_type'      => QOMARAM_MARTYR_CPT,
			'slug'           => 'martyr',
			'menu_name'      => 'شهدا (قطعه شهدا)',
			'singular'       => 'شهید',
			'plural'         => 'شهدا',
			'add_new_item'   => 'افزودن مشخصات شهید جدید',
			'edit_item'      => 'ویرایش اطلاعات شهید',
			'view_item'      => 'مشاهده صفحه شهید',
			'all_items'      => 'همه شهدا',
			'search_items'   => 'جستجوی شهدا',
			'not_found'      => 'شهیدی یافت نشد.',
			'menu_position'  => 6,
			'menu_icon'      => 'dashicons-awards',
			'section_label'  => 'قطعه شهدا',
			'is_unknown'     => false,
		),
		QOMARAM_GROUP_UNKNOWN => array(
			'post_type'      => QOMARAM_UNKNOWN_CPT,
			'slug'           => 'unknown-martyr',
			'menu_name'      => 'شهدای گمنام',
			'singular'       => 'شهید گمنام',
			'plural'         => 'شهدای گمنام',
			'add_new_item'   => 'افزودن مشخصات شهید گمنام جدید',
			'edit_item'      => 'ویرایش اطلاعات شهید گمنام',
			'view_item'      => 'مشاهده صفحه شهید گمنام',
			'all_items'      => 'همه شهدای گمنام',
			'search_items'   => 'جستجوی شهدای گمنام',
			'not_found'      => 'شهید گمنامی یافت نشد.',
			'menu_position'  => 7,
			'menu_icon'      => 'dashicons-star-filled',
			'section_label'  => 'شهدای گمنام',
			'is_unknown'     => true,
		),
	);
}

/**
 * List of both martyr CPT slugs.
 *
 * @return array
 */
function qomaram_get_martyr_post_types() {
	return array( QOMARAM_MARTYR_CPT, QOMARAM_UNKNOWN_CPT );
}

/**
 * Normalize a martyr group slug to a supported value.
 *
 * @param string $group Raw group value.
 * @return string
 */
function qomaram_normalize_martyr_group( $group ) {
	$group   = sanitize_key( (string) $group );
	$configs = qomaram_get_martyr_cpt_configs();
	return isset( $configs[ $group ] ) ? $group : QOMARAM_GROUP_PLOT;
}

/**
 * Resolve group slug for a CPT name.
 *
 * @param string $post_type Post type slug.
 * @return string
 */
function qomaram_get_group_for_post_type( $post_type ) {
	return QOMARAM_UNKNOWN_CPT === $post_type ? QOMARAM_GROUP_UNKNOWN : QOMARAM_GROUP_PLOT;
}

/**
 * Resolve CPT name for a group slug.
 *
 * @param string $group Group slug.
 * @return string
 */
function qomaram_get_post_type_for_group( $group ) {
	$group   = qomaram_normalize_martyr_group( $group );
	$configs = qomaram_get_martyr_cpt_configs();
	return $configs[ $group ]['post_type'];
}

add_action( 'init', 'qomaram_register_martyr_post_types' );
/**
 * Register both Martyrs (قطعه شهدا) and Unknown Martyrs (شهدای گمنام) CPTs.
 */
function qomaram_register_martyr_post_types() {
	foreach ( qomaram_get_martyr_cpt_configs() as $cfg ) {
		$labels = array(
			'name'                  => $cfg['plural'],
			'singular_name'         => $cfg['singular'],
			'menu_name'             => $cfg['menu_name'],
			'name_admin_bar'        => $cfg['singular'],
			'add_new'               => 'افزودن ' . $cfg['singular'] . ' جدید',
			'add_new_item'          => $cfg['add_new_item'],
			'new_item'              => $cfg['singular'] . ' جدید',
			'edit_item'             => $cfg['edit_item'],
			'view_item'             => $cfg['view_item'],
			'all_items'             => $cfg['all_items'],
			'search_items'          => $cfg['search_items'],
			'not_found'             => $cfg['not_found'],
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
				'slug'       => $cfg['slug'],
				'with_front' => false,
			),
			'capability_type'    => 'post',
			'has_archive'        => false,
			'hierarchical'       => false,
			'menu_position'      => $cfg['menu_position'],
			'menu_icon'          => $cfg['menu_icon'],
			'supports'           => array( 'title', 'editor', 'thumbnail', 'revisions' ),
		);

		register_post_type( $cfg['post_type'], $args );
	}

	if ( QOMARAM_MARTYR_REWRITE_VER !== get_option( 'qomaram_martyr_rewrite_version' ) ) {
		flush_rewrite_rules( false );
		update_option( 'qomaram_martyr_rewrite_version', QOMARAM_MARTYR_REWRITE_VER );
	}
}

add_action( 'admin_enqueue_scripts', 'qomaram_enqueue_martyr_admin_assets' );
/**
 * Load WordPress media picker scripts on both Martyr CPT edit screens.
 *
 * @param string $hook Current admin page hook suffix.
 */
function qomaram_enqueue_martyr_admin_assets( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	$screen          = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	$supported_types = apply_filters( 'qomaram_media_admin_post_types', qomaram_get_martyr_post_types() );
	if ( ! $screen || ! in_array( $screen->post_type, $supported_types, true ) ) {
		return;
	}

	wp_enqueue_media();
	$js_rel  = '/assets/js/admin-martyrs.js';
	$js_path = get_stylesheet_directory() . $js_rel;
	if ( file_exists( $js_path ) ) {
		wp_enqueue_script(
			'qomaram-admin-martyrs',
			get_stylesheet_directory_uri() . $js_rel,
			array( 'jquery' ),
			(string) filemtime( $js_path ),
			true
		);
	}
}

add_action( 'add_meta_boxes', 'qomaram_register_martyr_meta_boxes' );
/**
 * Register identical WP Admin meta boxes on both Martyr CPTs.
 */
function qomaram_register_martyr_meta_boxes() {
	foreach ( qomaram_get_martyr_cpt_configs() as $cfg ) {
		$label = $cfg['section_label'];
		add_meta_box(
			'qomaram_martyr_profile_meta',
			sprintf( 'مشخصات مزار و اطلاعات %s (نمایش در بخش %s)', $cfg['singular'], $label ),
			'qomaram_render_martyr_profile_meta_box',
			$cfg['post_type'],
			'normal',
			'high'
		);

		add_meta_box(
			'qomaram_martyr_home_meta',
			sprintf( 'تصویر و متن اختصاصی صفحه اصلی (در صفحه %s نمایش داده نمی‌شود)', $label ),
			'qomaram_render_martyr_home_meta_box',
			$cfg['post_type'],
			'normal',
			'default'
		);
	}
}

/**
 * Render an admin image-picker control backed by an attachment ID meta field.
 *
 * @param string $field_name Form input & meta key name.
 * @param int    $attachment_id Saved attachment ID.
 * @param string $label Field label.
 * @param string $help Optional description.
 */
function qomaram_render_media_picker_field( $field_name, $attachment_id, $label, $help = '' ) {
	$attachment_id = absint( $attachment_id );
	$preview_url   = $attachment_id ? wp_get_attachment_image_url( $attachment_id, 'medium' ) : '';
	?>
	<div class="qomaram-admin-row" style="margin-bottom:16px;">
		<label style="display:block;font-weight:700;margin-bottom:6px;"><?php echo esc_html( $label ); ?></label>
		<div class="qomaram-media-field" style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
			<input type="hidden" name="<?php echo esc_attr( $field_name ); ?>" class="qomaram-media-id" value="<?php echo esc_attr( (string) $attachment_id ); ?>" />
			<div class="qomaram-media-preview" style="width:120px;height:80px;border:1px solid #dcdcde;border-radius:8px;overflow:hidden;background:#f6f7f7;display:flex;align-items:center;justify-content:center;">
				<?php if ( $preview_url ) : ?>
					<img src="<?php echo esc_url( $preview_url ); ?>" alt="" style="width:100%;height:100%;object-fit:cover;" />
				<?php else : ?>
					<span style="font-size:11px;color:#646970;">بدون تصویر</span>
				<?php endif; ?>
			</div>
			<div>
				<button type="button" class="button button-secondary qomaram-media-select">انتخاب / تغییر تصویر</button>
				<button type="button" class="button button-link-delete qomaram-media-remove" style="margin-right:8px;<?php echo $attachment_id ? '' : 'display:none;'; ?>">حذف تصویر</button>
				<?php if ( '' !== $help ) : ?>
					<p class="description" style="margin-top:6px;"><?php echo esc_html( $help ); ?></p>
				<?php endif; ?>
			</div>
		</div>
	</div>
	<?php
}

/**
 * Render Meta Box 1: grave identification, metadata, grave photo, and map image.
 *
 * @param WP_Post $post Current post object.
 */
function qomaram_render_martyr_profile_meta_box( $post ) {
	wp_nonce_field( 'qomaram_save_martyr_meta', 'qomaram_martyr_nonce' );

	$is_unknown      = ( QOMARAM_UNKNOWN_CPT === $post->post_type );
	$section_label   = $is_unknown ? 'شهدای گمنام' : 'قطعه شهدا';
	$father_name     = get_post_meta( $post->ID, '_qomaram_father_name', true );
	$plot_number     = get_post_meta( $post->ID, '_qomaram_plot_number', true );
	$row_number      = get_post_meta( $post->ID, '_qomaram_row_number', true );
	$grave_number    = get_post_meta( $post->ID, '_qomaram_grave_number', true );
	$birth_date      = get_post_meta( $post->ID, '_qomaram_birth_date', true );
	$martyrdom_date  = get_post_meta( $post->ID, '_qomaram_martyrdom_date', true );
	$martyrdom_place = get_post_meta( $post->ID, '_qomaram_martyrdom_place', true );
	$grave_photo_id  = get_post_meta( $post->ID, '_qomaram_grave_photo_id', true );
	$map_image_id    = get_post_meta( $post->ID, '_qomaram_map_image_id', true );
	?>
	<p class="description" style="margin-bottom:14px;">
		<?php
		echo esc_html(
			$is_unknown
				? 'نام یا عنوان شهید گمنام (مثلاً: شهید گمنام ۱۹ ساله عملیات خیبر) را در فیلد عنوان بالای صفحه و زندگینامه یا روایت کامل را در ویرایشگر متن اصلی وارد کنید.'
				: 'نام و نام خانوادگی شهید را در فیلد عنوان بالای صفحه و زندگینامه کامل شهید را در ویرایشگر متن اصلی وارد کنید.'
		);
		?>
	</p>
	<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;margin-bottom:16px;">
		<div>
			<label for="qomaram_father_name" style="display:block;font-weight:700;margin-bottom:4px;">نام پدر</label>
			<input type="text" id="qomaram_father_name" name="_qomaram_father_name" value="<?php echo esc_attr( $father_name ); ?>" class="widefat" placeholder="<?php echo esc_attr( $is_unknown ? 'نامشخص / گمنام' : 'مثلاً: حسین' ); ?>" />
		</div>
		<div>
			<label for="qomaram_plot_number" style="display:block;font-weight:700;margin-bottom:4px;">شماره قطعه</label>
			<input type="text" id="qomaram_plot_number" name="_qomaram_plot_number" value="<?php echo esc_attr( $plot_number ); ?>" class="widefat" placeholder="مثلاً: ۴" />
		</div>
		<div>
			<label for="qomaram_row_number" style="display:block;font-weight:700;margin-bottom:4px;">ردیف</label>
			<input type="text" id="qomaram_row_number" name="_qomaram_row_number" value="<?php echo esc_attr( $row_number ); ?>" class="widefat" placeholder="مثلاً: ۱۲" />
		</div>
		<div>
			<label for="qomaram_grave_number" style="display:block;font-weight:700;margin-bottom:4px;">شماره قبر</label>
			<input type="text" id="qomaram_grave_number" name="_qomaram_grave_number" value="<?php echo esc_attr( $grave_number ); ?>" class="widefat" placeholder="مثلاً: ۸" />
		</div>
		<div>
			<label for="qomaram_birth_date" style="display:block;font-weight:700;margin-bottom:4px;">تاریخ تولد (اختیاری)</label>
			<input type="text" id="qomaram_birth_date" name="_qomaram_birth_date" value="<?php echo esc_attr( $birth_date ); ?>" class="widefat" placeholder="مثلاً: ۱۳۴۲/۰۲/۱۵" />
		</div>
		<div>
			<label for="qomaram_martyrdom_date" style="display:block;font-weight:700;margin-bottom:4px;">تاریخ شهادت (اختیاری)</label>
			<input type="text" id="qomaram_martyrdom_date" name="_qomaram_martyrdom_date" value="<?php echo esc_attr( $martyrdom_date ); ?>" class="widefat" placeholder="مثلاً: ۱۳۶۵/۱۰/۱۹" />
		</div>
		<div>
			<label for="qomaram_martyrdom_place" style="display:block;font-weight:700;margin-bottom:4px;">محل / عملیات شهادت (اختیاری)</label>
			<input type="text" id="qomaram_martyrdom_place" name="_qomaram_martyrdom_place" value="<?php echo esc_attr( $martyrdom_place ); ?>" class="widefat" placeholder="مثلاً: شلمچه - عملیات کربلای ۵" />
		</div>
	</div>
	<?php
	qomaram_render_media_picker_field(
		'_qomaram_grave_photo_id',
		$grave_photo_id,
		'تصویر مزار شهید',
		sprintf( 'این تصویر در نتایج جستجوی «%s» و صفحه پروفایل شهید نمایش داده می‌شود.', $section_label )
	);
	qomaram_render_media_picker_field(
		'_qomaram_map_image_id',
		$map_image_id,
		'تصویر پس‌زمینه نقشه دقیق مزار (اختیاری)',
		'در صفحه پروفایل شهید، این نقشه با افکت بلر و برچسب «به‌زودی» نمایش داده می‌شود. اگر خالی بماند تصویر پیش‌فرض نقشه آرامستان استفاده می‌شود.'
	);
}

/**
 * Render Meta Box 2: Homepage-only teaser image, text, and visibility toggle.
 *
 * @param WP_Post $post Current post object.
 */
function qomaram_render_martyr_home_meta_box( $post ) {
	$section_label = ( QOMARAM_UNKNOWN_CPT === $post->post_type ) ? 'شهدای گمنام' : 'قطعه شهدا';
	$show_on_home  = get_post_meta( $post->ID, '_qomaram_show_on_home', true );
	$home_image_id = get_post_meta( $post->ID, '_qomaram_home_image_id', true );
	$home_text     = get_post_meta( $post->ID, '_qomaram_home_text', true );
	?>
	<div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:8px;padding:10px 14px;margin-bottom:14px;color:#14532d;">
		<strong>نکته مهم:</strong> تصویر و متن این بخش <strong>فقط در اسلایدر «<?php echo esc_html( $section_label ); ?>» در صفحهٔ اصلی</strong> نمایش داده می‌شوند و در صفحهٔ جستجو و پروفایل «<?php echo esc_html( $section_label ); ?>» اصلاً نمایش داده نمی‌شوند.
	</div>
	<p style="margin-bottom:14px;">
		<label style="font-weight:700;">
			<input type="checkbox" name="_qomaram_show_on_home" value="1" <?php checked( $show_on_home, '1' ); ?> />
			نمایش این مورد در اسلایدر «<?php echo esc_html( $section_label ); ?>» در صفحهٔ اصلی
		</label>
	</p>
	<?php
	qomaram_render_media_picker_field(
		'_qomaram_home_image_id',
		$home_image_id,
		'تصویر مخصوص صفحه اصلی',
		'برای افزودن، تغییر یا حذف تصویر اسلایدر صفحه اصلی از این بخش استفاده کنید.'
	);
	?>
	<div>
		<label for="qomaram_home_text" style="display:block;font-weight:700;margin-bottom:6px;">متن یا خلاصه زندگینامه برای صفحه اصلی</label>
		<textarea id="qomaram_home_text" name="_qomaram_home_text" rows="4" class="widefat" placeholder="متن کوتاه یا خلاصه برای نمایش در کارت صفحه اصلی..."><?php echo esc_textarea( $home_text ); ?></textarea>
	</div>
	<?php
}

foreach ( qomaram_get_martyr_post_types() as $qomaram_cpt ) {
	add_action( 'save_post_' . $qomaram_cpt, 'qomaram_save_martyr_meta' );
	add_filter( 'manage_' . $qomaram_cpt . '_posts_columns', 'qomaram_martyr_admin_columns' );
	add_action( 'manage_' . $qomaram_cpt . '_posts_custom_column', 'qomaram_martyr_admin_column_values', 10, 2 );
}

/**
 * Persist sanitized martyr meta fields when saving either martyr post type.
 *
 * @param int $post_id Saved post ID.
 */
function qomaram_save_martyr_meta( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) ) {
		return;
	}
	if ( ! isset( $_POST['qomaram_martyr_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['qomaram_martyr_nonce'] ) ), 'qomaram_save_martyr_meta' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$text_fields = array(
		'_qomaram_father_name',
		'_qomaram_plot_number',
		'_qomaram_row_number',
		'_qomaram_grave_number',
		'_qomaram_birth_date',
		'_qomaram_martyrdom_date',
		'_qomaram_martyrdom_place',
	);

	foreach ( $text_fields as $key ) {
		$value = isset( $_POST[ $key ] ) ? sanitize_text_field( wp_unslash( $_POST[ $key ] ) ) : '';
		update_post_meta( $post_id, $key, $value );
	}

	$media_fields = array(
		'_qomaram_grave_photo_id',
		'_qomaram_map_image_id',
		'_qomaram_home_image_id',
	);

	foreach ( $media_fields as $key ) {
		$id = isset( $_POST[ $key ] ) ? absint( $_POST[ $key ] ) : 0;
		if ( $id > 0 ) {
			update_post_meta( $post_id, $key, $id );
		} else {
			delete_post_meta( $post_id, $key );
		}
	}

	$show_on_home = isset( $_POST['_qomaram_show_on_home'] ) ? '1' : '';
	if ( '1' === $show_on_home ) {
		update_post_meta( $post_id, '_qomaram_show_on_home', '1' );
	} else {
		delete_post_meta( $post_id, '_qomaram_show_on_home' );
	}

	$home_text = isset( $_POST['_qomaram_home_text'] ) ? sanitize_textarea_field( wp_unslash( $_POST['_qomaram_home_text'] ) ) : '';
	update_post_meta( $post_id, '_qomaram_home_text', $home_text );
}

/**
 * Add informative columns to both Martyr WP Admin list tables.
 *
 * @param array $columns Default columns.
 * @return array
 */
function qomaram_martyr_admin_columns( $columns ) {
	$new_columns = array();
	foreach ( $columns as $key => $label ) {
		$new_columns[ $key ] = $label;
		if ( 'title' === $key ) {
			$new_columns['qomaram_father']   = 'نام پدر';
			$new_columns['qomaram_location'] = 'قطعه / ردیف / قبر';
			$new_columns['qomaram_home']     = 'صفحه اصلی';
		}
	}
	return $new_columns;
}

/**
 * Render custom admin column values for both Martyr list tables.
 *
 * @param string $column Column identifier.
 * @param int    $post_id Martyr post ID.
 */
function qomaram_martyr_admin_column_values( $column, $post_id ) {
	if ( 'qomaram_father' === $column ) {
		$father = get_post_meta( $post_id, '_qomaram_father_name', true );
		echo esc_html( '' !== $father ? $father : '—' );
	} elseif ( 'qomaram_location' === $column ) {
		$plot  = get_post_meta( $post_id, '_qomaram_plot_number', true );
		$row   = get_post_meta( $post_id, '_qomaram_row_number', true );
		$grave = get_post_meta( $post_id, '_qomaram_grave_number', true );
		$parts = array();
		if ( '' !== $plot ) {
			$parts[] = 'قطعه ' . $plot;
		}
		if ( '' !== $row ) {
			$parts[] = 'ردیف ' . $row;
		}
		if ( '' !== $grave ) {
			$parts[] = 'قبر ' . $grave;
		}
		echo esc_html( ! empty( $parts ) ? implode( ' | ', $parts ) : '—' );
	} elseif ( 'qomaram_home' === $column ) {
		$on_home = '1' === get_post_meta( $post_id, '_qomaram_show_on_home', true );
		echo $on_home ? '<span style="color:#017a5c;font-weight:700;">فعال</span>' : '<span style="color:#646970;">خیر</span>';
	}
}

/**
 * Normalize Persian/Arabic letters and digits for reliable search matching.
 *
 * @param string $value Raw user input.
 * @return array Unique variant strings for matching.
 */
function qomaram_build_search_variants( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return array();
	}

	$fa_digits = array( '۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹' );
	$ar_digits = array( '٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩' );
	$en_digits = array( '0', '1', '2', '3', '4', '5', '6', '7', '8', '9' );

	$persian_norm = str_replace(
		array( 'ي', 'ك', 'ة', 'أ', 'إ', 'ؤ', 'ۀ' ),
		array( 'ی', 'ک', 'ه', 'ا', 'ا', 'و', 'ه' ),
		$value
	);
	$persian_norm = str_replace( $ar_digits, $fa_digits, $persian_norm );

	$latin_digits = str_replace( array_merge( $fa_digits, $ar_digits ), array_merge( $en_digits, $en_digits ), $persian_norm );
	$fa_only      = str_replace( $en_digits, $fa_digits, $latin_digits );
	$arabic_vars  = str_replace( array( 'ی', 'ک' ), array( 'ي', 'ك' ), $latin_digits );

	return array_values( array_unique( array_filter( array( $value, $persian_norm, $latin_digits, $fa_only, $arabic_vars ) ) ) );
}

/**
 * Resolve the Martyrs Directory page URL (child page under انواع قطعات).
 *
 * @return string
 */
function qomaram_get_martyrs_directory_url() {
	static $cached_url = null;
	if ( null !== $cached_url ) {
		return $cached_url;
	}

	$pages = get_posts(
		array(
			'post_type'      => 'page',
			'post_status'    => 'publish',
			'posts_per_page' => 1,
			'post_parent'    => 8453,
			's'              => '[qomaram_martyrs_directory',
			'fields'         => 'ids',
		)
	);
	if ( ! empty( $pages ) ) {
		$cached_url = get_permalink( $pages[0] );
		return $cached_url;
	}

	$page = get_page_by_path( '%d8%a7%d9%86%d9%88%d8%a7%d8%b9-%d9%82%d8%b7%d8%b9%d8%a7%d8%aa/ghate-shohada' );
	if ( $page && 'publish' === $page->post_status ) {
		$cached_url = get_permalink( $page->ID );
		return $cached_url;
	}

	$cached_url = home_url( '/%d8%a7%d9%86%d9%88%d8%a7%d8%b9-%d9%82%d8%b7%d8%b9%d8%a7%d8%aa/ghate-shohada/' );
	return $cached_url;
}

/**
 * Resolve the Unknown Martyrs Directory page URL (ID = 8451).
 *
 * @return string
 */
function qomaram_get_unknown_martyrs_directory_url() {
	static $cached_url = null;
	if ( null !== $cached_url ) {
		return $cached_url;
	}

	$page_url = get_permalink( 8451 );
	if ( $page_url ) {
		$cached_url = $page_url;
		return $cached_url;
	}

	$cached_url = home_url( '/%d8%b4%d9%87%d8%af%d8%a7%db%8c-%da%af%d9%85%d9%86%d8%a7%d9%85/' );
	return $cached_url;
}

/**
 * Resolve the directory URL for a given martyr group.
 *
 * @param string $group Group slug.
 * @return string
 */
function qomaram_get_group_directory_url( $group ) {
	return QOMARAM_GROUP_UNKNOWN === qomaram_normalize_martyr_group( $group )
		? qomaram_get_unknown_martyrs_directory_url()
		: qomaram_get_martyrs_directory_url();
}

/**
 * Count published entries in a given martyr group (CPT).
 *
 * @param string $group Group slug.
 * @return int
 */
function qomaram_count_martyrs_by_group( $group ) {
	$cpt = qomaram_get_post_type_for_group( $group );
	if ( ! post_type_exists( $cpt ) ) {
		return 0;
	}
	$counts = wp_count_posts( $cpt );
	return isset( $counts->publish ) ? absint( $counts->publish ) : 0;
}

/**
 * Return ONLY directory/profile fields for a martyr (strictly excludes homepage-only teaser fields).
 *
 * @param int $post_id Martyr or Unknown Martyr post ID.
 * @return array
 */
function qomaram_get_martyr_profile_data( $post_id ) {
	$post_type       = get_post_type( $post_id );
	$martyr_group    = qomaram_get_group_for_post_type( $post_type );
	$grave_photo_id  = absint( get_post_meta( $post_id, '_qomaram_grave_photo_id', true ) );
	$map_image_id    = absint( get_post_meta( $post_id, '_qomaram_map_image_id', true ) );
	$grave_photo_url = $grave_photo_id ? wp_get_attachment_image_url( $grave_photo_id, 'large' ) : '';
	if ( ! $grave_photo_url ) {
		$grave_photo_url = QOMARAM_DEFAULT_GRAVE_IMAGE;
	}
	$map_image_url = $map_image_id ? wp_get_attachment_image_url( $map_image_id, 'large' ) : '';
	if ( ! $map_image_url ) {
		$map_image_url = QOMARAM_DEFAULT_MAP_IMAGE;
	}

	return array(
		'id'              => $post_id,
		'martyr_group'    => $martyr_group,
		'full_name'       => get_the_title( $post_id ),
		'father_name'     => (string) get_post_meta( $post_id, '_qomaram_father_name', true ),
		'plot_number'     => (string) get_post_meta( $post_id, '_qomaram_plot_number', true ),
		'row_number'      => (string) get_post_meta( $post_id, '_qomaram_row_number', true ),
		'grave_number'    => (string) get_post_meta( $post_id, '_qomaram_grave_number', true ),
		'birth_date'      => (string) get_post_meta( $post_id, '_qomaram_birth_date', true ),
		'martyrdom_date'  => (string) get_post_meta( $post_id, '_qomaram_martyrdom_date', true ),
		'martyrdom_place' => (string) get_post_meta( $post_id, '_qomaram_martyrdom_place', true ),
		'grave_photo_url' => $grave_photo_url,
		'map_image_url'   => $map_image_url,
		'permalink'       => get_permalink( $post_id ),
	);
}

/**
 * Return ONLY homepage slider teaser data for a martyr (used exclusively on the homepage).
 *
 * @param int $post_id Martyr or Unknown Martyr post ID.
 * @return array
 */
function qomaram_get_martyr_home_teaser_data( $post_id ) {
	$home_image_id  = absint( get_post_meta( $post_id, '_qomaram_home_image_id', true ) );
	$home_image_url = $home_image_id ? wp_get_attachment_image_url( $home_image_id, 'medium_large' ) : '';
	if ( ! $home_image_url ) {
		$home_image_url = get_the_post_thumbnail_url( $post_id, 'medium_large' );
	}
	if ( ! $home_image_url ) {
		$home_image_url = QOMARAM_DEFAULT_GRAVE_IMAGE;
	}

	$home_text = trim( (string) get_post_meta( $post_id, '_qomaram_home_text', true ) );

	return array(
		'id'        => $post_id,
		'title'     => get_the_title( $post_id ),
		'image_url' => $home_image_url,
		'summary'   => $home_text,
		'permalink' => get_permalink( $post_id ),
	);
}

/**
 * Query martyrs or unknown martyrs matching GET search filters.
 *
 * @param array  $filters Search filter values.
 * @param int    $paged Page number.
 * @param int    $per_page Results per page.
 * @param string $group Group slug (`ghate-shohada` or `shohada-gomnam`).
 * @return WP_Query
 */
function qomaram_query_martyrs_directory( $filters, $paged = 1, $per_page = 9, $group = QOMARAM_GROUP_PLOT ) {
	$post_type  = qomaram_get_post_type_for_group( $group );
	$meta_query = array( 'relation' => 'AND' );

	$meta_map = array(
		'father' => '_qomaram_father_name',
		'plot'   => '_qomaram_plot_number',
		'row'    => '_qomaram_row_number',
		'grave'  => '_qomaram_grave_number',
	);

	foreach ( $meta_map as $filter_key => $meta_key ) {
		if ( empty( $filters[ $filter_key ] ) ) {
			continue;
		}
		$variants = qomaram_build_search_variants( $filters[ $filter_key ] );
		if ( empty( $variants ) ) {
			continue;
		}
		if ( 1 === count( $variants ) ) {
			$meta_query[] = array(
				'key'     => $meta_key,
				'value'   => $variants[0],
				'compare' => 'LIKE',
			);
		} else {
			$or_group = array( 'relation' => 'OR' );
			foreach ( $variants as $variant ) {
				$or_group[] = array(
					'key'     => $meta_key,
					'value'   => $variant,
					'compare' => 'LIKE',
				);
			}
			$meta_query[] = $or_group;
		}
	}

	$query_args = array(
		'post_type'      => $post_type,
		'post_status'    => 'publish',
		'posts_per_page' => $per_page,
		'paged'          => max( 1, absint( $paged ) ),
		'orderby'        => 'date',
		'order'          => 'DESC',
	);

	if ( count( $meta_query ) > 1 ) {
		$query_args['meta_query'] = $meta_query;
	}

	$name_tokens = array();
	if ( ! empty( $filters['name'] ) ) {
		$raw_tokens = preg_split( '/\s+/u', trim( $filters['name'] ) );
		if ( is_array( $raw_tokens ) ) {
			foreach ( $raw_tokens as $tok ) {
				$variants = qomaram_build_search_variants( $tok );
				if ( ! empty( $variants ) ) {
					$name_tokens[] = $variants;
				}
			}
		}
	}

	$where_filter = null;

	if ( ! empty( $name_tokens ) ) {
		$where_filter = function ( $where ) use ( $name_tokens ) {
			global $wpdb;
			foreach ( $name_tokens as $variants ) {
				$clauses = array();
				foreach ( $variants as $variant ) {
					$like      = '%' . $wpdb->esc_like( $variant ) . '%';
					$clauses[] = $wpdb->prepare( "{$wpdb->posts}.post_title LIKE %s", $like );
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
