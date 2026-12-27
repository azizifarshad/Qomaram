<?php
/**
 * Martyrs Directory (انواع قطعات -> قطعه شهدا) search and listing template.
 *
 * Strictly excludes homepage-only teaser image and text fields.
 *
 * @package mega-mag-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$filters = array(
	'name'   => isset( $_GET['m_name'] ) ? sanitize_text_field( wp_unslash( $_GET['m_name'] ) ) : '',
	'father' => isset( $_GET['m_father'] ) ? sanitize_text_field( wp_unslash( $_GET['m_father'] ) ) : '',
	'plot'   => isset( $_GET['m_plot'] ) ? sanitize_text_field( wp_unslash( $_GET['m_plot'] ) ) : '',
	'row'    => isset( $_GET['m_row'] ) ? sanitize_text_field( wp_unslash( $_GET['m_row'] ) ) : '',
	'grave'  => isset( $_GET['m_grave'] ) ? sanitize_text_field( wp_unslash( $_GET['m_grave'] ) ) : '',
);

$has_filters = false;
foreach ( $filters as $val ) {
	if ( '' !== trim( $val ) ) {
		$has_filters = true;
		break;
	}
}

$paged         = isset( $_GET['m_page'] ) ? max( 1, absint( $_GET['m_page'] ) ) : 1;
$directory_url = get_permalink() ? get_permalink() : qomaram_get_martyrs_directory_url();
$martyrs_query = qomaram_query_martyrs_directory( $filters, $paged, 9 );
?>
<section class="qomaram-section qomaram-directory" aria-label="جستجو و معرفی شهدای قطعه شهدا">
	<nav class="qomaram-breadcrumb" aria-label="مسیر صفحه">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>">خانه</a>
		<span aria-hidden="true">/</span>
		<a href="<?php echo esc_url( get_permalink( 8453 ) ? get_permalink( 8453 ) : home_url( '/%d8%a7%d9%86%d9%88%d8%a7%d8%b9-%d9%82%d8%b7%d8%b9%d8%a7%d8%aa/' ) ); ?>">انواع قطعات</a>
		<span aria-hidden="true">/</span>
		<span>قطعه شهدا</span>
	</nav>

	<div class="qomaram-section-header">
		<h1 class="qomaram-pill-heading">
			<span class="qomaram-pill-heading__badge">
				<span class="qomaram-pill-heading__light">قطعه</span>
				<span class="qomaram-pill-heading__bold">شهدا</span>
			</span>
		</h1>
		<span class="qomaram-section-header__line" aria-hidden="true"></span>
	</div>

	<form class="qomaram-search-box" method="get" action="<?php echo esc_url( $directory_url ); ?>">
		<div class="qomaram-search-box__head">
			<h2 class="qomaram-search-box__title">جستجوی مزار و مشخصات شهدا</h2>
			<span class="qomaram-search-box__count">
				<?php echo esc_html( sprintf( '%s شهید یافت شد', number_format_i18n( $martyrs_query->found_posts ) ) ); ?>
			</span>
		</div>

		<div class="qomaram-search-box__fields">
			<div class="qomaram-field">
				<label for="qomaram-m-name">نام و نام خانوادگی شهید</label>
				<input id="qomaram-m-name" type="text" name="m_name" value="<?php echo esc_attr( $filters['name'] ); ?>" placeholder="مثلاً: محمدحسین فهمیده" />
			</div>
			<div class="qomaram-field">
				<label for="qomaram-m-father">نام پدر</label>
				<input id="qomaram-m-father" type="text" name="m_father" value="<?php echo esc_attr( $filters['father'] ); ?>" placeholder="مثلاً: علی" />
			</div>
			<div class="qomaram-field">
				<label for="qomaram-m-plot">شماره قطعه</label>
				<input id="qomaram-m-plot" type="text" name="m_plot" value="<?php echo esc_attr( $filters['plot'] ); ?>" placeholder="مثلاً: ۴" />
			</div>
			<div class="qomaram-field">
				<label for="qomaram-m-row">ردیف</label>
				<input id="qomaram-m-row" type="text" name="m_row" value="<?php echo esc_attr( $filters['row'] ); ?>" placeholder="مثلاً: ۱۲" />
			</div>
			<div class="qomaram-field">
				<label for="qomaram-m-grave">شماره قبر</label>
				<input id="qomaram-m-grave" type="text" name="m_grave" value="<?php echo esc_attr( $filters['grave'] ); ?>" placeholder="مثلاً: ۸" />
			</div>
		</div>

		<div class="qomaram-search-box__actions">
			<button type="submit" class="qomaram-btn qomaram-btn--primary">جستجوی شهید</button>
			<?php if ( $has_filters ) : ?>
				<a href="<?php echo esc_url( $directory_url ); ?>" class="qomaram-btn qomaram-btn--outline">پاک‌کردن فیلترها</a>
			<?php endif; ?>
		</div>
	</form>

	<?php if ( $martyrs_query->have_posts() ) : ?>
		<div class="qomaram-directory__grid">
			<?php
			while ( $martyrs_query->have_posts() ) :
				$martyrs_query->the_post();
				$profile = qomaram_get_martyr_profile_data( get_the_ID() );
				?>
				<article class="qomaram-martyr-card">
					<a class="qomaram-martyr-card__media" href="<?php echo esc_url( $profile['permalink'] ); ?>">
						<img src="<?php echo esc_url( $profile['grave_photo_url'] ); ?>" alt="<?php echo esc_attr( 'تصویر مزار ' . $profile['full_name'] ); ?>" loading="lazy" />
						<span class="qomaram-martyr-card__media-tag">تصویر مزار</span>
					</a>

					<div class="qomaram-martyr-card__body">
						<h3 class="qomaram-martyr-card__name">
							<a href="<?php echo esc_url( $profile['permalink'] ); ?>"><?php echo esc_html( $profile['full_name'] ); ?></a>
						</h3>

						<dl class="qomaram-martyr-card__specs">
							<div>
								<dt>نام پدر:</dt>
								<dd><?php echo esc_html( '' !== $profile['father_name'] ? $profile['father_name'] : 'ثبت نشده' ); ?></dd>
							</div>
							<div>
								<dt>قطعه:</dt>
								<dd><?php echo esc_html( '' !== $profile['plot_number'] ? $profile['plot_number'] : '—' ); ?></dd>
							</div>
							<div>
								<dt>ردیف:</dt>
								<dd><?php echo esc_html( '' !== $profile['row_number'] ? $profile['row_number'] : '—' ); ?></dd>
							</div>
							<div>
								<dt>شماره قبر:</dt>
								<dd><?php echo esc_html( '' !== $profile['grave_number'] ? $profile['grave_number'] : '—' ); ?></dd>
							</div>
						</dl>

						<div class="qomaram-martyr-card__footer">
							<a class="qomaram-btn qomaram-btn--primary qomaram-btn--block" href="<?php echo esc_url( $profile['permalink'] ); ?>">
								مشاهده اطلاعات، زندگینامه و نقشه
							</a>
						</div>
					</div>
				</article>
			<?php endwhile; ?>
		</div>

		<?php
		if ( $martyrs_query->max_num_pages > 1 ) :
			$add_args = array();
			if ( '' !== $filters['name'] ) {
				$add_args['m_name'] = $filters['name'];
			}
			if ( '' !== $filters['father'] ) {
				$add_args['m_father'] = $filters['father'];
			}
			if ( '' !== $filters['plot'] ) {
				$add_args['m_plot'] = $filters['plot'];
			}
			if ( '' !== $filters['row'] ) {
				$add_args['m_row'] = $filters['row'];
			}
			if ( '' !== $filters['grave'] ) {
				$add_args['m_grave'] = $filters['grave'];
			}
			$pagination = paginate_links(
				array(
					'base'      => esc_url_raw( add_query_arg( 'm_page', '%#%', $directory_url ) ),
					'format'    => '',
					'current'   => $paged,
					'total'     => $martyrs_query->max_num_pages,
					'add_args'  => $add_args,
					'prev_text' => 'قبلی',
					'next_text' => 'بعدی',
					'type'      => 'list',
				)
			);
			if ( $pagination ) :
				?>
				<nav class="qomaram-pagination" aria-label="صفحه‌بندی نتایج شهدا">
					<?php echo wp_kses_post( $pagination ); ?>
				</nav>
			<?php endif; ?>
		<?php endif; ?>
		<?php wp_reset_postdata(); ?>
	<?php else : ?>
		<div class="qomaram-martyrs__empty">
			<div class="qomaram-martyrs__empty-icon" aria-hidden="true">❖</div>
			<h2 class="qomaram-martyrs__empty-title">شهیدی با این مشخصات یافت نشد</h2>
			<p class="qomaram-martyrs__empty-desc">
				لطفاً عبارت جستجو (نام شهید، نام پدر، شماره قطعه، ردیف یا قبر) را بررسی کنید یا فیلترها را پاک نمایید.
			</p>
			<?php if ( $has_filters ) : ?>
				<a href="<?php echo esc_url( $directory_url ); ?>" class="qomaram-btn qomaram-btn--outline">نمایش همه شهدا</a>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</section>
