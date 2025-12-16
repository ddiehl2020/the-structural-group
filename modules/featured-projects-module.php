<?php
	$eyebrow = get_sub_field('eyebrow');
	$slides = get_sub_field('slides');
?>

<section class="section section--featured-projects">
	<div class="section__wrapper section__wrapper--featured-projects">
		<div class="module module--fullscreen module--texture">
			<div class="featured-projects-module__wrapper">
				<div class="content">
					<?php if( $eyebrow ): ?>
						<h3 class="eyebrow"><?php echo $eyebrow; ?></h3>
					<?php endif; ?>
					<div class="grid grid--fullscreen">
						<?php if( $slides ): ?>
							<div class="featured-projects-module__item">
								<div class="featured-projects-module__item-content">
									<div class="swiper-container featured-projects-module__swiper featured-projects-module__swiper--copy">
										<div class="swiper-wrapper featured-projects-module__swiper-wrapper">
											<?php foreach( $slides as $slide ): ?>
												<div class="swiper-slide featured-projects-module__swiper-slide">
													<?php if( $slide['title'] ): ?>
														<h3 class="featured-projects-module__item-title"><?php echo $slide['title']; ?></h3>
													<?php endif; ?>
													<?php if( $slide['type'] ): ?>
														<h4 class="featured-projects-module__item-type"><?php echo $slide['type']; ?></h4>
													<?php endif; ?>
													<?php if( $slide['location'] ): ?>
														<h5 class="featured-projects-module__item-location"><?php echo $slide['location']; ?></h5>
													<?php endif; ?>
													<?php if( $slide['square_footage'] ): ?>
														<h5 class="featured-projects-module__item-location"><?php echo $slide['square_footage']; ?> SF</h5>
													<?php endif; ?>
													<?php if( $slide['link'] ): ?>
														<div class="btn__group btn__group--right">
															<a class="btn" href="<?php echo $slide['link']; ?>"><span>View project</span></a>
														</div>
													<?php endif; ?>
												</div>
											<?php endforeach; ?>
										</div>
									</div>
									<div class="featured-projects-module__controls">
										<div class="swiper-pagination featured-projects-module__pagination"></div>
										<div class="featured-projects-module__counter">
											<div class="featured-projects-module__count featured-projects-module__count--current"></div>
											<div class="featured-projects-module__count featured-projects-module__count--total"></div>
										</div>
										<div class="swiper-navigation featured-projects-module__navigation">
											<div class="swiper-button swiper-button-prev featured-projects-module__navigation-button"></div>
											<div class="swiper-button swiper-button-next featured-projects-module__navigation-button"></div>
										</div>
									</div>
								</div>
								<div class="featured-projects-module__item-image">
									<div class="swiper-container featured-projects-module__swiper featured-projects-module__swiper--image">
										<div class="swiper-wrapper featured-projects-module__swiper-wrapper">
											<?php foreach( $slides as $slide ): ?>
												<div class="swiper-slide featured-projects-module__swiper-slide">
													<div class="full-bg">
														<img src="<?php echo $slide['image']['url']; ?>" alt="<?php echo $slide['image']['alt']; ?>"/>
													</div>
												</div>
											<?php endforeach; ?>
										</div>
									</div>
								</div>
							</div>
						<?php endif; ?>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="btn__group btn__group--center">
		<a class="btn" href="/portfolio"><span>Explore our projects</span></a>
	</div>
</section>
