<?php
	$eyebrow = get_sub_field('eyebrow');
	$items = get_sub_field('items');
?>

<section class="section section--client">
    <div class="section__wrapper section__wrapper--client">
        <div class="module">
			<div class="client-module__wrapper">
				<div class="content">
					<?php if( $eyebrow ): ?>
						<h3 class="eyebrow"><?php echo $eyebrow; ?></h3>
					<?php endif; ?>
					<?php if( $items ): ?>
						<div class="grid grid--flex-center">
							<?php foreach( $items as $item ): ?>
								<div class="client-module__item">
									<h2 class="client-module__item-title"><?php echo $item['title']; ?></h2>
								</div>
							<?php endforeach; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
        </div>
    </div>
</section>
