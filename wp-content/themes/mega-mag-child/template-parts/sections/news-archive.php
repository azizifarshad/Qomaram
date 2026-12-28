<?php
/**
 * Custom Latest News archive & keyword search template (/blog/, ID = 204).
 *
 * @package mega-mag-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$title_light = isset( $args['title_light'] ) && '' !== trim( $args['title_light'] ) ? $args['title_light'] : 'آخرین';
$title_bold  = isset( $args['title_bold'] ) && '' !== trim( $args['title_bold'] ) ? $args['title_bold'] : 'مطالب';
$search_term = isset( $_GET['n_q'] ) ? sanitize_text_field( wp_unslash( $_GET['n_q'] ) ) : '';
$paged       = isset( $_GET['n_page'] ) ? max( 1, absint( $_GET['n_page'] ) ) : 1;
$archive_url = get_permalink() ? get_permalink() : qomaram_get_news_archive_url();
$news_query  = qomaram_query_news_archive( $search_term, $paged, 9 );
?>
<section class="qomaram-section qomaram-directory qomaram-news-archive" aria-label="آرشیو آخرین مطالب و اخبار">
	<nav class="qomaram-breadcrumb" aria-label="مسیر صفحه">
		<a href="<?php echo esc_url( home_url( '/' ) ); ?>">خانه</a>
		<span aria-hidden="true">/</span>
		<span><?php echo esc_html( trim( $title_light . ' ' . $title_bold ) ); ?></span>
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

	<form class="qomaram-search-box qomaram-news-search-box" method="get" action="<?php echo esc_url( $archive_url ); ?>">
		<div class="qomaram-search-box__head">
			<h2 class="qomaram-search-box__title">جستجو در آخرین مطالب و اخبار سازمان</h2>
			<span class="qomaram-search-box__count">
				<?php echo esc_html( sprintf( '%s مطلب یافت شد', number_format_i18n( $news_query->found_posts ) ) ); ?>
			</span>
		</div>

		<div class="qomaram-news-search-box__row">
			<div class="qomaram-field">
				<label for="qomaram-n-q">عبارت جستجو (تیتر یا متن خبر)</label>
				<input id="qomaram-n-q" type="text" name="n_q" value="<?php echo esc_attr( $search_term ); ?>" placeholder="مثلاً: مرمت قبور، عوارضی یا بهشت معصومه..." />
			</div>
			<div class="qomaram-search-box__actions">
				<button type="submit" class="qomaram-btn qomaram-btn--primary">جستجو</button>
				<?php if ( '' !== trim( $search_term ) ) : ?>
					<a href="<?php echo esc_url( $archive_url ); ?>" class="qomaram-btn qomaram-btn--outline">پاک‌کردن</a>
				<?php endif; ?>
			</div>
		</div>
	</form>

	<?php if ( $news_query->have_posts() ) : ?>
		<div class="qomaram-directory__grid qomaram-news-archive__grid">
			<?php
			while ( $news_query->have_posts() ) :
				$news_query->the_post();
				$item = qomaram_get_news_item_data( get_the_ID() );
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
			<?php endwhile; ?>
		</div>

		<?php
		if ( $news_query->max_num_pages > 1 ) :
			$add_args   = '' !== trim( $search_term ) ? array( 'n_q' => $search_term ) : array();
			$pagination = paginate_links(
				array(
					'base'      => esc_url_raw( add_query_arg( 'n_page', '%#%', $archive_url ) ),
					'format'    => '',
					'current'   => $paged,
					'total'     => $news_query->max_num_pages,
					'add_args'  => $add_args,
					'prev_text' => 'قبلی',
					'next_text' => 'بعدی',
					'type'      => 'list',
				)
			);
			if ( $pagination ) :
				?>
				<nav class="qomaram-pagination" aria-label="صفحه‌بندی آخرین مطالب">
					<?php echo wp_kses_post( $pagination ); ?>
				</nav>
			<?php endif; ?>
		<?php endif; ?>
		<?php wp_reset_postdata(); ?>
	<?php else : ?>
		<div class="qomaram-martyrs__empty">
			<div class="qomaram-martyrs__empty-icon" aria-hidden="true">❖</div>
			<h2 class="qomaram-martyrs__empty-title">مطلبی مطابق جستجوی شما یافت نشد</h2>
			<p class="qomaram-martyrs__empty-desc">
				لطفاً عبارت جستجو را تغییر دهید یا برای دیدن همه مطالب فیلتر را پاک کنید.
			</p>
			<?php if ( '' !== trim( $search_term ) ) : ?>
				<a href="<?php echo esc_url( $archive_url ); ?>" class="qomaram-btn qomaram-btn--outline">نمایش همه مطالب</a>
			<?php endif; ?>
		</div>
	<?php endif; ?>
</section>
