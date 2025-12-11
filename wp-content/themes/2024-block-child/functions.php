<?php

/*
 * @author Brad Dalton WP SITES
 * @link https://wpsites.net/contact/
*/

// Enqueue Parent and Child Styles
add_action( 'wp_enqueue_scripts', 'enqueue_parent_styles' );
function enqueue_parent_styles() {
    wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );
    wp_enqueue_style( 'child-style', get_stylesheet_directory_uri() . '/style.css', array('parent-style') );
    wp_enqueue_style( 'dashicons' );
}
add_filter('woocommerce_get_cart_url', 'changer_url_panier_personnalisee');
function changer_url_panier_personnalisee($url) {
    // Mets ici l'URL personnalisée
    return home_url('https://produits.shopradar.app/cart'); 
}

// Register Custom API Endpoint for Checkout Request
add_action('rest_api_init', function () {
    register_rest_route('custom-endpoint/v1', '/checkoutpost', array(
        'methods'  => 'POST',
        'callback' => 'handle_checkout_request',
        'permission_callback' => '__return_true', // Adjust this for security
    ));
});

// Handle Checkout Request: Create Product & Send Vendor Data
function handle_checkout_request(WP_REST_Request $request) {
    $data = $request->get_json_params();

    // Start a session if not already started
    if (!session_id()) {
        session_start();
    }

    // Process products from the request
    foreach ($data['products'] as $value) {
        // Create a new WooCommerce product
        $product = new WC_Product_Simple();
        $product->set_name( $value['product_name'] );  // Product name from the request
        $product->set_slug( sanitize_title( $value['product_name'] ) ); // Set a sanitized slug
        $product->set_description( $value['product_description'] );  // Product description
        $product->set_regular_price( $value['product_price'] );  // Set product price

        // Optional: Set the product's stock, SKU, or other attributes
        if (!empty($value['sku'])) {
            $product->set_sku($value['sku']);
        }
        if (!empty($value['stock_quantity'])) {
            $product->set_stock_quantity($value['stock_quantity']);
        }

        // Save the product
        $product->save();
        
        // Optionally store product data in session
        $_SESSION['created_product'] = $product->get_id();

        // Resend vendor data or any other required information (for example, product ID)
        $vendor_data = array(
            'product_id' => $product->get_id(),
            'product_name' => $product->get_name(),
            'product_description' => $product->get_description(),
            'product_price' => $product->get_regular_price(),
            'product_sku' => $product->get_sku(),
            'product_stock' => $product->get_stock_quantity(),
            // Add more vendor/product info if needed
        );

        // Example: Send product/vendor info to another system (e.g., Laravel API)
        send_vendor_data_to_laravel($vendor_data);
    }

    // Send response back to the client
    $response_data = ['data' => $data['products']];
    $response = new WP_REST_Response($response_data, 200);
    $response->header('Content-Type', 'application/json');
    
    return $response;
}

// Function to send vendor data (product details) to Laravel API
function send_vendor_data_to_laravel($vendor_data) {
    // API URL to send data to Laravel
    $api_url = 'https://produits.shopradar.app/retourcolissimo/';
    
    // Send data to Laravel API
    $response = wp_remote_post($api_url, array(
        'method' => 'POST',
        'body' => json_encode($vendor_data),
        'headers' => array(
            'Content-Type' => 'application/json',
        ),
    ));

    // Check for errors in the response
    if (is_wp_error($response)) {
        error_log('Error sending vendor data to Laravel: ' . $response->get_error_message());
    }
}


