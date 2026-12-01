
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

        <head>
            <meta charset="<?php bloginfo('charset'); ?>">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">

            <title><?php bloginfo('name'); ?></title>


            <?php wp_head(); ?>
        </head>

            <body <?php body_class(); ?>>


            
             <div class="container">
               
                <header class="site-header">


                   <h1><a href="<?php echo home_url(); ?>"><?php bloginfo('name'); ?></a></h1>
                    <?php echo get_theme_mod('post_blog_custom_name', 'test'); ?>


                 <div class="header-menu-search">

                <nav class="site_nav">
                    <?php
                    $args = array(
                        'theme_location' => 'primary'
                    );

                    wp_nav_menu($args);
                    ?>
                </nav>

                <div class="hd-search">
                    <?php get_search_form(); ?>
                </div>

            </div>

                </header>

      
