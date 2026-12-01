          <div class="custom-footer">
          <div class="footer-image">
            <img src="<?php echo esc_url(get_theme_mod('footer_image')); ?>" alt="">
           </div>
           <div class="footer-content">
            <h2>
                <?php echo esc_html(get_theme_mod('footer_heading')); ?>
            </h2>

            <p>
                <?php echo esc_html(get_theme_mod('footer_paragraph')); ?>
            </p>
          </div>
          </div>
     
     <footer class="site-footer">

         <nav class="site_nav">

                <?php

                $args=array(
                'theme_location'=>'footer'
                );
                ?>                  
              <?php wp_nav_menu($args); ?> 
              </nav>
                
              <p><?php bloginfo('name'); ?>
              &copy; 
            <?php  echo date('Y');  ?> </p>


              <div class="footer-widgets clearfix">
              
              <?php if (is_active_sidebar('footer1')) : ?>
                
                <div class="footer-widget-area">
                  <?php dynamic_sidebar('footer1'); ?>
                </div>

              <?php endif; ?>
              
              <?php if (is_active_sidebar('footer2')) : ?>
                
                <div class="footer-widget-area">
                  <?php dynamic_sidebar('footer2'); ?>
                </div>

              <?php endif; ?>
              
              <?php if (is_active_sidebar('footer3')) : ?>
                
                <div class="footer-widget-area">
                  <?php dynamic_sidebar('footer3'); ?>
                </div>

              <?php endif; ?>
              
              <?php if (is_active_sidebar('footer4')) : ?>
                
                <div class="footer-widget-area">
                  <?php dynamic_sidebar('footer4'); ?>
                </div>

              <?php endif; ?>
              
            </div>
      </footer>
   
    </div>
  <?php wp_footer(); ?>
</body>
</html>