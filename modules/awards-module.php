<?php
	$eyebrow = get_sub_field('eyebrow');
	$items = get_sub_field('items');
?>

<section class="section section--awards">
    <div class="section__wrapper section__wrapper--awards">
        <div class="module module--texture module--texture-halfscreen">
			<div class="awards-module__wrapper">
				<div class="content">
					<?php if( $eyebrow ): ?>
						<h3 class="eyebrow"><?php echo $eyebrow; ?></h3>
					<?php endif; ?>
					<?php if( $items ): ?>
						<div class="grid">
							<?php foreach( $items as $item ): ?>
								<div class="awards-module__item">
									<div class="awards-module__item-year"><?php echo $item['year']; ?></div>
									<div class="awards-module__item-award"><?php echo $item['award']; ?></div>
									<div class="awards-module__item-project">
										<?php if( $item['link'] ): ?><a href="<?php echo $item['link']; ?>"><?php endif; ?><?php echo $item['project']; ?><?php if( $item['link'] ): ?></a><?php endif; ?>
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
