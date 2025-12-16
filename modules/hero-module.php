<?php $slides = get_sub_field('slides'); ?>

<section class="section section--hero">
    <div class="section__wrapper section__wrapper--hero">
        <div class="hero-module">
			<?php if( $slides ): ?>
				<div class="swiper-container hero-module__swiper">
					<div class="swiper-wrapper hero-module__swiper-wrapper">
						<?php foreach( $slides as $slide ): ?>
							<div class="swiper-slide hero-module__swiper-slide">
								<div class="hero-module__background">
									<div class="full-bg">
										<img src="<?php echo $slide['image']['url']; ?>" alt="<?php echo $slide['image']['alt']; ?>"/>
									</div>
									<div class="hero-module__content" data-swiper-parallax="-200%">
										<h1 class="hero-module__title">
											<span><?php echo $slide['title']; ?></span></h1>
										<h2 class="hero-module__details">
											<span><?php echo $slide['square_footage']; ?></span>
											<span class="hero-module__details-divider"></span>
											<span><?php echo $slide['location']; ?></span>
										</h2>
									</div>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
				<div class="hero-module__controls">
					<div class="swiper-pagination hero-module__pagination"></div>
					<div class="hero-module__counter">
						<div class="hero-module__count hero-module__count--current"></div>
						<div class="hero-module__count hero-module__count--total"></div>
					</div>
					<div class="swiper-navigation hero-module__navigation">
						<div class="swiper-button swiper-button-prev hero-module__navigation-button"></div>
						<div class="swiper-button swiper-button-next hero-module__navigation-button"></div>
					</div>
				</div>
			<?php endif; ?>
        </div>
    </div>
</section>
