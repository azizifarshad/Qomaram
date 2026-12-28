<?php
/**
 * Single Latest News Template (/news/<slug>/).
 *
 * Displays news photo, title, publish date, source badge & CTA button,
 * full news article content, and a prominent Source Link card.
 *
 * @package mega-mag-child
 */

get_header();

$archive_url = function_exists( 'qomaram_get_news_archive_url' ) ? qomaram_get_news_archive_url() : home_url( '/blog/' );
?>
<main class="main-wrapper">
	<div class="content-wrapper">
		<?php
		while ( have_posts() ) :
			the_post();
			$item = qomaram_get_news_item_data( get_the_ID() );
			?>
			<article id="post-<?php the_ID(); ?>" <?php post_class( 'qomaram-section qomaram-news-single' ); ?>>
				<nav class="qomaram-breadcrumb" aria-label="مسیر صفحه">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>">خانه</a>
					<span aria-hidden="true">/</span>
					<a href="<?php echo esc_url( $archive_url ); ?>">آخرین مطالب</a>
					<span aria-hidden="true">/</span>
					<span><?php echo esc_html( $item['title'] ); ?></span>
				</nav>

				<header class="qomaram-news-single__hero">
					<div class="qomaram-news-single__media">
						<img src="<?php echo esc_url( $item['image_url'] ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" />
					</div>

					<div class="qomaram-news-single__info">
						<span class="qomaram-martyr-profile__eyebrow">آخرین مطالب و اخبار سازمان</span>
						<h1 class="qomaram-news-single__title"><?php echo esc_html( $item['title'] ); ?></h1>

						<div class="qomaram-news-single__meta-row">
							<span class="qomaram-news-single__meta-chip">
								<strong>تاریخ انتشار:</strong>
								<?php echo esc_html( $item['date'] ); ?>
							</span>
							<?php if ( '' !== $item['source_name'] ) : ?>
								<span class="qomaram-news-single__meta-chip">
									<strong>منبع:</strong>
									<?php echo esc_html( $item['source_name'] ); ?>
								</span>
							<?php endif; ?>
							<span class="qomaram-news-single__meta-chip">
								<strong>بازدید:</strong>
								<?php echo esc_html( (string) $item['views'] ); ?>
							</span>
							<?php
							$categories = get_the_category();
							if ( ! empty( $categories ) ) :
								$cat_links = array();
								foreach ( $categories as $cat ) {
									$cat_links[] = '<a href="' . esc_url( get_category_link( $cat->term_id ) ) . '">' . esc_html( $cat->name ) . '</a>';
								}
								?>
								<span class="qomaram-news-single__meta-chip">
									<strong>دسته:</strong>
									<?php echo wp_kses_post( implode( '، ', $cat_links ) ); ?>
								</span>
							<?php endif; ?>
						</div>

						<?php if ( '' !== $item['excerpt'] ) : ?>
							<p class="qomaram-news-single__lead"><?php echo esc_html( $item['excerpt'] ); ?></p>
						<?php endif; ?>

						<div class="qomaram-news-single__actions">
							<?php if ( '' !== $item['source_url'] ) : ?>
								<a class="qomaram-btn qomaram-btn--primary" href="<?php echo esc_url( $item['source_url'] ); ?>" target="_blank" rel="noopener noreferrer">
									مشاهده صفحه خبر در لینک منبع ↗
								</a>
							<?php endif; ?>
							<a class="qomaram-btn qomaram-btn--outline" href="<?php echo esc_url( $archive_url ); ?>">
								بازگشت به آخرین مطالب
							</a>
						</div>
					</div>
				</header>

				<section class="qomaram-news-single__article" aria-label="متن کامل خبر">
					<div class="qomaram-section-header">
						<h2 class="qomaram-pill-heading">
							<span class="qomaram-pill-heading__badge">
								<span class="qomaram-pill-heading__light">مشروح</span>
								<span class="qomaram-pill-heading__bold">خبر</span>
							</span>
						</h2>
						<span class="qomaram-section-header__line" aria-hidden="true"></span>
					</div>

					<div class="qomaram-martyr-profile__bio-card qomaram-news-single__body">
						<?php
						$raw_content = trim( get_the_content() );
						if ( '' !== $raw_content ) {
							the_content();
						} elseif ( '' !== $item['excerpt'] ) {
							echo '<p>' . esc_html( $item['excerpt'] ) . '</p>';
						} else {
							echo '<p class="qomaram-martyr-profile__bio-empty">برای مشاهدهٔ متن کامل، از دکمهٔ لینک منبع استفاده کنید.</p>';
						}
						?>
					</div>
					<?php
					$tags = get_the_tags();
					if ( ! empty( $tags ) && ! is_wp_error( $tags ) ) :
						?>
						<div class="qomaram-news-single__tags" aria-label="برچسب‌ها">
							<span class="qomaram-news-single__tags-label">برچسب‌ها:</span>
							<?php foreach ( $tags as $tag ) : ?>
								<a class="qomaram-news-single__tag-pill" href="<?php echo esc_url( get_tag_link( $tag->term_id ) ); ?>">
									#<?php echo esc_html( $tag->name ); ?>
								</a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</section>

				<?php if ( '' !== $item['source_url'] ) : ?>
					<aside class="qomaram-news-single__source-box" aria-label="اطلاعات لینک منبع خبر">
						<div>
							<h3 class="qomaram-news-single__source-title">
								منبع خبر<?php echo '' !== $item['source_name'] ? ' (' . esc_html( $item['source_name'] ) . ')' : ''; ?>
							</h3>
							<a class="qomaram-news-single__source-url" href="<?php echo esc_url( $item['source_url'] ); ?>" target="_blank" rel="noopener noreferrer" dir="ltr">
								<?php echo esc_html( $item['source_url'] ); ?>
							</a>
						</div>
						<a class="qomaram-btn qomaram-btn--primary" href="<?php echo esc_url( $item['source_url'] ); ?>" target="_blank" rel="noopener noreferrer">
							باز کردن صفحه منبع ↗
						</a>
					</aside>
				<?php endif; ?>
			</article>
		<?php endwhile; ?>
	</div>
</main>
<?php
get_footer();
