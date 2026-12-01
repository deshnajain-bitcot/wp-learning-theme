<?php

get_header(); 
 
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    echo '<pre>';
    print_r($_POST);
    echo '</pre>';

}

?>
<form action="" method="post">



     <label>Name1:</label>
     <input type="text" name="name"  required value="">
  

    <label>Email:</label>
    <input type="email" name="email" required>

    <label>Subject:</label>
    <input type="text" name="subject" required>

    <label>Message:</label>
    <textarea name="message" required></textarea>

  <input type="submit" name="submitnow" value ="Save Now"/>

</form>
<?php
// get_template_part('contact-form');
             

      
				// echo '<pre>';
                // print_r($_POST);
                // echo '</pre>';

	 get_footer();

?>