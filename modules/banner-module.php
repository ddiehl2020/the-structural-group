<?php
	$image = get_sub_field('image');
	$headline = get_sub_field('headline');
?>

<section class="section section--banner">
    <div class="section__wrapper section__wrapper--banner">
        <div class="module module--fullscreen">
			<div class="banner-module__wrapper">
				<div class="content content--flex-space-between content--flex-align-items-center">
					<?php if( $image ): ?>
						<div class="banner-module__image">
							<div class="full-bg">
								<img src="<?php echo $image['url']; ?>" alt="<?php echo $image['alt']; ?>"/>
							</div>
						</div>
					<?php endif; ?>
					<?php if( $headline ): ?>
						<h1 class="banner-module__headline"><span><?php echo $headline; ?></span></h1>
					<?php endif; ?>
				</div>
			</div>
        </div>
    </div>
</section>
