<?php
	$eyebrow = get_sub_field('eyebrow');
	$args = array(
		'post_type' => 'case-studies',
		'posts_per_page' => -1,
		'paged' => get_query_var( 'paged' ),
		'orderby' => 'date',
		'order' => 'DESC'
	);
	$case_studies = new WP_Query( $args );
?>

<section class="section section--case-studies">
    <div class="section__wrapper section__wrapper--case-studies">
        <div class="module module--texture module--texture-halfscreen">
			<div class="case-studies-module__wrapper">
				<div class="content">
					<?php if( $eyebrow ): ?>
						<h3 class="eyebrow"><?php echo $eyebrow; ?></h3>
					<?php endif; ?>
					<div class="grid">
						<?php if( $case_studies->have_posts() ): ?>
							<?php while( $case_studies->have_posts() ): $case_studies->the_post(); ?>
								<?php
									$headline = get_field('headline');
								?>
								<a class="case-studies-module__item" href="<?php the_permalink(); ?>">
									<div class="case-studies-module__item-content">
										<div class="case-studies-module__item-title"><?php echo $headline; ?></div>
										<div class="case-studies-module__item-type">Case Study</div>
									</div>
									<div class="case-studies-module__item-image">
										<div class="full-bg">
											<img src="<?php echo the_post_thumbnail_url('full'); ?>" alt="<?php echo get_post_meta( get_post_thumbnail_id(), '_wp_attachment_image_alt', true ); ?>"/>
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
