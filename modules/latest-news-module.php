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
		'posts_per_page' => 7,
		'paged' => get_query_var( 'paged' ),
		'orderby' => 'date',
		'order' => 'DESC'
	);
	$news = new WP_Query( $args );
?>

<section class="section section--news-grid">
    <div class="section__wrapper section__wrapper--news-grid section__wrapper--latest-news-grid">
        <div class="module">
			<div class="news-grid-module__wrapper">
				<div class="content">
					<?php if( $eyebrow ): ?>
						<h3 class="eyebrow"><?php echo $eyebrow; ?></h3>
					<?php endif; ?>
					<div class="grid">
						<div class="news-grid-module__list">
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
							<div class="news-grid-module__item news-grid-module__item--more-news">
								<div class="btn__group btn__group--center">
									<a class="btn" href="/news"><span>More news</span></a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
        </div>
    </div>
</section>
