<?php
	$eyebrow = get_sub_field('eyebrow');
	$args = array(
		'post_type' => 'careers',
		'posts_per_page' => -1,
		'paged' => get_query_var( 'paged' ),
		'orderby' => 'date',
		'order' => 'DESC'
	);
	$careers = new WP_Query( $args );
?>

<section class="section section--news-grid">
    <div class="section__wrapper section__wrapper--news-grid">
        <div class="module module--texture module--texture-halfscreen">
			<div class="news-grid-module__wrapper">
				<div class="content">
					<?php if( $eyebrow ): ?>
						<h3 class="eyebrow"><?php echo $eyebrow; ?></h3>
					<?php endif; ?>
					<div class="grid grid--flex-overlap">
						<?php if( $careers->have_posts() ): ?>
							<?php while( $careers->have_posts() ): $careers->the_post(); ?>
								<div class="news-grid-module__item news-grid-module__item--sm">
									<a class="news-grid-module__item-btn" href="<?php the_permalink(); ?>">
										<div class="news-grid-module__item-content">
											<h5 class="eyebrow eyebrow--reverse">
												Careers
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
