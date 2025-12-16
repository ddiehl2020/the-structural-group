<?php
	$headline = get_sub_field('headline');
	$copy = get_sub_field('copy');
?>

<section class="section section--callout">
    <div class="section__wrapper section__wrapper--callout">
        <div class="module">
			<div class="callout-module__wrapper">
				<div class="content content--flex-space-between content--max-width-1480">
					<?php if( $headline ) { ?>
						<h1 class="callout-module__headline"><?php echo $headline; ?></h1>
					<?php } ?>
					<?php if( $copy ) { ?>
						<div class="callout-module__copy"><?php echo $copy; ?></div>
					<?php } ?>
				</div>
			</div>
        </div>
    </div>
</section>
