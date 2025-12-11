<?php
// /**
//  * Twenty Twenty-Four functions and definitions
//  *
//  * @link https://developer.wordpress.org/themes/basics/theme-functions/
//  *
//  * @package Twenty Twenty-Four
//  * @since Twenty Twenty-Four 1.0
//  */

// /**
//  * Register block styles.
//  */

// if ( ! function_exists( 'twentytwentyfour_block_styles' ) ) :
// 	/**
// 	 * Register custom block styles
// 	 *
// 	 * @since Twenty Twenty-Four 1.0
// 	 * @return void
// 	 */
// 	function twentytwentyfour_block_styles() {

// 		register_block_style(
// 			'core/details',
// 			array(
// 				'name'         => 'arrow-icon-details',
// 				'label'        => __( 'Arrow icon', 'twentytwentyfour' ),
// 				/*
// 				 * Styles for the custom Arrow icon style of the Details block
// 				 */
// 				'inline_style' => '
// 				.is-style-arrow-icon-details {
// 					padding-top: var(--wp--preset--spacing--10);
// 					padding-bottom: var(--wp--preset--spacing--10);
// 				}

// 				.is-style-arrow-icon-details summary {
// 					list-style-type: "\2193\00a0\00a0\00a0";
// 				}

// 				.is-style-arrow-icon-details[open]>summary {
// 					list-style-type: "\2192\00a0\00a0\00a0";
// 				}',
// 			)
// 		);
// 		register_block_style(
// 			'core/post-terms',
// 			array(
// 				'name'         => 'pill',
// 				'label'        => __( 'Pill', 'twentytwentyfour' ),
// 				/*
// 				 * Styles variation for post terms
// 				 * https://github.com/WordPress/gutenberg/issues/24956
// 				 */
// 				'inline_style' => '
// 				.is-style-pill a,
// 				.is-style-pill span:not([class], [data-rich-text-placeholder]) {
// 					display: inline-block;
// 					background-color: var(--wp--preset--color--base-2);
// 					padding: 0.375rem 0.875rem;
// 					border-radius: var(--wp--preset--spacing--20);
// 				}

// 				.is-style-pill a:hover {
// 					background-color: var(--wp--preset--color--contrast-3);
// 				}',
// 			)
// 		);
// 		register_block_style(
// 			'core/list',
// 			array(
// 				'name'         => 'checkmark-list',
// 				'label'        => __( 'Checkmark', 'twentytwentyfour' ),
// 				/*
// 				 * Styles for the custom checkmark list block style
// 				 * https://github.com/WordPress/gutenberg/issues/51480
// 				 */
// 				'inline_style' => '
// 				ul.is-style-checkmark-list {
// 					list-style-type: "\2713";
// 				}

// 				ul.is-style-checkmark-list li {
// 					padding-inline-start: 1ch;
// 				}',
// 			)
// 		);
// 		register_block_style(
// 			'core/navigation-link',
// 			array(
// 				'name'         => 'arrow-link',
// 				'label'        => __( 'With arrow', 'twentytwentyfour' ),
// 				/*
// 				 * Styles for the custom arrow nav link block style
// 				 */
// 				'inline_style' => '
// 				.is-style-arrow-link .wp-block-navigation-item__label:after {
// 					content: "\2197";
// 					padding-inline-start: 0.25rem;
// 					vertical-align: middle;
// 					text-decoration: none;
// 					display: inline-block;
// 				}',
// 			)
// 		);
// 		register_block_style(
// 			'core/heading',
// 			array(
// 				'name'         => 'asterisk',
// 				'label'        => __( 'With asterisk', 'twentytwentyfour' ),
// 				'inline_style' => "
// 				.is-style-asterisk:before {
// 					content: '';
// 					width: 1.5rem;
// 					height: 3rem;
// 					background: var(--wp--preset--color--contrast-2, currentColor);
// 					clip-path: path('M11.93.684v8.039l5.633-5.633 1.216 1.23-5.66 5.66h8.04v1.737H13.2l5.701 5.701-1.23 1.23-5.742-5.742V21h-1.737v-8.094l-5.77 5.77-1.23-1.217 5.743-5.742H.842V9.98h8.162l-5.701-5.7 1.23-1.231 5.66 5.66V.684h1.737Z');
// 					display: block;
// 				}

