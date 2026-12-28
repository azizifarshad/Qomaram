<?php
/**
 * Plot Types (انواع قطعات) hub template.
 *
 * @package mega-mag-child
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$martyrs_total         = qomaram_count_martyrs_by_group( QOMARAM_GROUP_PLOT );
$unknown_martyrs_total = qomaram_count_martyrs_by_group( QOMARAM_GROUP_UNKNOWN );
$directory_url         = qomaram_get_martyrs_directory_url();
$unknown_dir_url       = qomaram_get_unknown_martyrs_directory_url();

$plot_cards = array(
	array(
		'featured' => true,
		'badge'    => $martyrs_total > 0 ? sprintf( '%s شهید ثبت‌شده', number_format_i18n( $martyrs_total ) ) : 'جستجوی ویژه شهدا',
		'title'    => 'قطعه شهدا',
		'desc'     => 'جستجوی شهدا بر اساس نام و نام خانوادگی، نام پدر، شماره قطعه، ردیف و شماره قبر همراه با مشاهده تصویر مزار و زندگینامه شهید.',
		'image'    => 'https://qomaram.ir/wp-content/uploads/2024/12/2134968.jpg',
		'cta'      => 'ورود و جستجو در قطعه شهدا',
		'url'      => $directory_url,
	),
	array(
		'featured' => false,
		'badge'    => $unknown_martyrs_total > 0 ? sprintf( '%s شهید گمنام', number_format_i18n( $unknown_martyrs_total ) ) : 'زیارتگاه',
		'title'    => 'قطعه شهدای گمنام',
		'desc'     => 'جستجو، مشخصات مزار و روایت‌های شهدای گمنام آرامستان بهشت معصومه (س) قم.',
		'image'    => 'https://qomaram.ir/wp-content/uploads/2024/12/2134968-1.jpg',
		'cta'      => 'مشاهده و جستجو در شهدای گمنام',
		'url'      => $unknown_dir_url,
	),
	array(
		'featured' => false,
		'badge'    => 'مفاخر و علما',
		'title'    => 'قطعه مشاهیر و علما',
		'desc'     => 'معرفی مزار علما، فرهیختگان و چهره‌های برجسته مدفون در آرامستان بهشت معصومه (س).',
		'image'    => 'https://qomaram.ir/wp-content/uploads/2024/12/%D9%85%D8%B4%D8%A7%D9%87%DB%8C%D8%B1-%D9%85%D9%88%D8%A8%D8%A7%DB%8C%D9%84.jpg',
		'cta'      => 'مشاهده بخش مشاهیر',
		'url'      => home_url( '/%d9%85%d8%b4%d8%a7%d9%87%db%8c%d8%b1/' ),
	),
	array(
		'featured' => false,
		'badge'    => 'خدمات عمومی',
		'title'    => 'قطعات عمومی و جستجوی درگذشتگان',
		'desc'     => 'جستجوی مشخصات متوفیان و نشانی دقیق قطعه، ردیف و شماره قبر از طریق سامانه قمیار.',
		'image'    => 'https://qomaram.ir/wp-content/uploads/2024/12/%D9%86%D9%82%D8%B4%D9%87-%D8%A2%D8%B1%D8%A7%D9%85%D8%B3%D8%AA%D8%A7%D9%86.jpg',
		'cta'      => 'جستجوی درگذشتگان (قمیار)',
		'url'      => 'https://my.qom.ir/service/dead',
		'external' => true,
	),
);
?>
<section class="qomaram-section qomaram-plot-types" aria-label="انواع قطعات آرامستان بهشت معصومه (س)">
	<div class="qomaram-section-header">
		<h1 class="qomaram-pill-heading">
			<span class="qomaram-pill-heading__badge">
				<span class="qomaram-pill-heading__light">انواع</span>
				<span class="qomaram-pill-heading__bold">قطعات</span>
			</span>
		</h1>
		<span class="qomaram-section-header__line" aria-hidden="true"></span>
	</div>

	<p class="qomaram-plot-types__lead">
		در این بخش می‌توانید با قطعات آرامستان بهشت معصومه (س) آشنا شوید. برای جستجو و مشاهدهٔ مشخصات شهدای مدفون در <strong>قطعه شهدا</strong>، وارد بخش اختصاصی قطعه شهدا شوید.
	</p>

	<div class="qomaram-plot-types__grid">
		<?php foreach ( $plot_cards as $card ) : ?>
			<article class="qomaram-plot-card <?php echo ! empty( $card['featured'] ) ? 'qomaram-plot-card--featured' : ''; ?>">
				<a
					class="qomaram-plot-card__media"
					href="<?php echo esc_url( $card['url'] ); ?>"
					<?php echo ! empty( $card['external'] ) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
				>
					<img src="<?php echo esc_url( $card['image'] ); ?>" alt="<?php echo esc_attr( $card['title'] ); ?>" loading="lazy" />
					<span class="qomaram-plot-card__badge"><?php echo esc_html( $card['badge'] ); ?></span>
				</a>

				<div class="qomaram-plot-card__body">
					<h2 class="qomaram-plot-card__title">
						<a
							href="<?php echo esc_url( $card['url'] ); ?>"
							<?php echo ! empty( $card['external'] ) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
						>
							<?php echo esc_html( $card['title'] ); ?>
						</a>
					</h2>
					<p class="qomaram-plot-card__desc"><?php echo esc_html( $card['desc'] ); ?></p>
					<div class="qomaram-plot-card__footer">
						<a
							class="qomaram-btn <?php echo ! empty( $card['featured'] ) ? 'qomaram-btn--primary' : 'qomaram-btn--outline'; ?>"
							href="<?php echo esc_url( $card['url'] ); ?>"
							<?php echo ! empty( $card['external'] ) ? 'target="_blank" rel="noopener noreferrer"' : ''; ?>
						>
							<?php echo esc_html( $card['cta'] ); ?>
						</a>
					</div>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
</section>
