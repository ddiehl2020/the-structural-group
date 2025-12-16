<?php
	$eyebrow = get_sub_field('eyebrow');
	$items = get_sub_field('items');
?>

<section class="section section--accordion">
    <div class="section__wrapper section__wrapper--accordion">
        <div class="module module--fullscreen module--texture">
			<div class="accordion-module__wrapper">
				<div class="content">
					<?php if( $eyebrow ): ?>
						<h3 class="eyebrow"><?php echo $eyebrow; ?></h3>
					<?php endif; ?>
					<?php if( $items ): ?>
						<div class="grid grid--fullscreen">
							<?php foreach( $items as $item ): ?>
								<div class="accordion-module__item">
									<div class="accordion-module__item-header">
										<div class="accordion-module__item-title"><?php echo $item['title']; ?></div>
										<div class="accordion-module__item-subtitle"><?php echo $item['subtitle']; ?></div>
									</div>
									<div class="accordion-module__item-content">
										<div class="accordion-module__item-copy"><?php echo $item['copy']; ?></div>
									</div>
									<a class="accordion-module__item-btn" href="#toggle-item">More<span></span></a>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
        </div>
    </div>
</section>
