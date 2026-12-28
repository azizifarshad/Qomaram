<?php
/**
 * Organization & Qom Cemeteries Directory (معرفی آرامستان‌های قم) search and listing template.
 *
 * Mirrors martyrs-directory.php with cemetery-appropriate search fields.
 *
 * @package mega-mag-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title_light = isset( $args['title_light'] ) && '' !== trim( $args['title_light'] ) ? $args['title_light'] : 'معرفی';
$title_bold  = isset( $args['title_bold'] ) && '' !== trim( $args['title_bold'] ) ? $args['title_bold'] : 'آرامستان‌های قم';

$filters = array(
	'q'    => isset( $_GET['o_q'] ) ? sanitize_text_field( wp_unslash( $_GET['o_q'] ) ) : '',
	'type' => isset( $_GET['o_type'] ) ? sanitize_text_field( wp_unslash( $_GET['o_type'] ) ) : '',
	'addr' => isset( $_GET['o_addr'] ) ? sanitize_text_field( wp_unslash( $_GET['o_addr'] ) ) : '',
);

$has_filters = false;
foreach ( $filters as $val ) {
	if ( '' !== trim( $val ) ) {
		$has_filters = true;
		break;
	}
}

$paged         = isset( $_GET['o_page'] ) ? max( 1, absint( $_GET['o_page'] ) ) : 1;
$directory_url = get_permalink() ? get_permalink() : qomaram_get_org_directory_url();
$org_query     = qomaram_query_org_directory( $filters, $paged, 9 );
$org_types     = function_exists( 'qomaram_get_org_types_list' ) ? qomaram_get_org_types_list() : array();
?>
<section class="qomaram-section qomaram-directory" aria-label="معرفی و جستجوی آرامستان‌های قم">
	<nav class="qomaram-breadcrumb" aria-label="مسیر صفحه">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>">خانه</a>
		<span aria-hidden="true">/</span>
		<span>معرفی آرامستان‌های قم</span>
	</nav>

	<div class="qomaram-section-header">
		<h1 class="qomaram-pill-heading">
			<span class="qomaram-pill-heading__badge">
				<span class="qomaram-pill-heading__light"><?php echo esc_html( $title_light ); ?></span>
				<span class="qomaram-pill-heading__bold"><?php echo esc_html( $title_bold ); ?></span>
			</span>
		</h1>
		<span class="qomaram-section-header__line" aria-hidden="true"></span>
	</div>

	<form class="qomaram-search-box" method="get" action="<?php echo esc_url( $directory_url ); ?>">
		<div class="qomaram-search-box__head">
			<h2 class="qomaram-search-box__title">جستجو و معرفی آرامستان‌ها و واحدهای سازمان</h2>
			<span class="qomaram-search-box__count">
				<?php echo esc_html( sprintf( '%s مورد یافت شد', number_format_i18n( $org_query->found_posts ) ) ); ?>
			</span>
		</div>

		<div class="qomaram-org-search-box__fields">
			<div class="qomaram-field">
				<label for="qomaram-o-q">نام آرامستان یا کلیدواژه</label>
				<input id="qomaram-o-q" type="text" name="o_q" value="<?php echo esc_attr( $filters['q'] ); ?>" placeholder="مثلاً: بهشت معصومه، شیخان..." />
			</div>
			<div class="qomaram-field">
				<label for="qomaram-o-type">نوع / جایگاه</label>
				<?php if ( ! empty( $org_types ) ) : ?>
					<select id="qomaram-o-type" name="o_type">
						<option value="">همه موارد</option>
						<?php foreach ( $org_types as $type_label ) : ?>
							<option value="<?php echo esc_attr( $type_label ); ?>" <?php selected( $filters['type'], $type_label ); ?>>
								<?php echo esc_html( $type_label ); ?>
							</option>
						<?php endforeach; ?>
					</select>
				<?php else : ?>
					<input id="qomaram-o-type" type="text" name="o_type" value="<?php echo esc_attr( $filters['type'] ); ?>" placeholder="مثلاً: آرامستان تاریخی" />
				<?php endif; ?>
			</div>
			<div class="qomaram-field">
				<label for="qomaram-o-addr">نشانی / محدوده</label>
				<input id="qomaram-o-addr" type="text" name="o_addr" value="<?php echo esc_attr( $filters['addr'] ); ?>" placeholder="مثلاً: کیلومتر ۶، حرم مطهر..." />
			</div>
		</div>

		<div class="qomaram-search-box__actions">
			<button type="submit" class="qomaram-btn qomaram-btn--primary">جستجوی آرامستان</button>
			<?php if ( $has_filters ) : ?>
				<a href="<?php echo esc_url( $directory_url ); ?>" class="qomaram-btn qomaram-btn--outline">پاک‌کردن فیلترها</a>
			<?php endif; ?>
		</div>
	</form>

	<?php if ( $org_query->have_posts() ) : ?>
		<div class="qomaram-directory__grid">
			<?php
			while ( $org_query->have_posts() ) :
				$org_query->the_post();
				$profile = qomaram_get_org_profile_data( get_the_ID() );
				?>
				<article class="qomaram-martyr-card">
					<a class="qomaram-martyr-card__media" href="<?php echo esc_url( $profile['permalink'] ); ?>">
						<img src="<?php echo esc_url( $profile['main_image_url'] ); ?>" alt="<?php echo esc_attr( $profile['title'] ); ?>" loading="lazy" />
						<?php if ( '' !== $profile['org_type'] ) : ?>
							<span class="qomaram-martyr-card__media-tag"><?php echo esc_html( $profile['org_type'] ); ?></span>
						<?php endif; ?>
					</a>

					<div class="qomaram-martyr-card__body">
						<h3 class="qomaram-martyr-card__name">
							<a href="<?php echo esc_url( $profile['permalink'] ); ?>"><?php echo esc_html( $profile['title'] ); ?></a>
						</h3>

						<?php if ( '' !== $profile['excerpt'] ) : ?>
							<p class="qomaram-post-card__excerpt"><?php echo esc_html( $profile['excerpt'] ); ?></p>
						<?php endif; ?>

						<dl class="qomaram-martyr-card__specs qomaram-org-card__specs">
							<div class="qomaram-org-card__spec-wide">
								<dt>نشانی:</dt>
								<dd><?php echo esc_html( '' !== $profile['address'] ? $profile['address'] : 'ثبت نشده' ); ?></dd>
							</div>
							<div>
								<dt>ساعات بازدید:</dt>
								<dd><?php echo esc_html( '' !== $profile['visiting_hours'] ? $profile['visiting_hours'] : '—' ); ?></dd>
							</div>
							<div>
								<dt>تلفن:</dt>
								<dd><?php echo esc_html( '' !== $profile['phone'] ? $profile['phone'] : '—' ); ?></dd>
							</div>
						</dl>

						<div class="qomaram-martyr-card__footer">
							<a class="qomaram-btn qomaram-btn--primary qomaram-btn--block" href="<?php echo esc_url( $profile['permalink'] ); ?>">
								مشاهده معرفی کامل و موقعیت
							</a>
						</div>
					</div>
				</article>
			<?php endwhile; ?>
		</div>

		<?php
		if ( $org_query->max_num_pages > 1 ) :
			$add_args = array();
			if ( '' !== $filters['q'] ) {
				$add_args['o_q'] = $filters['q'];
			}
			if ( '' !== $filters['type'] ) {
				$add_args['o_type'] = $filters['type'];
			}
			if ( '' !== $filters['addr'] ) {
				$add_args['o_addr'] = $filters['addr'];
			}
			$pagination = paginate_links(
				array(
					'base'      => esc_url_raw( add_query_arg( 'o_page', '%#%', $directory_url ) ),
					'format'    => '',
					'current'   => $paged,
					'total'     => $org_query->max_num_pages,
					'add_args'  => $add_args,
					'prev_text' => 'قبلی',
					'next_text' => 'بعدی',
					'type'      => 'list',
				)
			);
			if ( $pagination ) :
				?>
				<nav class="qomaram-pagination" aria-label="صفحه‌بندی معرفی آرامستان‌ها">
					<?php echo wp_kses_post( $pagination ); ?>
				</nav>
			<?php endif; ?>
		<?php endif; ?>
		<?php wp_reset_postdata(); ?>
	<?php else : ?>
		<div class="qomaram-martyrs__empty">
			<div class="qomaram-martyrs__empty-icon" aria-hidden="true">❖</div>
			<h2 class="qomaram-martyrs__empty-title">موردی با این مشخصات یافت نشد</h2>
			<p class="qomaram-martyrs__empty-desc">
				لطفاً عبارت جستجو (نام آرامستان، نوع یا نشانی) را تغییر دهید یا فیلترها را پاک نمایید.
			</p>
			<?php if ( $has_filters ) : ?>
				<a href="<?php echo esc_url( $directory_url ); ?>" class="qomaram-btn qomaram-btn--outline">نمایش همه موارد</a>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</section>
