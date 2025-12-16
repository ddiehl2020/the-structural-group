<?php
	$eyebrow = get_sub_field('eyebrow');
	$items = get_sub_field('items');
	$button = get_sub_field('button');
?>

<section class="section section--stat">
    <div class="section__wrapper section__wrapper--stat">
        <div class="module module--has-bg">
			<div class="stat-module__wrapper">
				<div class="content content--has-bg">
					<?php if( $eyebrow ): ?>
						<h3 class="eyebrow"><?php echo $eyebrow; ?></h3>
					<?php endif; ?>
					<?php if( $items ): ?>
						<div class="grid grid--flex-space-between grid--has-bg">
							<?php foreach( $items as $item ): ?>
								<div class="stat-module__item">
									<div class="stat-module__item-title"><?php echo $item['title']; ?></div>
									<div class="stat-module__item-subtitle"><?php echo $item['subtitle']; ?></div>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
					<?php if( $button ): ?>
						<div class="btn__group btn__group--center">
							<a class="btn" href="<?php echo $button['url']; ?>" target="<?php echo $button['target'] ? $button['target'] : '_self'; ?>"><span><?php echo $button['title']; ?></span></a>
						</div>
					<?php endif; ?>
				</div>
			</div>
        </div>
    </div>
</section>