// 				/* Hide the asterisk if the heading has no content, to avoid using empty headings to display the asterisk only, which is an A11Y issue */
// 				.is-style-asterisk:empty:before {
// 					content: none;
// 				}

// 				.is-style-asterisk:-moz-only-whitespace:before {
// 					content: none;
// 				}

// 				.is-style-asterisk.has-text-align-center:before {
// 					margin: 0 auto;
// 				}

// 				.is-style-asterisk.has-text-align-right:before {
// 					margin-left: auto;
// 				}

// 				.rtl .is-style-asterisk.has-text-align-left:before {
// 					margin-right: auto;
// 				}",
// 			)
// 		);
// 	}
// endif;

// add_action( 'init', 'twentytwentyfour_block_styles' );

// /**
//  * Enqueue block stylesheets.
//  */

// if ( ! function_exists( 'twentytwentyfour_block_stylesheets' ) ) :
// 	/**
// 	 * Enqueue custom block stylesheets
// 	 *
// 	 * @since Twenty Twenty-Four 1.0
// 	 * @return void
// 	 */
// 	function twentytwentyfour_block_stylesheets() {
// 		/**
// 		 * The wp_enqueue_block_style() function allows us to enqueue a stylesheet
// 		 * for a specific block. These will only get loaded when the block is rendered
// 		 * (both in the editor and on the front end), improving performance
// 		 * and reducing the amount of data requested by visitors.
// 		 *
// 		 * See https://make.wordpress.org/core/2021/12/15/using-multiple-stylesheets-per-block/ for more info.
// 		 */
// 		wp_enqueue_block_style(
// 			'core/button',
// 			array(
// 				'handle' => 'twentytwentyfour-button-style-outline',
// 				'src'    => get_parent_theme_file_uri( 'assets/css/button-outline.css' ),
// 				'ver'    => wp_get_theme( get_template() )->get( 'Version' ),
// 				'path'   => get_parent_theme_file_path( 'assets/css/button-outline.css' ),
// 			)
// 		);
// 	}
// endif;

// add_action( 'init', 'twentytwentyfour_block_stylesheets' );

// /**
//  * Register pattern categories.
//  */

// if ( ! function_exists( 'twentytwentyfour_pattern_categories' ) ) :
// 	/**
// 	 * Register pattern categories
// 	 *
// 	 * @since Twenty Twenty-Four 1.0
// 	 * @return void
// 	 */
// 	function twentytwentyfour_pattern_categories() {

// 		register_block_pattern_category(
// 			'twentytwentyfour_page',
// 			array(
// 				'label'       => _x( 'Pages', 'Block pattern category', 'twentytwentyfour' ),
// 				'description' => __( 'A collection of full page layouts.', 'twentytwentyfour' ),
// 			)
// 		);
// 	}
// endif;

// add_action( 'init', 'twentytwentyfour_pattern_categories' );

// // Register custom API endpoint
// add_action('rest_api_init', function () {
//     register_rest_route('custom-endpoint/v1', '/checkoutpost', array(
//         'methods'  => 'POST',
//         'callback' => 'handle_checkout_request',
//         'permission_callback' => '__return_true', // Adjust this for security
//     ));
// });

// function handle_checkout_request(WP_REST_Request $request) {
//     // Retrieve and validate 
// 	// $stores['mycustomdata'] = 'WC_My_Custom_Data_Store';
// 	// $data_store = WC_Data_Store::load( 'mycustomdata' );

// 	$data = $request->get_json_params();
	 
// 	 if (!session_id()) {
//         session_start();
//     }
	
