<?php $pl = get_locale() == 'pl_PL'; ?>
<script type="text/javascript">
    (function($) {
        $(document).ready(function(){
            var wrapper = $('<div class="fpf-post-listing-column"></div>');
            wrapper.append( $('<div class="fpf-left-column"></div>') );
            $("#posts-filter, .subsubsub").wrapAll( wrapper );

            var fpf_message_box = '<div class="fpf-message-box">';
            fpf_message_box += '<div class="fpf-msg-header"><h3><?php _e( 'Get Flexible Product Fields PRO', 'flexible-product-fields' ); ?></h3></div>';
            fpf_message_box += '<div class="fpf-msg-content">';
            fpf_message_box += '<ul>';
            fpf_message_box += '<li><span class="dashicons dashicons-yes"></span><?php _e( 'Conditional logic for fields', 'flexible-product-fields' ); ?></li>';
            fpf_message_box += '<li><span class="dashicons dashicons-yes"></span><?php _e( 'Add price to fields', 'flexible-product-fields' ); ?></li>';
            fpf_message_box += '<li><span class="dashicons dashicons-yes"></span><?php _e( 'Field type Data', 'flexible-product-fields' ); ?></li>';
            fpf_message_box += '<li><span class="dashicons dashicons-yes"></span><?php _e( 'Field type Heading', 'flexible-product-fields' ); ?></li>';
            fpf_message_box += '<li><span class="dashicons dashicons-yes"></span><?php _e( 'Assign field groups to all products', 'flexible-product-fields' ); ?></li>';
            fpf_message_box += '<li><span class="dashicons dashicons-yes"></span><?php _e( 'Assign field groups to categories', 'flexible-product-fields' ); ?></li>';
            fpf_message_box += '</ul>';
	        <?php if ( $pl ) : ?>
	        <?php $link = 'https://www.wpdesk.pl/sklep/flexible-product-fields-pro-woocommerce/?utm_source=flexible-product-fields-settings&utm_medium=link&utm_campaign=settings-upgrade-link'; ?>
	        <?php else : ?>
	        <?php $link = 'https://www.wpdesk.net/products/flexible-product-fields-pro-woocommerce/?utm_source=flexible-product-fields-settings&utm_medium=link&utm_campaign=settings-upgrade-link'; ?>
	        <?php endif; ?>
            fpf_message_box += '<a class="button button-primary" target="blank" href="<?php echo $link;?>"><?php _e( 'Upgrade now →', 'flexible-product-fields' ); ?></a>';
            fpf_message_box += '<br/>';
            fpf_message_box += '<br/>';
            fpf_message_box += '</div>';
            var fpf_message_box2 = '<div class="fpf-message-box">';
            fpf_message_box2 += '<div class="fpf-msg-header"><h3><?php _e( 'Documentation', 'flexible-product-fields' ); ?></h3></div>';
            fpf_message_box2 += '<div class="fpf-msg-content">';
            <?php include( 'documentation-content.php' ) ?>
            fpf_message_box2 += '</div>';

            $(".fpf-post-listing-column").append( $('<div class="fpf-right-column">'+ fpf_message_box2 + '</div>') );
            <?php if ( !is_flexible_products_fields_pro_active() ) : ?>
                $(".fpf-right-column").prepend( $(fpf_message_box) );
	        <?php endif; ?>
        });

    })(jQuery);

</script>

<style type="text/css">
	#posts-filter p.search-box { display:none; }
</style>
