<?php
	$eyebrow = get_sub_field('eyebrow');
	$items = get_sub_field('items');
?>

<section class="section section--highlight">
    <div class="section__wrapper section__wrapper--highlight">
        <div class="module module--fullscreen module--texture">
			<div class="highlight-module__wrapper">
				<div class="content">
					<?php if( $eyebrow ): ?>
						<h3 class="eyebrow"><?php echo $eyebrow; ?></h3>
					<?php endif; ?>
					<?php if( $items ): ?>
						<div class="grid grid--fullscreen">
							<?php foreach( $items as $item ): ?>
								<div class="highlight-module__item">
									<div class="highlight-module__item-content">
										<div class="highlight-module__item-headline"><?php echo $item['headline']; ?></div>
										<div class="highlight-module__item-copy"><?php echo $item['copy']; ?></div>
									</div>
									<div class="highlight-module__item-image">
										<div class="full-bg">
											<img src="<?php echo $item['image']['url']; ?>" alt="<?php echo $item['image']['alt']; ?>"/>
										</div>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
        </div>
    </div>
</section>
