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
<!-- wp:cover {"dimRatio":50,"overlayColor":"primary","isUserOverlayColor":true,"minHeight":500,"align":"full","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull" style="min-height:500px">
    <span aria-hidden="true" class="wp-block-cover__background has-primary-background-color has-background-dim"></span>
    <div class="wp-block-cover__inner-container">
        <!-- wp:heading {"textAlign":"center","level":1,"textColor":"base","fontSize":"xx-large"} -->
        <h1 class="wp-block-heading has-text-align-center has-base-color has-text-color has-xx-large-font-size">
            <?php echo esc_html__( 'Descubre las Islas Galápagos', 'galapagos-ultra-light' ); ?>
        </h1>
        <!-- /wp:heading -->
        <!-- wp:paragraph {"align":"center","textColor":"base","fontSize":"large"} -->
        <p class="has-text-align-center has-base-color has-text-color has-large-font-size">
            <?php echo esc_html__( 'Vive la experiencia más inolvidable de tu vida', 'galapagos-ultra-light' ); ?>
        </p>
        <!-- /wp:paragraph -->
        <!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} -->
        <div class="wp-block-buttons">
            <!-- wp:button {"backgroundColor":"accent","textColor":"base"} -->
            <div class="wp-block-button">
                <a class="wp-block-button__link has-base-color has-accent-background-color has-text-color has-background wp-element-button">
                    <?php echo esc_html__( 'Reservar Ahora', 'galapagos-ultra-light' ); ?>
                </a>
            </div>
            <!-- /wp:button -->
        </div>
        <!-- /wp:buttons -->
    </div>
</div>
<!-- /wp:cover -->
