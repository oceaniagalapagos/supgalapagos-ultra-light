<?php
/**
 * Title: Tour Card
 * Slug: galapagos-ultra-light/tour-card
 * Categories: galapagos-ultra-light, products
 * Keywords: tour, card, product
 * Description: Tarjeta de tour con imagen, título y descripción
 * Viewport Width: 400
 */
?>
<!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|40","right":"var:preset|spacing|40","bottom":"var:preset|spacing|40","left":"var:preset|spacing|40"}},"color":{"background":"var(--sg-stone-50)"},"border":{"radius":"2px"},"boxShadow":"0 4px 18px rgba(0,0,0,0.10)"},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="background-color: var(--sg-stone-50); border-radius: 2px; box-shadow: 0 4px 18px rgba(0,0,0,0.10);">
    <!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
    <figure class="wp-block-image size-large">
        <img src="" alt="<?php echo esc_attr__( 'Tour image', 'galapagos-ultra-light' ); ?>" />
    </figure>
    <!-- /wp:image -->
    <!-- wp:heading {"level":3} -->
    <h3 class="wp-block-heading">
        <?php echo esc_html__( 'Nombre del Tour', 'galapagos-ultra-light' ); ?>
    </h3>
    <!-- /wp:heading -->
    <!-- wp:paragraph -->
    <p><?php echo esc_html__( 'Descripción breve del tour y lo que incluye la experiencia.', 'galapagos-ultra-light' ); ?></p>
    <!-- /wp:paragraph -->
    <!-- wp:paragraph {"fontSize":"large"} -->
    <p class="has-large-font-size"><strong>$999</strong></p>
    <!-- /wp:paragraph -->
    <!-- wp:buttons -->
    <div class="wp-block-buttons">
        <!-- wp:button {"backgroundColor":"primary","textColor":"base"} -->
        <div class="wp-block-button">
            <a class="wp-block-button__link has-base-color has-primary-background-color has-text-color has-background wp-element-button">
                <?php echo esc_html__( 'Ver Detalles', 'galapagos-ultra-light' ); ?>
            </a>
        </div>
        <!-- /wp:button -->
    </div>
    <!-- /wp:buttons -->
</div>
<!-- /wp:group -->
