<?php
	$information = get_sub_field('information');
	$information_items = $information['items'];
	$form = get_sub_field('form');
?>

<section class="section section--contact">
    <div class="section__wrapper section__wrapper--contact">
        <div class="module">
			<div class="contact-module__wrapper">
				<div class="content content--flex-space-between content--max-width-1480">
					<div class="grid grid--flex-space-between">
						<div class="contact-module__col">
							<?php foreach( $information_items as $item ): ?>
								<div class="contact-module__item">
									<div class="contact-module__item-content">
										<h3 class="eyebrow"><?php echo $item['eyebrow']; ?></h3>
										<div class="contact-module__item-copy"><?php echo $item['copy']; ?></div>
									</div>
								</div>
							<?php endforeach; ?>
						</div>
						<div class="contact-module__col">
							<?php if( $form ): ?>
								<div class="contact-module__item">
									<div class="contact-module__item-content">
										<h3 class="eyebrow"><?php echo $item['eyebrow']; ?></h3>
										<div class="contact-module__item-copy"><?php echo do_shortcode($form['form_shortcode']); ?></div>
									</div>
								</div>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
        </div>
    </div>
</section>
