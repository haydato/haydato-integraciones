<?php
/**
 * Plugin Name: Haydato RUC
 * Description: Consulta RUC desde la administración de WordPress y los pedidos de WooCommerce.
 * Version: 0.1.0
 * Requires PHP: 7.4
 * License: MIT
 */

if (!defined('ABSPATH')) {
    exit;
}

function haydato_ruc_lookup(string $ruc) {
    if (!preg_match('/^\d{11}$/D', $ruc)) {
        return new WP_Error('haydato_ruc', 'Ingresa un RUC de 11 dígitos.');
    }
    $key = defined('HAYDATO_API_KEY') ? trim((string) HAYDATO_API_KEY) : '';
    if ($key === '') {
        return new WP_Error('haydato_key', 'Configura HAYDATO_API_KEY en el servidor.');
    }
    $response = wp_remote_get('https://haydato.com/api/ruc/' . $ruc, [
        'headers' => ['x-api-key' => $key, 'Accept' => 'application/json'],
        'timeout' => 10,
        'redirection' => 0,
    ]);
    if (is_wp_error($response)) {
        return new WP_Error('haydato_network', 'No se pudo conectar con Haydato.');
    }
    $status = wp_remote_retrieve_response_code($response);
    $body = json_decode(wp_remote_retrieve_body($response), true);
    $data = $body['data'] ?? null;
    if ($status !== 200 || ($body['success'] ?? null) !== true || !is_array($data) || ($data['ruc'] ?? null) !== $ruc) {
        return new WP_Error('haydato_response', $status === 404 ? 'RUC no encontrado.' : 'Haydato no pudo completar la consulta (HTTP ' . $status . ').');
    }
    return $data;
}

function haydato_ruc_capability(): string {
    return class_exists('WooCommerce') ? 'manage_woocommerce' : 'manage_options';
}

add_action('admin_menu', function () {
    $woo = class_exists('WooCommerce');
    add_submenu_page($woo ? 'woocommerce' : 'tools.php', 'Consulta RUC', 'Consulta RUC',
        haydato_ruc_capability(), 'haydato-ruc', 'haydato_ruc_render_page');
});

function haydato_ruc_render_page(): void {
    if (!current_user_can(haydato_ruc_capability())) {
        wp_die('Sin permiso para consultar RUC.');
    }
    $ruc = '';
    $result = null;
    if (isset($_POST['haydato_ruc']) && is_string($_POST['haydato_ruc'])) {
        check_admin_referer('haydato_lookup_ruc');
        $ruc = sanitize_text_field(wp_unslash($_POST['haydato_ruc']));
        $result = haydato_ruc_lookup($ruc);
    }
    ?>
    <div class="wrap">
        <h1>Consulta RUC en Haydato</h1>
        <form method="post">
            <?php wp_nonce_field('haydato_lookup_ruc'); ?>
            <label for="haydato-ruc-input">RUC</label>
            <input id="haydato-ruc-input" name="haydato_ruc" value="<?php echo esc_attr($ruc); ?>"
                   type="text" inputmode="numeric" pattern="[0-9]{11}" maxlength="11" required>
            <?php submit_button('Consultar'); ?>
        </form>
        <?php if (is_wp_error($result)) : ?>
            <p role="alert"><?php echo esc_html($result->get_error_message()); ?></p>
        <?php elseif (is_array($result)) : ?>
            <dl>
                <?php foreach (['razon_social' => 'Razón social', 'estado' => 'Estado', 'condicion' => 'Condición'] as $field => $label) : ?>
                    <dt><?php echo esc_html($label); ?></dt>
                    <dd><?php echo esc_html(is_string($result[$field] ?? null) ? $result[$field] : 'Sin dato'); ?></dd>
                <?php endforeach; ?>
            </dl>
        <?php endif; ?>
    </div>
    <?php
}

add_action('woocommerce_admin_order_data_after_billing_address', function () {
    if (!current_user_can(haydato_ruc_capability())) {
        return;
    }
    $url = add_query_arg('page', 'haydato-ruc', admin_url('admin.php'));
    echo '<p><a target="_blank" rel="noopener" href="' . esc_url($url) . '">Consultar RUC con Haydato</a></p>';
});
