<?php
	$eyebrow = get_sub_field('eyebrow');
	$taxonomies = array('portfolio_categories');
	$args = array(
		'post_type' => 'portfolio',
		'posts_per_page' => -1,
		'paged' => get_query_var( 'paged' ),
		'orderby' => 'date',
		'order' => 'DESC'
	);
	$portfolio = new WP_Query( $args );
?>

<section class="section section--portfolio-grid">
    <div class="section__wrapper section__wrapper--portfolio-grid">
        <div class="module module--texture module--texture-halfscreen">
			<div class="portfolio-grid-module__wrapper">
				<div class="content">
					<?php if( $eyebrow ): ?>
						<h3 class="eyebrow"><?php echo $eyebrow; ?></h3>
					<?php endif; ?>
					<div class="grid__filter">
						<div class="grid__filter-item grid__filter-item--title">Filter By:</div>
						<?php
							foreach ($taxonomies as $taxonomy) {
    							$taxonomy_obj = get_taxonomy($taxonomy);
								$terms = get_terms(array(
									'taxonomy' => $taxonomy,				
									'parent' => 0,
									'hide_empty' => true
								));
						?>
							<?php
								foreach ($terms as $term) {
									$sub_terms = get_terms(array(
										'taxonomy' => $taxonomy,
										'parent' => $term->term_id,
										'hide_empty' => true,
									));
							?>
								<div class="grid__filter-item">
									<a data-id="<?php echo $term->slug; ?>" class="grid__filter-btn grid__filter-btn--<?php echo $term->slug; ?>" href="#<?php echo $term->slug; ?>">
										<?php echo $term->name; ?>
									</a>
									<div class="grid__sub-filter grid__sub-filter--<?php echo $term->slug; ?>">
										<div class="grid__sub-filter-item">
											<a data-id="<?php echo $term->slug; ?>" class="grid__filter-btn grid__filter-btn--current grid__filter-btn--all" href="#all">
												All
											</a>
										</div>
										<?php foreach ($sub_terms as $sub_term) { ?>
											<div class="grid__sub-filter-item">
												<a data-id="<?php echo $sub_term->slug; ?>" class="grid__filter-btn grid__filter-btn--<?php echo $sub_term->slug; ?>" href="#<?php echo $sub_term->slug; ?>">
													<?php echo $sub_term->name; ?>
												</a>
											</div>
										<?php } ?>
									</div>
								</div>
							<?php } ?>
						<?php } ?>
					</div>
					<div class="grid grid--flex-space-between">
						<?php if( $portfolio->have_posts() ): ?>
							<?php while( $portfolio->have_posts() ): $portfolio->the_post(); ?>
								<?php
									$eyebrow = get_field('eyebrow');
									$headline = get_field('headline');
									$terms = get_the_terms( $post->ID , 'portfolio_categories' );
								?>
								<a class="portfolio-grid-module__item <?php foreach ( $terms as $term ): ?> <?php echo $term->slug; ?><?php endforeach; ?>" href="<?php the_permalink(); ?>">
									<div class="portfolio-grid-module__item-content">
										<div class="portfolio-grid-module__item-title"><?php echo $headline; ?></div>
										<div class="portfolio-grid-module__item-type"><?php echo $eyebrow; ?></div>
									</div>
									<div class="portfolio-grid-module__item-image">
										<div class="full-bg">
											<img src="<?php echo the_post_thumbnail_url('large'); ?>" alt="<?php echo get_post_meta( get_post_thumbnail_id(), '_wp_attachment_image_alt', true ); ?>"/>
										</div>
									</div>
								</a>
							<?php endwhile; ?>
							<?php wp_reset_postdata(); ?>
						<?php endif; ?>
					</div>
				</div>
			</div>
        </div>
    </div>
</section>
