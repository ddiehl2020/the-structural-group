<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default.
 * Please note that this is the WordPress construct of pages and that
 * other 'pages' on your WordPress site will use a different template.
 *
 * @link https://codex.wordpress.org/Template_Hierarchy
 *
 * @package the_structural_group
 */



get_header(); ?>




    
<!-- =========================================================================
     Main
     ========================================================================= -->

<main class="main">
    
    <?php if( have_rows('modules')):  ?>
        <?php while ( have_rows('modules')) : the_row(); ?>

            <?php if( get_row_layout() == 'accordion_module' ):  ?>
    
                <?php include get_template_directory().'/modules/accordion-module.php'; ?>

            <?php elseif( get_row_layout() == 'awards_module' ):  ?>
    
                <?php include get_template_directory().'/modules/awards-module.php'; ?>

            <?php elseif( get_row_layout() == 'banner_module' ):  ?>
    
                <?php include get_template_directory().'/modules/banner-module.php'; ?>

            <?php elseif( get_row_layout() == 'blocks_module' ):  ?>
    
                <?php include get_template_directory().'/modules/blocks-module.php'; ?>

            <?php elseif( get_row_layout() == 'callout_module' ):  ?>
    
                <?php include get_template_directory().'/modules/callout-module.php'; ?>

            <?php elseif( get_row_layout() == 'careers_grid_module' ):  ?>

                <?php include get_template_directory().'/modules/careers-grid-module.php'; ?>

            <?php elseif( get_row_layout() == 'case_studies_grid_module' ):  ?>
    
                <?php include get_template_directory().'/modules/case-studies-grid-module.php'; ?>

            <?php elseif( get_row_layout() == 'client_module' ):  ?>
    
                <?php include get_template_directory().'/modules/client-module.php'; ?>

            <?php elseif( get_row_layout() == 'contact_module' ):  ?>
    
                <?php include get_template_directory().'/modules/contact-module.php'; ?>

            <?php elseif( get_row_layout() == 'copy_module' ):  ?>

                <?php include get_template_directory().'/modules/copy-module.php'; ?>

            <?php elseif( get_row_layout() == 'detail_module' ):  ?>
    
                <?php include get_template_directory().'/modules/detail-module.php'; ?>

            <?php elseif( get_row_layout() == 'featured_projects_module' ):  ?>
    
                <?php include get_template_directory().'/modules/featured-projects-module.php'; ?>

            <?php elseif( get_row_layout() == 'hero_module' ):  ?>
    
                <?php include get_template_directory().'/modules/hero-module.php'; ?>

            <?php elseif( get_row_layout() == 'highlight_module' ):  ?>
    
                <?php include get_template_directory().'/modules/highlight-module.php'; ?>

            <?php elseif( get_row_layout() == 'latest_news_module' ):  ?>
    
                <?php include get_template_directory().'/modules/latest-news-module.php'; ?>

            <?php elseif( get_row_layout() == 'news_grid_module' ):  ?>
    
                <?php include get_template_directory().'/modules/news-grid-module.php'; ?>

            <?php elseif( get_row_layout() == 'portfolio_grid_module' ):  ?>
    
                <?php include get_template_directory().'/modules/portfolio-grid-module.php'; ?>

            <?php elseif( get_row_layout() == 'stat_module' ):  ?>
    
                <?php include get_template_directory().'/modules/stat-module.php'; ?>

            <?php elseif( get_row_layout() == 'team_module' ):  ?>
    
                <?php include get_template_directory().'/modules/team-module.php'; ?>

            <?php elseif( get_row_layout() == 'values_module' ):  ?>
    
                <?php include get_template_directory().'/modules/values-module.php'; ?>

            <?php endif; ?>

        <?php endwhile; ?>
    <?php endif; ?>
    
</main>
    
<!-- <?php include get_template_directory().'/modules/modal-module.php'; ?> -->





<?php
get_footer();