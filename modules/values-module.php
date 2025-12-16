<?php
	$eyebrow = get_sub_field('eyebrow');
	$items = get_sub_field('items');
?>

<section class="section section--values">
    <div class="section__wrapper section__wrapper--values">
        <div class="module module--fullscreen">
			<div class="values-module__wrapper">
				<div class="content">
					<?php if( $eyebrow ): ?>
						<h3 class="eyebrow"><?php echo $eyebrow; ?></h3>
					<?php endif; ?>
					<?php if( $items ): ?>
						<div class="grid">
							<div class="swiper-container values-module__swiper">
								<div class="swiper-wrapper values-module__swiper-wrapper">
									<?php foreach( $items as $item ): ?>
										<div class="swiper-slide values-module__swiper-slide">
											<div class="values-module__copy"><?php echo $item['copy']; ?></div>
										</div>
									<?php endforeach; ?>
								</div>
							</div>
							<div class="values-module__controls">
								<div class="swiper-pagination values-module__pagination"></div>
								<div class="values-module__counter">
									<div class="values-module__count values-module__count--current"></div>
									<div class="values-module__count values-module__count--total"></div>
								</div>
								<div class="swiper-navigation values-module__navigation">
									<div class="swiper-button swiper-button-prev values-module__navigation-button"></div>
									<div class="swiper-button swiper-button-next values-module__navigation-button"></div>
								</div>
							</div>
						</div>
					<?php endif; ?>
				</div>
			</div>
        </div>
    </div>
</section>
