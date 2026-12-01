
<?php

function learningWordPress() {

    wp_enqueue_style('style', get_stylesheet_uri());

}

add_action('wp_enqueue_scripts', 'learningWordPress');




// get top ancestor
function get_top_ancestor_id() {
   global $post;

    if ($post->post_parent) {
        $ancestors = get_post_ancestors($post->ID);
        return end($ancestors);

    }

    return $post->ID;
}

// Does page have children?
function has_children() {
	
	global $post;
	
	$pages = get_pages('child_of=' . $post->ID);
	return count($pages);
	
}

// Customize excerpt word count length
function custom_excerpt_length() {
	return 30;
}

add_filter('excerpt_length', 'custom_excerpt_length');


//theme setup
function learningWordPress_setup()
{
       //Navigation menus
        register_nav_menus(array( 
        'primary' => __('Primary Menu'),
        'footer'  => __('Footer Menu'),

         ));

        //add_featured_image support
        add_theme_support('post-thumbnails');
        add_image_size('small-thumbnail', 200, 150, true);
	    add_image_size('banner-image', 1500, 700, true);

        add_theme_support('post-formats', array(
        'aside',
        'gallery',
        'link'
    ));

}

add_action('after_setup_theme','learningWordPress_setup');


// Register Widget Area
function learningwordpress_widgets() {

    register_sidebar(array(
        'name'          => 'Sidebar',
        'id'            => 'sidebar1',
    
    ));
      register_sidebar(array(
        'name'          => 'Footer1',
        'id'            => 'footer1',
    
    ));
      register_sidebar(array(
        'name'          => 'Footer2',
        'id'            => 'footer2',
    
    ));
      register_sidebar(array(
        'name'          => 'Footer3',
        'id'            => 'footer3',
    
    ));
      register_sidebar(array(
        'name'          => 'Footer4',
        'id'            => 'footer4',
    
    ));


}

add_action('widgets_init', 'learningwordpress_widgets');


// Color Picker 
function learningWordPress_customize_register($wp_customize)
{
    // Add a new section 
    $wp_customize->add_section('custom_link_section', array(
        'title'    => 'Standard Colors',
        'priority' => 201,
    ));

    // Add setting for link
    $wp_customize->add_setting('custom_link_color', array(
        'default'           => '#4f70b1',
        'sanitize_callback' => 'sanitize_hex_color',
    ));

    // Add color picker control for link
    $wp_customize->add_control(
        new WP_Customize_Color_Control(
            $wp_customize,
            'custom_link_color',
            array(
                'label'   => 'Link Color',
                'section' => 'custom_link_section',
            )
        )
    );

        // Add setting for button
        $wp_customize->add_setting('custom_button_color', array(
            'default'           => '#4f70b1',
            'sanitize_callback' => 'sanitize_hex_color',
        ));

        // Add color picker control for button
        $wp_customize->add_control(
            new WP_Customize_Color_Control(
                $wp_customize,
                'custom_button_color',
                array(
                    'label'   => 'Button Color',
                    'section' => 'custom_link_section',
                )
            )
        );

        // Add setting for text
        $wp_customize->add_setting('custom_text_color', array(
            'default'           => '#4f70b1',
            'sanitize_callback' => 'sanitize_hex_color',
        ));

        // Add color picker control for text
        $wp_customize->add_control(
            new WP_Customize_Color_Control(
                $wp_customize,
                'custom_text_color',
                array(
                    'label'   => 'Text Color',
                    'section' => 'custom_link_section',
                )
            )
        );
        // Add setting for text
        $wp_customize->add_setting('post_blog_custom_name', array(
            'default'           => '',
            'sanitize_callback' => 'sanitize_text_field',
        ));

        // Add color picker control for text
        $wp_customize->add_control( 
            new WP_Customize_Control( $wp_customize, 'post_blog_custom_name', array(
                'label'       => esc_html__( 'Custom Blog name after Original Blog name', 'twentytwelve-child' ),
                'settings'    => 'post_blog_custom_name',
                'section' => 'custom_link_section',
                'type'        => 'text'
            ) ) 
        );

         $wp_customize->add_setting('custom_page_color', array(
            'default'           => '#e6e9f0',
            'sanitize_callback' => 'sanitize_hex_color',
        ));

        // Add color picker control for text
        $wp_customize->add_control( 
            new WP_Customize_Control( $wp_customize, 'custom_page_color', array(
                'label'       => esc_html__( 'Page theme options', 'twentytwelve-child' ),
                'settings'    => 'custom_page_color',
                'section' => 'custom_link_section',
                'type'        => 'radio',
                'choices'   => array(
                    '#ffffff' => 'White',
                    '#b4b1b1' =>'grey'
                )
            ) ) 
        );


        

}

add_action('customize_register', 'learningWordPress_customize_register');

//CSS 
function learningWordPress_custom_css()
{
    $custom_page_color=get_theme_mod('custom_page_color',  '#b4b1b1');
    $link_color = get_theme_mod('custom_link_color', '#4f70b1');
     $button_color = get_theme_mod('custom_button_color', '#4f70b1');
       $text_color = get_theme_mod('custom_text_color', '#4f70b1');

    ?>

    <style>
        a {
            color: <?php echo esc_attr($link_color); ?>;
        }
        button,input[type="submit"],.button {
            background-color: <?php echo esc_attr($button_color); ?>;
        }
        body {
        color: <?php echo esc_attr($text_color); ?>;
        background-color: <?php echo esc_attr($custom_page_color); ?>;
    }
    </style>


  
    <?php
}

add_action('wp_head', 'learningWordPress_custom_css');

//footer callback

function learningWordPress_customize_callback($wp_customize)
{
    // Footer Section
    $wp_customize->add_section('custom_footer_section', array(
        'title'    => 'Custom Footer',
        'priority' => 30,
    ));

    // Footer Heading Setting
    $wp_customize->add_setting('footer_heading', array(
    'default' => 'Welcome to Our Website',
    'sanitize_callback' => 'sanitize_text_field',
   ));

   // Footer Heading Control
    $wp_customize->add_control('footer_heading', array(
    'label'    => 'Footer Heading',
    'section'  => 'custom_footer_section',
    'type'     => 'text',
    ));


    // Footer Paragraph Setting
    $wp_customize->add_setting('footer_paragraph', array(
    'default' => 'This is our custom footer description.',
    'sanitize_callback' => 'sanitize_textarea_field',
    ));

        // Footer Paragraph Control
        $wp_customize->add_control('footer_paragraph', array(
        'label'   => 'Footer Paragraph',
        'section' => 'custom_footer_section',
        'type'    => 'textarea',
       ));

    // Footer Image Setting
    $wp_customize->add_setting('footer_image', array(
    'default' => '',
    'sanitize_callback' => 'esc_url_raw',
    ));

     // Footer Image Control
        $wp_customize->add_control(
        new WP_Customize_Image_Control(
         $wp_customize,
        'footer_image',
         array(
            'label'   => 'Footer Image',
            'section' => 'custom_footer_section',
        )
    )
);


}

add_action('customize_register', 'learningWordPress_customize_callback');