//     // Set or retrieve session data
//     foreach ($data['products'] as $value) {
// 		# code...
// 	}
//         $_SESSION[$data['identifiant']] = $data;
// 		$product = new WC_Product_Simple();
// 		$product->set_name( $value['product_name'] );
// 		$product->set_slug( 'myproduct' );
// 		$product->set_description( 'A new simple product' );
// 		$product->set_regular_price( '9.50' );
// 		$product->save();
//     // Pass the array directly to WP_REST_Response
//     // Create a new WP_REST_Response object
// 	$response_data = ['data' => $data['products']];
//     $response = new WP_REST_Response($response_data, 200);

//     // Set the Content-Type header to application/json
//     $response->header('Content-Type', 'application/json');

// //     // Return the response
//    return $response;
// //     $data = $request->get_json_params();
// //     if (empty($data) || !isset($data['products']) || !isset($data['total'])) {
// //         return new WP_REST_Response(array('error' => 'Missing required fields'), 400);
// //     }

// //     $required_fields = ['nom', 'prenom', 'address', 'zipcode', 'city', 'country', 'email'];
// //     foreach ($required_fields as $field) {
// //         if (empty($data[$field])) {
// //             return new WP_REST_Response(array('error' => "Missing field: $field"), 400);
// //         }
// //     }

// //     // Create a new WooCommerce order
// //     $order = wc_create_order();

// //     // Set billing and shipping address
// //     $billing_data = [
// //         'first_name' => $data['prenom'],
// //         'last_name'  => $data['nom'],
// //         'address_1'  => $data['address'],
// //         'postcode'   => $data['zipcode'],
// //         'city'       => $data['city'],
// //         'country'    => $data['country'],
// //         'email'      => $data['email'],
// //     ];
// //     $order->set_address($billing_data, 'billing');
// //     $order->set_address($billing_data, 'shipping');

// //     $order_total = 0; // Initialize order total

// //     // Add products to the order
// //     if (!empty($data['products'])) {
// //         foreach ($data['products'] as $item) {
// //             $product_id = $item['product_id'];
// //             $product = wc_get_product($product_id);

// //             if ($product) {
// //                 $product_price = $item['product_price'];
// //                 $quantity = $item['quantity'];
                
// //                 // Calculate the total price for this item
// //                 $item_total = $product_price * $quantity;
// //                 $order_total += $item_total;

// //                 // Add the product to the order
// //                 $order->add_product($product, $quantity);
// //             } else {
// //                 // Log the invalid product ID for debugging
// //                 error_log('Invalid product ID: ' . $product_id);
// //                 return new WP_REST_Response(array('error' => 'Invalid product ID: ' . $product_id), 400);
// //             }
// //         }
// //     }

// //     // Set total and complete the order
// //     $order->set_total($order_total);
// //     $order->calculate_totals();
// //     $order->payment_complete();
// //  // Customize the response
// //     $response_data = array(
// //         'order_id'       => $order->get_id(),
// //         'status'         => $order->get_status(),
// //         'identifiant'    => $data['identifiant'] ?? null,
// //         'total'          => $order->get_total(),
// //         'billing_name'   => $billing_data['first_name'] . ' ' . $billing_data['last_name'],
// //         'billing_email'  => $billing_data['email'],
// //         'shipping_address' => array(
// //             'address'   => $billing_data['address_1'],
// //             'city'      => $billing_data['city'],
// //             'zipcode'   => $billing_data['postcode'],
// //             'country'   => $billing_data['country'],
// //         ),
// //         'products'       => $data['products'], // Include the products in the response
// //         'order_date'     => $order->get_date_created()->date('Y-m-d H:i:s'),
// //     );