add_action('template_redirect', 'load_order_to_cart_without_order_creation');
function load_order_to_cart_without_order_creation() {
    // Check if it's the checkout page and the 'order_id' is passed in the URL
    if (is_page('checkout') && isset($_GET['order_id'])) {
        $order_id = intval($_GET['order_id']);
        $order = wc_get_order($order_id);

        // Check if the order exists and is in 'pending' status
        if ($order && $order->get_status() == 'pending') {
            WC()->cart->empty_cart(); // Empty the cart before adding the items from the order

            // Add items from the order to the cart
            foreach ($order->get_items() as $item) {
                $product_id = $item->get_product_id();
                $quantity = $item->get_quantity();
                WC()->cart->add_to_cart($product_id, $quantity);
            }

            // Store the order ID in the session
            WC()->session->set('current_order_id', $order_id);

            // Set the customer's billing and shipping information
            $billing = $order->get_address('billing');
            WC()->customer->set_billing_first_name($billing['first_name']);
            WC()->customer->set_billing_last_name($billing['last_name']);
            WC()->customer->set_billing_company($billing['company']);
            WC()->customer->set_billing_address_1($billing['address_1']);
            WC()->customer->set_billing_address_2($billing['address_2']);
            WC()->customer->set_billing_city($billing['city']);
            WC()->customer->set_billing_state($billing['state']);
            WC()->customer->set_billing_postcode($billing['postcode']);
            WC()->customer->set_billing_country($billing['country']);
            WC()->customer->set_billing_email($billing['email']);
            WC()->customer->set_billing_phone($billing['phone']);

            // Set the customer's shipping information
            $shipping = $order->get_address('shipping');
            WC()->customer->set_shipping_first_name($shipping['first_name']);
            WC()->customer->set_shipping_last_name($shipping['last_name']);
            WC()->customer->set_shipping_company($shipping['company']);
            WC()->customer->set_shipping_address_1($shipping['address_1']);
            WC()->customer->set_shipping_address_2($shipping['address_2']);
            WC()->customer->set_shipping_city($shipping['city']);
            WC()->customer->set_shipping_state($shipping['state']);
            WC()->customer->set_shipping_postcode($shipping['postcode']);
            WC()->customer->set_shipping_country($shipping['country']);

            wp_safe_redirect(wc_get_checkout_url());
            exit;
        }
    }
}
add_action('woocommerce_checkout_update_order_meta', function($order_id) {
    if (!get_post_meta($order_id, '_seller_confirm_key', true)) {
        $key = wp_generate_password(20, false);
        update_post_meta($order_id, '_seller_confirm_key', $key);
    }
});


