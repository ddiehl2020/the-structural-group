<?php
/**
 *
 * Template Name: Careers
 *
 * The template for the Careers pages.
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
		$copy = get_field('copy');
		$button = get_field('button');
	?>
	
	<section class="section section--banner">
		<div class="section__wrapper section__wrapper--banner">
			<div class="module module--fullscreen">
				<div class="banner-module__wrapper">
					<div class="content content--flex-space-between content--flex-align-items-center">
						<h1 class="banner-module__headline">
							<div class="eyebrow eyebrow--reverse">
								Careers
							</div>
							<span><?php echo $headline; ?></span>
						</h1>
					</div>
				</div>
			</div>
		</div>
	</section>
	
	<section class="section section--news">
		<div class="section__wrapper section__wrapper--news">
			<div class="module module--fullscreen">
				<div class="news-module__wrapper">
					<div class="content content--flex-align-items-center">
						<div class="news-module__copy">
							<div><?php echo $copy; ?></div>
							<?php if( $button ): ?>
								<div class="btn__group">
									<a class="btn" href="<?php echo $button['url']; ?>"><span><?php echo $button['title']; ?></span></a>
								</div>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

</main>





<?php
get_footer();