// //     return new WP_REST_Response($response_data, 200);
// //     // Return the response
// //    /* return new WP_REST_Response(array(
// //         'order_id'   => $order->get_id(),
// //         'status'     => $order->get_status(),
// //         'identifiant'=> $data['identifiant'] ?? null,
// //         'total'      => $order->get_total(),
// //     ), 200);*/
// }
// add_action('template_redirect', 'load_order_to_cart_and_billing_shipping');
// function load_order_to_cart_and_billing_shipping() {
//     if (is_page('checkout') && isset($_GET['order_id'])) {
//         $order_id = intval($_GET['order_id']);
//         $order = wc_get_order($order_id);

//         if ($order && $order->get_status() == 'pending') {
//             // Clear the cart
//             WC()->cart->empty_cart();

//             // Add products back to the cart from the order
//             foreach ($order->get_items() as $item) {
//                 $product_id = $item->get_product_id();
//                 $quantity = $item->get_quantity();
                
//                 // Add product to the cart
//                 WC()->cart->add_to_cart($product_id, $quantity);
//             }

//             // Set the session to process the payment for this order
//             WC()->session->set('order_awaiting_payment', $order_id);

//             // Populate billing fields
//             $billing = $order->get_address('billing');
//             WC()->customer->set_billing_first_name($billing['first_name']);
//             WC()->customer->set_billing_last_name($billing['last_name']);
//             WC()->customer->set_billing_company($billing['company']);
//             WC()->customer->set_billing_address_1($billing['address_1']);
//             WC()->customer->set_billing_address_2($billing['address_2']);
//             WC()->customer->set_billing_city($billing['city']);
//             WC()->customer->set_billing_state($billing['state']);
//             WC()->customer->set_billing_postcode($billing['postcode']);
//             WC()->customer->set_billing_country($billing['country']);
//             WC()->customer->set_billing_email($billing['email']);
//             WC()->customer->set_billing_phone($billing['phone']);

//             // Populate shipping fields
//             $shipping = $order->get_address('shipping');
//             WC()->customer->set_shipping_first_name($shipping['first_name']);
//             WC()->customer->set_shipping_last_name($shipping['last_name']);
//             WC()->customer->set_shipping_company($shipping['company']);
//             WC()->customer->set_shipping_address_1($shipping['address_1']);
//             WC()->customer->set_shipping_address_2($shipping['address_2']);
//             WC()->customer->set_shipping_city($shipping['city']);
//             WC()->customer->set_shipping_state($shipping['state']);
//             WC()->customer->set_shipping_postcode($shipping['postcode']);
//             WC()->customer->set_shipping_country($shipping['country']);
            
//             // Optional: Redirect to avoid query string in URL
//             wp_safe_redirect(wc_get_checkout_url());
//             exit;
//         }
//     }
// }

// add_action('woocommerce_checkout_create_order', 'send_order_id_on_creation', 10, 1);

// function send_order_id_on_creation($order) {
//     // Get the order ID
//     $order_id = $order->get_id();

//     // API URL provided by Laravel developer
//     $api_url = 'https://priceless-ellis.85-215-164-154.plesk.page/v2_shopradar/public/retourcolissimo/';
    
//     // Prepare data to send (only the unique WooCommerce order ID)
//     $order_data = array(
//         'order_id' => $order_id, // Only the unique WooCommerce order ID
//     );
    
//     // Send data to Laravel API
//     $response = wp_remote_post($api_url, array(
//         'method' => 'POST',
//         'body' => json_encode($order_data),
//         'headers' => array(
//             'Content-Type' => 'application/json',
//         ),
//     ));

//     // Check for errors in the response
//     if (is_wp_error($response)) {
//         error_log('Error sending order ID to Laravel: ' . $response->get_error_message());
//     }
// }


/*
 * @author Brad Dalton WP SITES
 * @link https://wpsites.net/contact/
*/

// Enqueue Parent and Child Styles
add_action( 'wp_enqueue_scripts', 'enqueue_parent_styles' );
if ( ! function_exists( 'enqueue_parent_styles' ) ) :

function enqueue_parent_styles() {
    wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
    wp_enqueue_style( 'child-style', get_stylesheet_directory_uri() . '/style.css', array('parent-style') );
    wp_enqueue_style( 'dashicons' );
}
endif;

