<?php
/**
 *
 * Template Name: Portfolio
 *
 * The template for the Portfolio pages.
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
		$eyebrow = get_field('eyebrow');
		$headline = get_field('headline');
		$intro = get_field('intro');
		$details = get_field('details');
		$case_study = get_field('case_study');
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
						<?php if( $eyebrow ) { ?>
							<h3 class="eyebrow eyebrow--reverse"><span><?php echo $eyebrow; ?></span></h3>
						<?php } ?>
						<?php if( $headline ) { ?>
							<h1 class="callout-module__headline callout-module__headline--full"><?php echo $headline; ?></h1>
						<?php } ?>
						<div class="callout-module__row">
							<div class="callout-module__col">
								<?php if( $details ): ?>
									<div class="bio-module__details">
										<?php foreach( $details as $detail ): ?>
											<div class="bio-module__details-item">
												<div class="bio-module__details-item-title"><?php echo $detail['title']; ?></div>
												<div class="bio-module__details-item-description"><?php echo $detail['description']; ?></div>
											</div>
										<?php endforeach; ?>
									</div>
								<?php endif; ?>
							</div>
							<div class="callout-module__col">
								<?php if( $intro ) { ?>
									<div class="callout-module__copy callout-module__copy--full"><?php echo $intro; ?></div>
								<?php } ?>
								<?php if( $case_study ): ?>
									<div class="btn__group">
										<a class="btn" href="<?php echo $case_study; ?>"><span>View the Case Study</span></a>
									</div>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	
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
										<?php if( $layout == 'split' ) { ?>
											<?php if( $image_1 ) { ?>
												<img src="<?php echo $image_1['url']; ?>" alt="<?php echo $image_1['alt']; ?>"/>
											<?php } ?>
											<?php if( $image_2 ) { ?>
												<img src="<?php echo $image_2['url']; ?>" alt="<?php echo $image_2['alt']; ?>"/>
											<?php } ?>
										<?php } else { ?>
											<?php if( $image ) { ?>
												<img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>"/>
											<?php } ?>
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
								<?php elseif( get_row_layout() == 'more_projects_block' ):  ?>
									<div class="block block--more-projects">
										<?php
											$postlist_args = array(
											  'post_type'       => 'portfolio',
											  'posts_per_page'  => -1,
											  'orderby'         => 'menu_order',
											  'order'           => 'ASC'
											); 

											$postlist = get_posts( $postlist_args );
											$ids = array();
											foreach ($postlist as $thepost) {
											  $ids[] = $thepost->ID;
											}     

											$thisindex = array_search($post->ID, $ids);

											if (sizeof($ids)-1 == $thisindex) {
												$nextid = $ids[0];   
											} else {
												$nextid = $ids[$thisindex+1];    
											}

											if ($thisindex == 0) {
												$previd = $ids[sizeof($ids)-1];    
											} else {
												$previd = $ids[$thisindex-1];
											}
										?>
										<a class="more-projects__btn more-projects__btn--previous" href="<?php the_permalink($previd); ?>">
											<span class="more-projects__btn-icon">Previous Project</span>
											<span class="more-projects__btn-title"><?php the_field('headline', $previd); ?></span>
										</a>
										<a class="more-projects__btn more-projects__btn--next" href="<?php the_permalink($nextid); ?>">
											<span class="more-projects__btn-icon">Next Project</span>
											<span class="more-projects__btn-title"><?php the_field('headline', $nextid); ?></span>
										</a>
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