<?php
/**
 * The template for displaying 404 pages (not found).
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package the_structural_group
 */

get_header(); ?>

<?php $notfound = get_field('404','options'); ?>

<main class="main">

	<section class="section section--banner">
    <div class="section__wrapper section__wrapper--banner">
      <div class="module module--fullscreen">
				<div class="banner-module__wrapper">
					<div class="content content--flex-space-between content--flex-align-items-center">
						<?php if( $notfound ): ?>
							<h1 class="banner-module__headline"><span><?php echo $notfound['404_headline']; ?> <?php echo $notfound['404_blurb']; ?></span></h1>
						<?php endif; ?>
					</div>
				</div>
      </div>
    </div>
	</section>

</main>
    
<?php
get_footer();
