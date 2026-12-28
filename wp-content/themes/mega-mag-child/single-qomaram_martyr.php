<?php
/**
 * Single Martyr Profile Template (قطعه شهدا).
 *
 * Displays Grave Photo, identifying specs, full biography, and blurred "به‌زودی" map.
 * Strictly omits homepage-only teaser image and summary text.
 *
 * @package mega-mag-child
 */

get_header();

$directory_url = function_exists( 'qomaram_get_martyrs_directory_url' ) ? qomaram_get_martyrs_directory_url() : home_url( '/' );
?>
<main class="main-wrapper">
	<div class="content-wrapper">
		<?php
		while ( have_posts() ) :
			the_post();
			$profile       = qomaram_get_martyr_profile_data( get_the_ID() );
			$is_unknown    = ( QOMARAM_GROUP_UNKNOWN === $profile['martyr_group'] );
			$directory_url = qomaram_get_group_directory_url( $profile['martyr_group'] );
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'qomaram-section qomaram-martyr-profile' ); ?>>
				<nav class="qomaram-breadcrumb" aria-label="مسیر صفحه">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">خانه</a>
					<span aria-hidden="true">/</span>
					<?php if ( ! $is_unknown ) : ?>
						<a href="<?php echo esc_url( get_permalink( 8453 ) ? get_permalink( 8453 ) : home_url( '/%d8%a7%d9%86%d9%88%d8%a7%d8%b9-%d9%82%d8%b7%d8%b9%d8%a7%d8%aa/' ) ); ?>">انواع قطعات</a>
						<span aria-hidden="true">/</span>
					<?php endif; ?>
					<a href="<?php echo esc_url( $directory_url ); ?>"><?php echo esc_html( $is_unknown ? 'شهدای گمنام' : 'قطعه شهدا' ); ?></a>
					<span aria-hidden="true">/</span>
					<span><?php echo esc_html( $profile['full_name'] ); ?></span>
				</nav>

				<div class="qomaram-martyr-profile__hero">
					<div class="qomaram-martyr-profile__grave">
						<img src="<?php echo esc_url( $profile['grave_photo_url'] ); ?>" alt="<?php echo esc_attr( 'تصویر مزار ' . $profile['full_name'] ); ?>" />
						<span class="qomaram-martyr-card__media-tag">تصویر مزار شهید</span>
					</div>

					<div class="qomaram-martyr-profile__info">
						<span class="qomaram-martyr-profile__eyebrow"><?php echo esc_html( $is_unknown ? 'پرونده و مشخصات مزار شهید گمنام' : 'پرونده و مشخصات مزار شهید' ); ?></span>
						<h1 class="qomaram-martyr-profile__title"><?php echo esc_html( $profile['full_name'] ); ?></h1>

						<dl class="qomaram-martyr-profile__specs">
							<div>
								<dt>نام پدر</dt>
								<dd><?php echo esc_html( '' !== $profile['father_name'] ? $profile['father_name'] : ( $is_unknown ? 'نامشخص (گمنام)' : 'ثبت نشده' ) ); ?></dd>
							</div>
							<div>
								<dt>شماره قطعه</dt>
								<dd><?php echo esc_html( '' !== $profile['plot_number'] ? $profile['plot_number'] : '—' ); ?></dd>
							</div>
							<div>
								<dt>ردیف</dt>
								<dd><?php echo esc_html( '' !== $profile['row_number'] ? $profile['row_number'] : '—' ); ?></dd>
							</div>
							<div>
								<dt>شماره قبر</dt>
								<dd><?php echo esc_html( '' !== $profile['grave_number'] ? $profile['grave_number'] : '—' ); ?></dd>
							</div>
							<?php if ( '' !== $profile['birth_date'] ) : ?>
								<div>
									<dt>تاریخ تولد</dt>
									<dd><?php echo esc_html( $profile['birth_date'] ); ?></dd>
								</div>
							<?php endif; ?>
							<?php if ( '' !== $profile['martyrdom_date'] ) : ?>
								<div>
									<dt>تاریخ شهادت</dt>
									<dd><?php echo esc_html( $profile['martyrdom_date'] ); ?></dd>
								</div>
							<?php endif; ?>
							<?php if ( '' !== $profile['martyrdom_place'] ) : ?>
								<div class="qomaram-martyr-profile__spec-wide">
									<dt>محل / عملیات شهادت</dt>
									<dd><?php echo esc_html( $profile['martyrdom_place'] ); ?></dd>
								</div>
							<?php endif; ?>
						</dl>

						<div class="qomaram-martyr-profile__actions">
							<a class="qomaram-btn qomaram-btn--outline" href="<?php echo esc_url( $directory_url ); ?>">
								<?php echo esc_html( $is_unknown ? 'بازگشت به جستجوی شهدای گمنام' : 'بازگشت به جستجوی قطعه شهدا' ); ?>
							</a>
						</div>
					</div>
				</div>

				<section class="qomaram-martyr-profile__bio" aria-label="اطلاعات و زندگینامه شهید">
					<div class="qomaram-section-header">
						<h2 class="qomaram-pill-heading">
							<span class="qomaram-pill-heading__badge">
								<span class="qomaram-pill-heading__light">اطلاعات و</span>
								<span class="qomaram-pill-heading__bold">زندگینامه شهید</span>
							</span>
						</h2>
						<span class="qomaram-section-header__line" aria-hidden="true"></span>
					</div>

					<div class="qomaram-martyr-profile__bio-card">
						<?php
						$raw_content = trim( get_the_content() );
						if ( '' !== $raw_content ) {
							the_content();
						} else {
							echo '<p class="qomaram-martyr-profile__bio-empty">اطلاعات و زندگینامه کامل این شهید بزرگوار در حال تکمیل است.</p>';
						}
						?>
					</div>
				</section>

				<section class="qomaram-martyr-profile__map-section" aria-label="محل دقیق مزار روی نقشه">
					<div class="qomaram-section-header">
						<h2 class="qomaram-pill-heading">
							<span class="qomaram-pill-heading__badge">
								<span class="qomaram-pill-heading__light">محل دقیق</span>
								<span class="qomaram-pill-heading__bold">روی نقشه</span>
							</span>
						</h2>
						<span class="qomaram-section-header__line" aria-hidden="true"></span>
					</div>

					<div class="qomaram-map-coming-soon">
						<img class="qomaram-map-coming-soon__bg" src="<?php echo esc_url( $profile['map_image_url'] ); ?>" alt="نقشه محل مزار شهید" />
						<div class="qomaram-map-coming-soon__veil" aria-hidden="true"></div>
						<div class="qomaram-map-coming-soon__overlay">
							<span class="qomaram-virtual-ziyarat__badge">
								<span class="qomaram-virtual-ziyarat__dot" aria-hidden="true"></span>
								به‌زودی
							</span>
							<h3 class="qomaram-map-coming-soon__title">نمایش موقعیت دقیق مزار روی نقشه</h3>
							<p class="qomaram-map-coming-soon__text">
								امکان مسیریابی و مشاهدهٔ نقطهٔ دقیق مزار در آرامستان بهشت معصومه (س) به‌زودی فعال خواهد شد.
							</p>
							<?php if ( '' !== $profile['plot_number'] || '' !== $profile['row_number'] || '' !== $profile['grave_number'] ) : ?>
								<div class="qomaram-map-coming-soon__loc">
									قطعه <?php echo esc_html( '' !== $profile['plot_number'] ? $profile['plot_number'] : '—' ); ?>
									| ردیف <?php echo esc_html( '' !== $profile['row_number'] ? $profile['row_number'] : '—' ); ?>
									| قبر <?php echo esc_html( '' !== $profile['grave_number'] ? $profile['grave_number'] : '—' ); ?>
								</div>
							<?php endif; ?>
						</div>
					</div>
				</section>
			</article>
		<?php endwhile; ?>
	</div>
</main>
<?php
get_footer();
