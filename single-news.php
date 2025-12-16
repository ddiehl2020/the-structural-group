<?php
/**
 *
 * Template Name: News
 *
 * The template for the News pages.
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
		$categories = get_the_terms( $post->ID , 'news_categories' );
		$headline = get_field('headline');
		$copy = get_field('copy');
		$full_article_url = get_field('full_article_url');
	?>
	
	<section class="section section--banner">
		<div class="section__wrapper section__wrapper--banner">
			<div class="module module--fullscreen">
				<div class="banner-module__wrapper">
					<div class="content content--flex-space-between content--flex-align-items-center">
						<h1 class="banner-module__headline">
							<div class="eyebrow eyebrow--reverse">
								<?php foreach ( $categories as $category ): ?><span><?php echo $category->name; ?></span><?php endforeach; ?>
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
							<?php if( $full_article_url ): ?>
								<div class="btn__group">
									<a class="btn" href="<?php echo $full_article_url; ?>" target="_blank"><span>Read full article</span></a>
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