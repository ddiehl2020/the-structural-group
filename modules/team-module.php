<?php
	$eyebrow = get_sub_field('eyebrow');
	$items = get_sub_field('items');
?>

<section class="section section--team">
    <div class="section__wrapper section__wrapper--team">
        <div class="module">
			<div class="team-module__wrapper">
				<div class="content">
					<?php if( $eyebrow ): ?>
						<h3 class="eyebrow"><?php echo $eyebrow; ?></h3>
					<?php endif; ?>
					<?php if( $items ): ?>
						<div class="grid grid--flex-space-between">
							<?php foreach( $items as $item ): ?>
								<?php
									$link = get_permalink($item->ID);
									$name = get_field('name',$item->ID);
									$position = get_field('position',$item->ID);
									$images = get_field('images',$item->ID);
								?>
								<a class="team-module__item" href="<?php echo $link; ?>">
									<div class="team-module__item-content">
										<div class="team-module__item-name"><?php echo $name; ?></div>
										<div class="team-module__item-position"><?php echo $position; ?></div>
									</div>
									<div class="team-module__item-image">
										<div class="full-bg">
											<img src="<?php echo $images['thumbnail']['url']; ?>" alt="<?php echo $images['thumbnail']['alt']; ?>"/>
										</div>
									</div>
								</a>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
        </div>
    </div>
</section>
