<?php
	$eyebrow = get_sub_field('eyebrow');
	$items = get_sub_field('items');
?>

<section class="section section--detail">
    <div class="section__wrapper section__wrapper--detail">
        <div class="module">
			<div class="detail-module__wrapper">
				<div class="content">
					<?php if( $eyebrow ): ?>
						<h3 class="eyebrow"><?php echo $eyebrow; ?></h3>
					<?php endif; ?>
					<?php if( $items ): ?>
						<div class="grid grid--flex-space-between">
							<?php foreach( $items as $item ): ?>
								<div class="detail-module__item">
									<?php if( $item['icon'] ): ?>
										<img class="detail-module__item-icon" src="<?php echo $item['icon']['url']; ?>" alt="<?php echo $item['icon']['alt']; ?>"/>
									<?php endif; ?>
									<h2 class="detail-module__item-title"><?php echo $item['title']; ?></h2>
									<div class="detail-module__item-description"><?php echo $item['description']; ?></div>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
        </div>
    </div>
</section>
