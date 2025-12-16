<?php
/**
 * The header for our theme.
 *
 * This is the template that displays all of the <head> section and everything up until <div id="content">
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package the_structural_group
 */

?><!DOCTYPE html>
<!--[if IE 9]>          <html class="no-js ie9 oldie" lang="en"> <![endif]-->
<!--[if gt IE 9]><!-->  <html class="no-js" lang="en">       <!--<![endif]-->
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo( 'charset' ); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, minimal-ui, maximum-scale=5.0">
    <link rel="profile" href="http://gmpg.org/xfn/11">
    <link rel="pingback" href="<?php bloginfo( 'pingback_url' ); ?>">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>





<!-- =========================================================================
     Header
     ========================================================================= -->

<?php
	$classes = get_body_class();
	if( have_rows('modules') ):
		while ( have_rows('modules') ) : the_row();
			if( get_row_layout() == 'hero_module'):
				$header_style = 'header--alt';
			endif;
			break;
		endwhile;
		while ( have_rows('modules') ) : the_row();
		endwhile;
	endif;
?>

<header class="header <?php echo $header_style; ?>">
    
    <div class="header__wrapper">


        <!-- Logo
             ========================================================================= -->

        <?php $header_logo = get_field('logo','options'); ?>
        <?php if( $header_logo ): ?>
            <a class="header-logo" href="/">
                <img class="header-logo__img" src="<?php echo esc_url( $header_logo['url'] ); ?>" alt="<?php echo esc_attr( $header_logo['alt'] ); ?>"/>
                <span class="accessibility">Home</span>
            </a>
        <?php endif; ?>


		<!-- Main Menu
			 ========================================================================= -->

		<nav class="main-menu">
			<?php 
				wp_nav_menu( array(
					'theme_location' => 'main-menu',
					'container' => 'div',
					'container_class' => 'main-menu__wrapper',
					'menu_class' => 'main-menu__list',
					'menu_id' => 'main-menu__list',
					'fallback_cb' => 'false',
					'walker' => new main_menu_walker()
				));
			?>
			<div class="main-menu__contact">
				<h3 class="main-menu__contact-headline">Reach Out</h3>
				<?php $footer = get_field('footer','options'); ?>
				<?php if( $footer ): ?>
					<?php echo $footer['contact']; ?>
				<?php endif; ?>
				<?php if( have_rows('footer','options') ): ?>
					<h3 class="main-menu__contact-headline">Connect</h3>
					<?php while ( have_rows('footer','options') ) : the_row(); ?>
						<?php if( have_rows('social_media','options') ): ?>
							<nav class="main-menu__contact-social-menu">
								<ul class="main-menu__contact-social-menu-list">
									<?php while ( have_rows('social_media','options') ) : the_row(); ?>
										<?php $network = get_sub_field('network'); ?>
										<li class="main-menu__contact-social-menu-item">
											<a class="main-menu__contact-social-menu-btn" href="<?php echo the_sub_field('url'); ?>" target="_blank" rel="noopener">
												<span class="accessibility"><?php echo $network['label']; ?></span>
												<?php echo $network['label']; ?>
											</a>
										</li>
									<?php endwhile; ?>
								</ul>
							</nav>
						<?php endif; ?>
					<?php endwhile; ?>
				<?php endif; ?>
			</div>
		</nav>


        <!-- Main Menu Toggle
             ========================================================================= -->

        <a class="main-menu__toggle-btn" href="javascript:;"><span class="accessibility">Menu</span></a>

    </div>

</header>



