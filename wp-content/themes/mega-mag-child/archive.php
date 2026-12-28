<?php
/**
 * Custom WordPress Archive Template for Categories, Tags, Date/Author, and `qomaram_news`.
 *
 * Uses the unified Qomaram full-color 3-column grid and Jalali dates instead of the
 * broken parent archive grid layout.
 *
 * @package mega-mag-child
 */

get_header();

$archive_title = 'آرشیو مطالب';
if ( is_category() || is_tag() || is_tax() ) {
	$archive_title = single_term_title( '', false );
} elseif ( is_post_type_archive() ) {
	$archive_title = post_type_archive_title( '', false );
} elseif ( is_date() ) {
	$archive_title = get_the_archive_title();
}

global $wp_query;
$blog_archive_url = function_exists( 'qomaram_get_news_archive_url' ) ? qomaram_get_news_archive_url() : home_url( '/blog/' );
?>
<main class="main-wrapper">
	<div class="content-wrapper">
		<section class="qomaram-section qomaram-directory qomaram-news-archive qomaram-term-archive" aria-label="<?php echo esc_attr( $archive_title ); ?>">
			<nav class="qomaram-breadcrumb" aria-label="مسیر صفحه">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">خانه</a>
				<span aria-hidden="true">/</span>
				<a href="<?php echo esc_url( $blog_archive_url ); ?>">آخرین مطالب</a>
				<span aria-hidden="true">/</span>
				<span><?php echo esc_html( wp_strip_all_tags( $archive_title ) ); ?></span>
			</nav>

			<div class="qomaram-section-header">
				<h1 class="qomaram-pill-heading">
					<span class="qomaram-pill-heading__badge">
						<span class="qomaram-pill-heading__light">بایگانی:</span>
						<span class="qomaram-pill-heading__bold"><?php echo esc_html( wp_strip_all_tags( $archive_title ) ); ?></span>
					</span>
				</h1>
				<span class="qomaram-section-header__line" aria-hidden="true"></span>
				<span class="qomaram-search-box__count">
					<?php echo esc_html( sprintf( '%s مطلب', number_format_i18n( $wp_query->found_posts ) ) ); ?>
				</span>
			</div>

			<?php if ( have_posts() ) : ?>
				<div class="qomaram-directory__grid qomaram-news-archive__grid">
					<?php
					while ( have_posts() ) :
						the_post();
						if ( QOMARAM_NEWS_CPT === get_post_type() ) {
							qomaram_render_news_archive_card( qomaram_get_news_item_data( get_the_ID() ) );
						} else {
							qomaram_render_news_archive_card(
								array(
									'title'         => get_the_title(),
									'permalink'     => get_permalink(),
									'thumb_url'     => get_the_post_thumbnail_url( get_the_ID(), 'medium_large' ) ? get_the_post_thumbnail_url( get_the_ID(), 'medium_large' ) : QOMARAM_DEFAULT_NEWS_IMAGE,
									'excerpt'       => wp_trim_words( wp_strip_all_tags( get_the_excerpt() ), 22, '...' ),
									'source_url'    => '',
									'source_name'   => '',
									'card_href'     => get_permalink(),
									'card_external' => false,
									'date'          => function_exists( 'qomaram_format_jalali_date' ) ? qomaram_format_jalali_date( get_the_ID() ) : get_the_date(),
								)
							);
						}
					endwhile;
					?>
				</div>

				<?php if ( $wp_query->max_num_pages > 1 ) : ?>
					<nav class="qomaram-pagination" aria-label="صفحه‌بندی آرشیو">
						<?php
						echo wp_kses_post(
							paginate_links(
								array(
									'prev_text' => 'قبلی',
									'next_text' => 'بعدی',
									'type'      => 'list',
								)
							)
						);
						?>
					</nav>
				<?php endif; ?>
			<?php else : ?>
				<div class="qomaram-martyrs__empty">
					<div class="qomaram-martyrs__empty-icon" aria-hidden="true">❖</div>
					<h2 class="qomaram-martyrs__empty-title">مطلبی در این بخش ثبت نشده است</h2>
					<p class="qomaram-martyrs__empty-desc">برای مشاهدهٔ همهٔ اخبار و مطالب به آرشیو کامل مراجعه کنید.</p>
					<a href="<?php echo esc_url( $blog_archive_url ); ?>" class="qomaram-btn qomaram-btn--outline">مشاهده همه مطالب</a>
				</div>
			<?php endif; ?>
		</section>
	</div>
</main>
<?php
get_footer();
