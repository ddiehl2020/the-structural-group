<?php
/**
 *
 * Template Name: Case Studies
 *
 * The template for the Case Studies pages.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package the_structural_group
 */



get_header(); ?>




    
<!-- =========================================================================
     Main
     ========================================================================= -->

<main class="main">
	
	<?php
		$headline = get_field('headline');
		$intro = get_field('intro');
		$details = get_field('details');
	?>
	
	<section class="section section--banner">
		<div class="section__wrapper section__wrapper--banner">
			<div class="module module--fullscreen">
				<div class="banner-module__wrapper">
					<div class="content">
						<div class="banner-module__image">
							<div class="full-bg">
								<img src="<?php echo the_post_thumbnail_url('full'); ?>" alt="<?php echo get_post_meta( get_post_thumbnail_id(), '_wp_attachment_image_alt', true ); ?>"/>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	
	<section class="section section--callout">
		<div class="section__wrapper section__wrapper--callout">
			<div class="module">
				<div class="callout-module__wrapper">
					<div class="content content--max-width-1480">
						<h3 class="eyebrow eyebrow--reverse"><span>Case Study</span></h3>
						<?php if( $headline ) { ?>
							<h1 class="callout-module__headline callout-module__headline--full"><?php echo $headline; ?></h1>
						<?php } ?>
						<?php if( $intro ) { ?>
							<div class="callout-module__copy callout-module__copy--full"><?php echo $intro; ?></div>
						<?php } ?>
					</div>
				</div>
			</div>
		</div>
	</section>
	
	<?php if( $details ): ?>
		<section class="section section--highlight">
			<div class="section__wrapper section__wrapper--highlight">
				<div class="module module--fullscreen module--texture">
					<div class="highlight-module__wrapper">
						<div class="content">
							<div class="grid grid--fullscreen">
								<div class="highlight-module__item">
									<div class="highlight-module__item-content">
										<div class="swiper-container highlight-module__swiper highlight-module__swiper--copy">
											<div class="swiper-wrapper highlight-module__swiper-wrapper">
												<?php foreach( $details as $detail ): ?>
													<div class="swiper-slide highlight-module__swiper-slide">
														<div class="highlight-module__item-headline"><?php echo $detail['title']; ?></div>
														<div class="highlight-module__item-copy"><?php echo $detail['copy']; ?></div>
													</div>
												<?php endforeach; ?>
											</div>
										</div>
										<div class="highlight-module__controls">
											<div class="swiper-pagination highlight-module__pagination"></div>
											<div class="highlight-module__counter">
												<div class="highlight-module__count highlight-module__count--current"></div>
												<div class="highlight-module__count highlight-module__count--total"></div>
											</div>
											<div class="swiper-navigation highlight-module__navigation">
												<div class="swiper-button swiper-button-prev highlight-module__navigation-button"></div>
												<div class="swiper-button swiper-button-next highlight-module__navigation-button"></div>
											</div>
										</div>
									</div>
									<div class="highlight-module__item-image">
										<div class="swiper-container highlight-module__swiper highlight-module__swiper--image">
											<div class="swiper-wrapper highlight-module__swiper-wrapper">
												<?php foreach( $details as $detail ): ?>
													<div class="swiper-slide highlight-module__swiper-slide">
														<div class="full-bg">
															<img src="<?php echo $detail['image']['url']; ?>" alt="<?php echo $detail['image']['alt']; ?>"/>
														</div>
													</div>
												<?php endforeach; ?>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
	<?php endif; ?>
	
	<?php if( have_rows('blocks')):  ?>
		<section class="section section--blocks">
			<div class="section__wrapper section__wrapper--blocks">
				<div class="module">
					<div class="blocks-module__wrapper">
						<div class="content">
							<?php while ( have_rows('blocks')) : the_row(); ?>
								 <?php if( get_row_layout() == 'image_block' ):  ?>
									<?php
										$layout = get_sub_field('layout');
										$image = get_sub_field('image');
										$image_1 = get_sub_field('image_1');
										$image_2 = get_sub_field('image_2');
									?>
									<div class="block block--image block--<?php echo $layout; ?>">
										<?php if( $image ) { ?>
											<img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>"/>
										<?php } ?>
										<?php if( $image_1 ) { ?>
											<img src="<?php echo $image_1['url']; ?>" alt="<?php echo $image_1['alt']; ?>"/>
										<?php } ?>
										<?php if( $image_2 ) { ?>
											<img src="<?php echo $image_2['url']; ?>" alt="<?php echo $image_2['alt']; ?>"/>
										<?php } ?>
									</div>
								<?php elseif( get_row_layout() == 'info_block' ):  ?>
									<div class="block block--info">
										<?php
											$headline = get_sub_field('headline');
											$button = get_sub_field('button');
										?>
										<h1 class="block__headline"><?php echo $headline; ?></h1>
										<div class="btn__group btn__group--center">
											<a class="btn" href="<?php echo $button['url']; ?>" target="<?php echo $button['target'] ? $button['target'] : '_self'; ?>"><span><?php echo $button['title']; ?></span></a>
										</div>
									</div>
								<?php elseif( get_row_layout() == 'quote_block' ):  ?>
									<div class="block block--quote">
										<?php
											$quote = get_sub_field('quote');
											$name = get_sub_field('name');
											$position = get_sub_field('position');
										?>
										<?php if( $quote ) { ?>
											<div class="block__quote"><?php echo $quote; ?></div>
										<?php } ?>
										<?php if( $name ) { ?>
											<div class="block__name"><?php echo $name; ?></div>
										<?php } ?>
										<?php if( $position ) { ?>
											<div class="block__position"><?php echo $position; ?></div>
										<?php } ?>
									</div>
								<?php endif; ?>
							<?php endwhile; ?>
						</div>
					</div>
				</div>
			</div>
		</section>
    <?php endif; ?>
    
</main>





<?php
get_footer();