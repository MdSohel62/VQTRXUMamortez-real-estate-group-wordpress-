<?php
/**
 * Footer Template  File
 *
 * @package AMORTEZ
 * @author  tp
 * @version 1.0
 */

$options = amortez_WSH()->option();
$allowed_html = wp_kses_allowed_html( 'post' );
?>


 
<div  class="main-footer widget">
   <div class="container">
            <div class="row">
              <?php dynamic_sidebar( 'footer-sidebar' ); ?>
            </div>
        </div>
</div>   
    <!--End footer area-->