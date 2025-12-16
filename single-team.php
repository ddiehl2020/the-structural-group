<?php
/**
 *
 * Template Name: Team
 *
 * The template for the Team pages.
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
		$name = get_field('name');
		$position = get_field('position');
		$copy = get_field('copy');
		$details = get_field('details');
		$images = get_field('images');
	?>

	<section class="section section--team">
		<div class="section__wrapper section__wrapper--bio">
			<div class="module module--halfscreen">
				<div class="team-module__wrapper">
					<div class="content">
						<!--
						<?php if( $eyebrow ): ?>
							<h3 class="eyebrow"><?php echo $eyebrow; ?></h3>
						<?php endif; ?>
						-->
						<div class="grid">
							<div class="bio-module__item-image">
								<div class="full-bg">
									<img src="<?php echo $images['main']['url']; ?>" alt="<?php echo $images['main']['alt']; ?>"/>
								</div>
							</div>
							<div class="bio-module__item-content">
								<div class="bio-module__name"><?php echo $name; ?></div>
								<div class="bio-module__position"><?php echo $position; ?></div>
								<div class="bio-module__copy"><?php echo $copy; ?></div>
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