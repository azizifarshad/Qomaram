<?php
/**
 * Single Qom Cemetery / Organization Introduction Template (`qomaram_org`).
 *
 * Mirrors single-qomaram_martyr.php structure: breadcrumb, hero card with specs & photo,
 * full informational body, highlight chips, and location map block.
 *
 * @package mega-mag-child
 */

get_header();

$directory_url = function_exists( 'qomaram_get_org_directory_url' ) ? qomaram_get_org_directory_url() : home_url( '/cemeteries/' );
?>
<main class="main-wrapper">
	<div class="content-wrapper">
		<?php
		while ( have_posts() ) :
			the_post();
			$profile = qomaram_get_org_profile_data( get_the_ID() );
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'qomaram-section qomaram-martyr-profile' ); ?>>
				<nav class="qomaram-breadcrumb" aria-label="مسیر صفحه">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">خانه</a>
					<span aria-hidden="true">/</span>
					<a href="<?php echo esc_url( $directory_url ); ?>">معرفی آرامستان‌های قم</a>
					<span aria-hidden="true">/</span>
					<span><?php echo esc_html( $profile['title'] ); ?></span>
				</nav>

				<div class="qomaram-martyr-profile__hero">
					<div class="qomaram-martyr-profile__grave">
						<img src="<?php echo esc_url( $profile['main_image_url'] ); ?>" alt="<?php echo esc_attr( $profile['title'] ); ?>" />
						<?php if ( '' !== $profile['org_type'] ) : ?>
							<span class="qomaram-martyr-card__media-tag"><?php echo esc_html( $profile['org_type'] ); ?></span>
						<?php endif; ?>
					</div>

					<div class="qomaram-martyr-profile__info">
						<span class="qomaram-martyr-profile__eyebrow">سازمان آرامستان‌های بهشت معصومه (س) شهرداری قم</span>
						<h1 class="qomaram-martyr-profile__title"><?php echo esc_html( $profile['title'] ); ?></h1>

						<dl class="qomaram-martyr-profile__specs">
							<div>
								<dt>نوع / جایگاه</dt>
								<dd><?php echo esc_html( '' !== $profile['org_type'] ? $profile['org_type'] : 'آرامستان / واحد سازمانی' ); ?></dd>
							</div>
							<div>
								<dt>تلفن تماس / پاسخگویی</dt>
								<dd><?php echo esc_html( '' !== $profile['phone'] ? $profile['phone'] : 'ثبت نشده' ); ?></dd>
							</div>
							<div class="qomaram-martyr-profile__spec-wide">
								<dt>ساعات بازدید و پذیرش</dt>
								<dd><?php echo esc_html( '' !== $profile['visiting_hours'] ? $profile['visiting_hours'] : 'همه‌روزه' ); ?></dd>
							</div>
							<div class="qomaram-martyr-profile__spec-wide">
								<dt>نشانی / موقعیت مکانی</dt>
								<dd><?php echo esc_html( '' !== $profile['address'] ? $profile['address'] : 'استان قم' ); ?></dd>
							</div>
						</dl>

						<?php if ( ! empty( $profile['highlights'] ) ) : ?>
							<div class="qomaram-org-profile__highlights">
								<?php foreach ( $profile['highlights'] as $chip ) : ?>
									<span class="qomaram-org-profile__chip"><?php echo esc_html( $chip ); ?></span>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>

						<div class="qomaram-martyr-profile__actions">
							<a class="qomaram-btn qomaram-btn--outline" href="<?php echo esc_url( $directory_url ); ?>">
								بازگشت به فهرست آرامستان‌های قم
							</a>
						</div>
					</div>
				</div>

				<section class="qomaram-martyr-profile__bio" aria-label="معرفی و اطلاعات کامل">
					<div class="qomaram-section-header">
						<h2 class="qomaram-pill-heading">
							<span class="qomaram-pill-heading__badge">
								<span class="qomaram-pill-heading__light">معرفی و</span>
								<span class="qomaram-pill-heading__bold">اطلاعات کامل</span>
							</span>
						</h2>
						<span class="qomaram-section-header__line" aria-hidden="true"></span>
					</div>

					<div class="qomaram-martyr-profile__bio-card">
						<?php
						$raw_content = trim( get_the_content() );
						if ( '' !== $raw_content ) {
							the_content();
						} elseif ( '' !== $profile['excerpt'] ) {
							echo '<p>' . esc_html( $profile['excerpt'] ) . '</p>';
						} else {
							echo '<p class="qomaram-martyr-profile__bio-empty">اطلاعات تکمیلی این آرامستان در حال به‌روزرسانی است.</p>';
						}
						?>
					</div>
				</section>

				<section class="qomaram-martyr-profile__map-section" aria-label="موقعیت مکانی روی نقشه">
					<div class="qomaram-section-header">
						<h2 class="qomaram-pill-heading">
							<span class="qomaram-pill-heading__badge">
								<span class="qomaram-pill-heading__light">موقعیت</span>
								<span class="qomaram-pill-heading__bold">روی نقشه</span>
							</span>
						</h2>
						<span class="qomaram-section-header__line" aria-hidden="true"></span>
					</div>

					<div class="qomaram-map-coming-soon">
						<img class="qomaram-map-coming-soon__bg" src="<?php echo esc_url( $profile['map_image_url'] ); ?>" alt="<?php echo esc_attr( 'نقشه موقعیت ' . $profile['title'] ); ?>" />
						<div class="qomaram-map-coming-soon__veil" aria-hidden="true"></div>
						<div class="qomaram-map-coming-soon__overlay">
							<?php if ( '' !== trim( $profile['map_url'] ) ) : ?>
								<span class="qomaram-virtual-ziyarat__badge">
									<span class="qomaram-virtual-ziyarat__dot" aria-hidden="true"></span>
									نقشه فعال
								</span>
								<h3 class="qomaram-map-coming-soon__title">مسیریابی و مشاهده موقعیت</h3>
								<p class="qomaram-map-coming-soon__text">
									<?php echo esc_html( '' !== $profile['address'] ? $profile['address'] : 'مشاهده موقعیت دقیق روی نقشه آنلاین' ); ?>
								</p>
								<a class="qomaram-btn qomaram-btn--primary" href="<?php echo esc_url( $profile['map_url'] ); ?>" target="_blank" rel="noopener noreferrer">
									مشاهده و مسیریابی روی نقشه
								</a>
							<?php else : ?>
								<span class="qomaram-virtual-ziyarat__badge">
									<span class="qomaram-virtual-ziyarat__dot" aria-hidden="true"></span>
									به‌زودی
								</span>
								<h3 class="qomaram-map-coming-soon__title">نمایش تعاملی موقعیت روی نقشه</h3>
								<p class="qomaram-map-coming-soon__text">
									نقشه تعاملی و مسیریابی هوشمند برای این آرامستان به‌زودی فعال خواهد شد.
								</p>
								<?php if ( '' !== $profile['address'] ) : ?>
									<div class="qomaram-map-coming-soon__loc"><?php echo esc_html( $profile['address'] ); ?></div>
								<?php endif; ?>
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