add_action('template_redirect', 'colissimo_generate_label_and_notify', 20);
function colissimo_generate_label_and_notify() {
    if (!is_wc_endpoint_url('order-received') || !isset($_GET['key'])) return;

    $order_id = wc_get_order_id_by_order_key(sanitize_text_field($_GET['key']));
    if (!$order_id) return;

    $order = wc_get_order($order_id);
    if (!$order) return;

    error_log("🚀 [Colissimo] Détection commande #$order_id");

    $seller_data = $order->get_meta('seller_data');
    if (empty($seller_data['email'])) {
        error_log("[Colissimo] Mail vendeur introuvable pour #$order_id");
        return;
    }

    $seller_email = sanitize_email($seller_data['email']);
    error_log("📧 [Colissimo] Email vendeur : $seller_email");

    $order_data = [
        'Order ID'         => $order->get_id(),
        'Date'             => $order->get_date_created()->date('Y-m-d H:i:s'),
        'Client Name'      => $order->get_billing_first_name() . ' ' . $order->get_billing_last_name(),
        'Client Email'     => $order->get_billing_email(),
        'Client Phone'     => $order->get_billing_phone(),
        'Billing Address'  => $order->get_formatted_billing_address(),
        'Shipping Address' => $order->get_formatted_shipping_address(),
        'Total'            => wc_price($order->get_total()),
        'Payment Method'   => $order->get_payment_method_title(),
        'Status'           => $order->get_status(),
        'Seller Email'     => $seller_email,
        'Items'            => [],
    ];

    foreach ($order->get_items() as $item) {
        $product = $item->get_product();
        $order_data['Items'][] = [
            'Product Name' => $item->get_name(),
            'SKU'          => $product ? $product->get_sku() : '',
            'Quantity'     => $item->get_quantity(),
            'Total'        => wc_price($item->get_total()),
        ];
    }

    $message = "Détails de la commande #$order_id :\n\n";
    foreach ($order_data as $key => $value) {
        if ($key === 'Items') {
            $message .= "Produits :\n";
            foreach ($value as $product) {
                $total_clean = clean_price_html($product['Total']);
                $message .= "- {$product['Product Name']} (SKU: {$product['SKU']}), Quantité: {$product['Quantity']}, Total: $total_clean\n";
            }
        } else {
            if (in_array($key, ['Total'])) {
                $value = clean_price_html($value);
            }
            $message .= "$key : $value\n";
        }
    }

    $confirm_key = get_post_meta($order_id, '_seller_confirm_key', true);
    if (!$confirm_key) {
        $confirm_key = wp_generate_password(20, false);
        update_post_meta($order_id, '_seller_confirm_key', $confirm_key);
    }

    $confirm_link = home_url("/confirmer-commande/?order_id=$order_id&key=$confirm_key");

    $message .= "\n\n Pour CONFIRMER cette commande , cliquez ici :\n$confirm_link\n";

    try {
        $labelGen = LpcRegister::get('labelGenerationOutward');
        $success = $labelGen->generate($order);

        if ($success) {
            $parcelNumber = $order->get_meta('lpc_outward_parcel_number');
            error_log("[Colissimo] Étiquette générée, suivi : $parcelNumber");

            $message .= "\nNuméro de suivi : $parcelNumber\n";
$subject = "📦 Commande #$order_id – étiquette Colissimo générée";

$message_html = '
<html>
<head>
  <style>
    body { font-family: Arial, sans-serif; background-color: #f9f9f9; padding: 20px; }
    .email-container { max-width: 600px; margin: 0 auto; background: #ffffff; padding: 30px; border-radius: 8px; }
    .header { background: #0073aa; color: white; padding: 15px; text-align: center; font-size: 20px; }
    .section { margin-top: 20px; font-size: 15px; color: #333; }
    .footer { margin-top: 30px; font-size: 12px; color: #777; text-align: center; }
    .tracking { background-color: #e0f7fa; padding: 10px; border-radius: 5px; font-weight: bold; }
  </style>
</head>
<body>
  <div class="email-container">
    <div class="header">📦 Étiquette Colissimo générée</div>
    <div class="section">
      <p>Bonjour,</p>
      <p>Une nouvelle commande a été traitée et une étiquette Colissimo a été générée.</p>
      <p><strong>Commande n° :</strong> ' . $order_id . '</p>
      <p><strong>Client :</strong> ' . $order->get_formatted_billing_full_name() . '</p>
      <p><strong>Adresse de livraison :</strong><br>' . nl2br($order->get_formatted_shipping_address()) . '</p>
      <p class="tracking"><strong>Suivi :</strong> ' . $parcelNumber . '</p>
      <p><a href="' . $confirm_link . '">✅ Confirmer cette commande</a></p>
    </div>
    <div class="footer">ShopRadar – Notification automatique</div>
  </div>
</body>
</html>
';

$headers = ['Content-Type: text/html; charset=UTF-8'];

$ok = wp_mail($seller_email, $subject, $message_html, $headers);

            if ($ok) {
                error_log(" Mail envoyé au vendeur : $seller_email");
            } else {
                error_log(" Échec envoi mail au vendeur : $seller_email");
            }

            error_log("📨 Contenu du mail envoyé :\n$message");
        } else {
            error_log("[Colissimo] Échec création étiquette pour #$order_id");
        }
    } catch (Exception $e) {
        error_log(" [Colissimo]  Erreur création étiquette : " . $e->getMessage());
    }

    $redirect = 'https://produits.shopradar.app/retourcolissimo/' . $order_id;
    error_log("🔁 Redirection vers Laravel : $redirect");
    wp_redirect(esc_url($redirect));
    exit;
}


add_action('lpc_outward_label_generated_to_email', function($args) {
    if (empty($args['order']) || !($args['order'] instanceof WC_Order)) {
        error_log("[Colissimo Hook]  Aucune commande valide.");
        return;
    }

    $order = $args['order'];
    $order_id = $order->get_id();

    error_log("[Colissimo Hook]  Commande détectée : #$order_id");

    $seller_data = $order->get_meta('seller_data');
    if (empty($seller_data['email'])) {
        error_log("[Colissimo Hook]  Email vendeur introuvable pour la commande #$order_id.");
        return;
    }

  $mailer = WC()->mailer();
$emails = $mailer->get_emails();

if (isset($emails['Lpc_Outward_Label_Email'])) {
    $email = $emails['Lpc_Outward_Label_Email'];
    $email->recipient = $seller_email;
    $email->trigger($order_id);

    error_log("[Colissimo] 📬 Email stylisé Colissimo envoyé au vendeur $seller_email");
} else {
    error_log("[Colissimo] ❌ Email Lpc_Outward_Label_Email non trouvé.");
}

    $colissimo_email = $emails['Lpc_Outward_Label_Email'];

    $colissimo_email->recipient = $seller_email;

    $colissimo_email->trigger($order_id);

    error_log("[Colissimo Hook] 📬 Email Colissimo stylisé envoyé au vendeur pour la commande #$order_id.");
});


function clean_price_html($price_html) {
    return wp_strip_all_tags($price_html);
}


add_action('init', function() {
    if (!isset($_GET['order_id'], $_GET['key'])) return;
    if (strpos($_SERVER['REQUEST_URI'], '/confirmer-commande') === false) return;

    $order_id = absint($_GET['order_id']);
    $key = sanitize_text_field($_GET['key']);

    $order = wc_get_order($order_id);
    if (!$order) {
        wp_die('Commande introuvable.');
    }

    $saved_key = get_post_meta($order_id, '_seller_confirm_key', true);
    if ($key !== $saved_key) {
        wp_die('Clé invalide ou expirée.');
    }

    if ($order->get_status() === 'processing') {
        wp_die('Cette commande a déjà été confirmée.');
    }

    $order->update_status('processing', '✅ Confirmée par le vendeur via lien sécurisé');

    wp_die("✅ La commande #$order_id a été confirmée avec succès. L’étiquette Colissimo est en cours de génération.");
});

add_action('template_redirect', 'colissimo_generate_label_and_save_pdf', 20);
function colissimo_generate_label_and_save_pdf() {
    if (!is_wc_endpoint_url('order-received') || !isset($_GET['key'])) return;

    $order_id = wc_get_order_id_by_order_key(sanitize_text_field($_GET['key']));
    if (!$order_id) return;

    $order = wc_get_order($order_id);
    if (!$order) return;

    error_log("🚀 [Colissimo] Génération forçée étiquette + sauvegarde PDF pour commande #$order_id");

    try {
        $labelGen = LpcRegister::get('labelGenerationOutward');
        
        // On appelle manuellement la génération
        $success = $labelGen->generate($order);

        if ($success) {
            $parcelNumber = $order->get_meta('lpc_outward_parcel_number');
            $labelContent = $order->get_meta('lpc_outward_label');

            if ($parcelNumber && $labelContent) {
                $upload_dir = wp_upload_dir();
                $save_path = $upload_dir['basedir'] . '/lpc/labels/';

                if (!file_exists($save_path)) {
                    wp_mkdir_p($save_path);
                }

                $pdf_file = $save_path . $parcelNumber . '.pdf';

                // On enregistre le contenu base64 du PDF dans un vrai fichier
                file_put_contents($pdf_file, base64_decode($labelContent));

                error_log("✅ [Colissimo] Étiquette enregistrée : $pdf_file");
            } else {
                error_log("❌ [Colissimo] Échec récupération contenu étiquette.");
            }
        } else {
            error_log("❌ [Colissimo] Échec de la génération de l’étiquette.");
        }

    } catch (Exception $e) {
        error_log("❌ [Colissimo] Erreur génération : " . $e->getMessage());
    }
}


add_filter('wp_mail_from', function($original_email_address) {
    return 'contact@checkout.shopradar.app';
});

add_filter('wp_mail_from_name', function($original_email_from) {
    return 'ShopRadar';
});

