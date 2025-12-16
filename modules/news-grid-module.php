<?php
	$eyebrow = get_sub_field('eyebrow');
	$taxonomies = array('news_categories');
	foreach ($taxonomies as $tax_slug) {
		$tax_obj = get_taxonomy($tax_slug);
		$tax_name = $tax_obj->labels->name;
		$terms = get_terms($tax_slug);
	}
	$args = array(
		'post_type' => 'news',
		'posts_per_page' => -1,
		'paged' => get_query_var( 'paged' ),
		'orderby' => 'date',
		'order' => 'DESC'
	);
	$news = new WP_Query( $args );
?>

<section class="section section--news-grid">
    <div class="section__wrapper section__wrapper--news-grid">
        <div class="module module--texture module--texture-halfscreen">
			<div class="news-grid-module__wrapper">
				<div class="content">
					<?php if( $eyebrow ): ?>
						<h3 class="eyebrow"><?php echo $eyebrow; ?></h3>
					<?php endif; ?>
					<div class="grid__filter">
						<div class="grid__filter-item grid__filter-item--title">Filter By:</div>
						<div class="grid__filter-item">
							<a data-id="recent" class="grid__filter-btn grid__filter-btn--recent grid__filter-btn--current" href="#recent">
								Recent
							</a>
						</div>
						<?php foreach ($terms as $term) { ?>
							<div class="grid__filter-item">
								<a data-id="<?php echo $term->slug; ?>" class="grid__filter-btn grid__filter-btn--<?php echo $term->slug; ?>" href="#<?php echo $term->slug; ?>">
									<?php echo $term->name; ?>
								</a>
							</div>
						<?php } ?>
					</div>
					<div class="grid grid--flex-overlap">
						<?php if( $news->have_posts() ): ?>
							<?php while( $news->have_posts() ): $news->the_post(); ?>
								<?php $terms = get_the_terms( $post->ID , 'news_categories' ); ?>
								<div class="news-grid-module__item <?php foreach ( $terms as $term ): ?> <?php echo $term->slug; ?><?php endforeach; ?>">
									<a class="news-grid-module__item-btn" href="<?php the_permalink(); ?>">
										<div class="news-grid-module__item-content">
											<div class="news-grid-module__item-image">
												<div class="full-bg">
													<img src="<?php echo the_post_thumbnail_url('large'); ?>" alt="<?php echo get_post_meta( get_post_thumbnail_id(), '_wp_attachment_image_alt', true ); ?>"/>
												</div>
											</div>
											<h5 class="eyebrow eyebrow--reverse">
												<?php foreach ( $terms as $term ): ?><span><?php echo $term->name; ?></span><?php endforeach; ?>
											</h5>
											<h4 class="news-grid-module__item-title"><?php the_field('headline'); ?></h4>
											<div class="news-grid-module__item-hover">
												<div class="btn__group btn__group--right">
													<div class="btn btn--white"><span>Read more</span></div>
												</div>
											</div>
										</div>
									</a>
								</div>
							<?php endwhile; ?>
							<?php wp_reset_postdata(); ?>
						<?php endif; ?>
					</div>
				</div>
			</div>
        </div>
    </div>
</section>
