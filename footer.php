<?php
/**
 * The template for displaying the footer.
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package the_structural_group
 */

?>

<?php
	$footer = get_field('footer','options');
	$footer_logo = get_field('logo','options');
	// $callout = $footer['callout'];
	// $callout_button = $callout['button'];
	$social_media = $footer['social_media'];
?>

<footer class="footer">
    <div class="footer__wrapper">
        <div class="footer__row">
            <div class="footer__col footer__col--logo">
				<a class="footer__logo" href="/">
					<img class="footer__logo__img" src="<?php echo esc_url( $footer_logo['url'] ); ?>" alt="<?php echo esc_attr( $footer_logo['alt'] ); ?>"/>
					<span class="accessibility">Home</span>
				</a>
			</div>
            <div class="footer__col footer__col--contact">
				<div class="footer__content">
					<h3 class="footer__headline">Reach Out</h3>
					<?php echo $footer['contact']; ?>
				</div>
				<div class="footer__content footer__content--mobile">
					<h3 class="footer__headline">Connect</h3>
					<nav class="social-menu">
						<ul class="social-menu__list">
							<?php foreach( $social_media as $social_media_item ) { ?>
								<?php $network = $social_media_item['network']; ?>
								<li class="social-menu__item">
									<a class="social-menu__btn" href="<?php echo $social_media_item['url']; ?>" target="_blank" rel="noopener">
										<span class="accessibility"><?php echo $network['label']; ?></span>
										<?php echo $network['label']; ?>
									</a>
								</li>
							<?php } ?>
						</ul>
					</nav>
				</div>
            </div>
            <div class="footer__col footer__col--social">
				<div class="footer__content">
					<h3 class="footer__headline">Stay Informed</h3>
                    <?php echo do_shortcode($footer['newsletter_signup']); ?>
                </div>
				<div class="footer__content footer__content--desktop">
					<h3 class="footer__headline">Connect</h3>
					<nav class="social-menu">
						<ul class="social-menu__list">
							<?php foreach( $social_media as $social_media_item ) { ?>
								<?php $network = $social_media_item['network']; ?>
								<li class="social-menu__item">
									<a class="social-menu__btn" href="<?php echo $social_media_item['url']; ?>" target="_blank" rel="noopener">
										<span class="accessibility"><?php echo $network['label']; ?></span>
										<?php echo $network['label']; ?>
									</a>
								</li>
							<?php } ?>
						</ul>
					</nav>
				</div>
            </div>
			<div class="footer__copyright">
				<?php echo $footer['copyright']; ?>
			</div>
        </div>
    </div>
</footer>

<script>
	$(function(){
		var currentTime = new Date();
		var currentYear = currentTime.getFullYear();
		var copyright = $('.footer .year').html(currentYear);
	});
</script>

<?php wp_footer(); ?>

</body>
</html>