<?php
/**
 * Plugin Name: Popular Products Block
 * Description: Display WooCommerce Popular Products
 * Version: 2.0.0
 * Author: bPlugins
 * Author URI: https://bplugins.com
 * License: GPLv3
 * License URI: https://www.gnu.org/licenses/gpl-3.0.txt
 * Text Domain: popular-products
 * 
 * @fs_free_only /vendor/freemius-lite
 */

// ABS PATH
if ( !defined( 'ABSPATH' ) ) { exit; }

// Constant
define( 'WPP_PLUGIN_VERSION', isset( $_SERVER['HTTP_HOST'] ) && ( 'localhost' === $_SERVER['HTTP_HOST'] || 'plugins.local' === $_SERVER['HTTP_HOST'] ) ? time() : '2.0.0' );
define( 'WPP_DIR_URL', plugin_dir_url( __FILE__ ) );
define( 'WPP_DIR_PATH', plugin_dir_path( __FILE__ ) );
 if ( function_exists( 'ppb_fs' ) ) {
       	register_activation_hook(__FILE__, function () {
		
		if (is_plugin_active('popular-products-block/index.php')) {
		  deactivate_plugins('popular-products-block/index.php');
		}
		if (is_plugin_active('popular-products-block-pro/index.php')) {
		  deactivate_plugins('popular-products-block-pro/index.php');
		}
	  });
    } else {
        
       if ( ! function_exists( 'ppb_fs' ) ) {
    // Create a helper function for easy SDK access.
    function ppb_fs() {
        global $ppb_fs;

        if ( ! isset( $ppb_fs ) ) {
           
							require_once dirname(__FILE__) . '/vendor/freemius-lite/start.php';
				

            $apbConfig = array(
                'id'                  => '23435',
                'slug'                => 'popular-products-block',
                'premium_slug'        => 'popular-products-block-pro',
                'type'                => 'plugin',
                'public_key'          => 'pk_58c4b78f3e4cb20be9934c9f248a4',
                'is_premium'          => false,
                'premium_suffix'      => 'Pro',
                // If your plugin is a serviceware, set this option to false.
                'has_premium_version' => true,
                'has_addons'          => false,
                'has_paid_plans'      => true,
                'is_org_compliant'    => false,
                'menu'                => array(
                    'slug'           => 'popular-products-dashboard',
                    'first-path'     => 'admin.php?page=popular-products-dashboard#/welcome',
                    'contact'        => false,
                    'support'        => false,
                ),
            ) ;
			$ppb_fs =fs_lite_dynamic_init( $apbConfig );
        }

        return $ppb_fs;
    }

    // Init Freemius.
    ppb_fs();
    // Signal that SDK was initiated.
    do_action( 'ppb_fs_loaded' );
}

	require_once WPP_DIR_PATH . 'build/render.php';
   require_once WPP_DIR_PATH . 'inc/adminMenu.php';


	

        // ... Your plugin's main file logic ...

		class WPPPlugin{
	function __construct(){
		add_action( 'init', [$this, 'onInit'] );
		add_action( 'plugins_loaded', [$this, 'pluginsLoaded'] );
		
	}

	function onInit() {
		// register_block_type( __DIR__ . "/build" ); // Register Block

		wp_set_script_translations( 'wpp-popular-products-editor-script', 'popular-products', WPP_DIR_PATH . 'languages' );
	}

	function pluginsLoaded(){
		if ( !did_action( 'woocommerce_loaded' ) ) {
			add_action( 'admin_notices', [$this, 'wooCommerceNotLoaded'] );
			return;
		}
	}

	function wooCommerceNotLoaded(){
		if ( !current_user_can( 'activate_plugins' ) ) {
			return;
		}

		$woocommerce = 'woocommerce/woocommerce.php';

		if ( $this->isPluginInstalled( $woocommerce ) ) {
			$activationUrl = wp_nonce_url( 'plugins.php?action=activate&amp;plugin='. $woocommerce .'&amp;plugin_status=all&amp;paged=1&amp;s', 'activate-plugin_'. $woocommerce );

			$message = sprintf( __( '%1$s WooCommerce Popular Products Block.%2$s requires %1$sWooCommerce%2$s plugin to be active. Please activate WooCommerce to continue.', 'popular-products' ), "<strong>", "</strong>" );

			$button_text = __( 'Activate WooCommerce', 'popular-products' );
		} else {
			$activationUrl = wp_nonce_url( self_admin_url( 'update.php?action=install-plugin&plugin=woocommerce' ), 'install-plugin_woocommerce' );

			$message = sprintf( __( '%1$s WooCommerce Popular Products Block.%2$s requires %1$sWooCommerce%2$s plugin to be installed and activated. Please install WooCommerce to continue.', 'popular-products' ), '<strong>', '</strong>' );

			$button_text = __( 'Install WooCommerce', 'popular-products' );
		}

		$button = '<p><a href="'. esc_url( $activationUrl ) . '" class="button-primary">'. esc_html( $button_text ) .'</a></p>';

		printf( '<div class="error"><p>%1$s</p>%2$s</div>', $message, $button );
	}

	function isPluginInstalled( $basename ) {
		if ( !function_exists( 'get_plugins' ) ) {
			include_once ABSPATH .'/wp-admin/includes/plugin.php';
		}

		$installedPlugins = get_plugins();

		return isset( $installedPlugins[$basename] );
	}

}
new WPPPlugin();
    }





