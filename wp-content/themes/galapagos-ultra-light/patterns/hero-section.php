<?php
/**
 * Title: Hero Section
 * Slug: galapagos-ultra-light/hero
 * Categories: galapagos-ultra-light, featured, banner
 * Keywords: hero, banner, cover
 * Description: Sección hero con título, descripción y botón CTA
 * Viewport Width: 1200
 */
?>
<!-- wp:cover {"dimRatio":35,"overlayColor":"black","isUserOverlayColor":true,"minHeight":500,"align":"full","style":{"color":{"background":"rgba(0,0,0,0.35)"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull" style="min-height:500px; background-color: rgba(0,0,0,0.35);">
    <span aria-hidden="true" class="wp-block-cover__background" style="background-color: rgba(0,0,0,0.35);"></span>
    <div class="wp-block-cover__inner-container">
        <!-- wp:heading {"textAlign":"center","level":1,"textColor":"white","fontSize":"xx-large","style":{"typography":{"fontFamily":"var(--font-display)","fontWeight":"700"}}} -->
        <h1 class="wp-block-heading has-text-align-center has-white-color has-text-color has-xx-large-font-size" style="font-family: var(--font-display); font-weight: 700;">
            <?php echo esc_html__( 'Descubre las Islas Galápagos', 'galapagos-ultra-light' ); ?>
        </h1>
        <!-- /wp:heading -->
        <!-- wp:paragraph {"align":"center","textColor":"white","fontSize":"large"} -->
        <p class="has-text-align-center has-white-color has-text-color has-large-font-size">
            <?php echo esc_html__( 'Vive la experiencia más inolvidable de tu vida', 'galapagos-ultra-light' ); ?>
        </p>
        <!-- /wp:paragraph -->
        <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
        <div class="wp-block-buttons">
            <!-- wp:button {"backgroundColor":"blue","textColor":"white"} -->
            <div class="wp-block-button">
                <a class="wp-block-button__link has-white-color has-blue-background-color has-text-color has-background wp-element-button" style="background-color: var(--sg-blue); color: var(--sg-white); font-weight: 700; text-transform: uppercase;">
                    <?php echo esc_html__( 'Reservar Ahora', 'galapagos-ultra-light' ); ?>
                </a>
            </div>
            <!-- /wp:button -->
        </div>
        <!-- /wp:buttons -->
    </div>
</div>
<!-- /wp:cover -->