add_filter('manage_edit-shop_order_columns', 'add_custom_email_column');
function add_custom_email_column($columns) {
    $new_columns = [];
    foreach ($columns as $key => $column) {
        $new_columns[$key] = $column;
        if ($key === 'order_status') {
            $new_columns['seller_email'] = __('Seller Email', 'textdomain');
        }
    }
    return $new_columns;
}

add_action('manage_shop_order_posts_custom_column', 'show_seller_email_in_column', 10, 2);
function show_seller_email_in_column($column, $post_id) {
    if ('seller_email' === $column) {
        $order = wc_get_order($post_id);
        $meta_data = $order->get_meta('seller_data'); 
        if (!empty($meta_data['email'])) {
            echo '<span style="font-weight: bold; color: #0073aa;">' . esc_html($meta_data['email']) . '</span>';
        } else {
            echo '<span style="color: #a00;">' . __('No email found', 'textdomain') . '</span>';
        }
    }
}

add_action('woocommerce_admin_order_data_after_order_details', 'add_seller_email_to_order_details');
function add_seller_email_to_order_details($order) {
    $meta_data = $order->get_meta('seller_data'); 
    if (!empty($meta_data['email'])) {
        echo '<p style="background: #f4f4f4; padding: 10px; border-left: 4px solid #0073aa;">';
        echo '<strong style="display: block; font-size: 14px; margin-bottom: 5px; color: #333;">' . __('Seller Email', 'textdomain') . ':</strong>';
        echo '<a href="mailto:' . esc_html($meta_data['email']) . '" style="color: #0073aa; text-decoration: none;">' . esc_html($meta_data['email']) . '</a>';
        echo '</p>';
    }
}

add_action('woocommerce_checkout_create_order', 'save_seller_data_meta', 10, 2);
function save_seller_data_meta($order, $data) {
    if (!empty($data['meta_data']['seller_data'])) {
        $order->update_meta_data('seller_data', $data['meta_data']['seller_data']);
    }
}

add_action('woocommerce_order_status_processing', 'copy_seller_data_from_pending_to_processing', 10, 1);
function copy_seller_data_from_pending_to_processing($order_id) {
    $order = wc_get_order($order_id);
    if (!$order) return;

    $billing_email = $order->get_billing_email();
    $order_time = $order->get_date_created()->getTimestamp();

    $pending_orders = wc_get_orders(array(
        'limit' => 5,
        'status' => 'pending',
        'billing_email' => $billing_email,
        'orderby' => 'date',
        'order' => 'DESC',
    ));

    foreach ($pending_orders as $pending_order) {
        $pending_time = $pending_order->get_date_created()->getTimestamp();
        $diff = $order_time - $pending_time;

        if ($diff > 0 && $diff < 600) { 
            $seller_data = $pending_order->get_meta('seller_data');
            if (!empty($seller_data)) {
                $order->update_meta_data('seller_data', $seller_data);
                $order->save();
                error_log("✅ seller_data copié de la commande pending #".$pending_order->get_id()." vers la commande processing #".$order->get_id());
            }
            break;
        }
    }
}
add_filter( 'woocommerce_shipping_methods', 'add_custom_shipping_method' );
function add_custom_shipping_method( $methods ) {
    $methods['custom_shipping'] = 'WC_Shipping_Custom_Method';
    return $methods;
}

class WC_Shipping_Custom_Method extends WC_Shipping_Method {
    public function __construct() {
        $this->id = 'custom_shipping';
        $this->method_title = 'Livraison sans adresse';
        $this->method_description = 'Méthode de livraison qui ne nécessite pas d\'adresse';
        $this->enabled = 'yes';
        $this->title = 'Livraison sans adresse';
    }

    public function calculate_shipping( $package = array() ) {
        $rate = array(
            'id' => $this->id,
            'label' => $this->title,
            'cost' => 0,
            'taxes' => '',
        );
        $this->add_rate( $rate );
    }
}

