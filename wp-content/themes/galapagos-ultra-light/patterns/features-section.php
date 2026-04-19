<?php
/**
 * Title: Features Section
 * Slug: galapagos-ultra-light/features
 * Categories: galapagos-ultra-light, featured
 * Keywords: features, benefits, why-us
 * Description: Sección con características o beneficios en columnas
 * Viewport Width: 1200
 */
?>
<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|50","bottom":"var:preset|spacing|50"}},"color":{"background":"var(--sg-stone-50)"}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group" style="background-color: var(--sg-stone-50); padding-top:var(--wp--preset--spacing--50);padding-bottom:var(--wp--preset--spacing--50)">
    <!-- wp:heading {"textAlign":"center","fontSize":"x-large"} -->
    <h2 class="wp-block-heading has-text-align-center has-x-large-font-size">
        <?php echo esc_html__( '¿Por qué elegir nuestros tours?', 'galapagos-ultra-light' ); ?>
    </h2>
    <!-- /wp:heading -->
    <!-- wp:columns {"align":"wide"} -->
    <div class="wp-block-columns alignwide">
        <!-- wp:column -->
        <div class="wp-block-column">
            <!-- wp:heading {"level":3,"textColor":"primary"} -->
            <h3 class="wp-block-heading has-primary-color has-text-color">
                <?php echo esc_html__( 'Guías Expertos', 'galapagos-ultra-light' ); ?>
            </h3>
            <!-- /wp:heading -->
            <!-- wp:paragraph -->
            <p><?php echo esc_html__( 'Naturalistas certificados con años de experiencia en las islas.', 'galapagos-ultra-light' ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:column -->
        <!-- wp:column -->
        <div class="wp-block-column">
            <!-- wp:heading {"level":3,"textColor":"primary"} -->
            <h3 class="wp-block-heading has-primary-color has-text-color">
                <?php echo esc_html__( 'Grupos Pequeños', 'galapagos-ultra-light' ); ?>
            </h3>
            <!-- /wp:heading -->
            <!-- wp:paragraph -->
            <p><?php echo esc_html__( 'Máximo 15 personas por grupo para una experiencia personalizada.', 'galapagos-ultra-light' ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:column -->
        <!-- wp:column -->
        <div class="wp-block-column">
            <!-- wp:heading {"level":3,"textColor":"primary"} -->
            <h3 class="wp-block-heading has-primary-color has-text-color">
                <?php echo esc_html__( 'Sostenibilidad', 'galapagos-ultra-light' ); ?>
            </h3>
            <!-- /wp:heading -->
            <!-- wp:paragraph -->
            <p><?php echo esc_html__( 'Comprometidos con la conservación del ecosistema único de Galápagos.', 'galapagos-ultra-light' ); ?></p>
            <!-- /wp:paragraph -->
        </div>
        <!-- /wp:column -->
    </div>
    <!-- /wp:columns -->
</div>
<!-- /wp:group -->
