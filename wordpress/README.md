# WordPress y WooCommerce

1. Copia la carpeta `haydato-ruc` al directorio `wp-content/plugins/`. También puedes comprimir la carpeta y subir el ZIP desde Plugins.
2. Configura `HAYDATO_API_KEY` como secreto del servidor. En `wp-config.php`, antes de cargar WordPress, define `define('HAYDATO_API_KEY', getenv('HAYDATO_API_KEY') ?: '');`.
3. Activa **Haydato RUC**. En WordPress se abre desde **Herramientas → Consulta RUC**. Con WooCommerce activo, se abre desde **WooCommerce → Consulta RUC** o desde el enlace bajo la dirección de facturación del pedido.
4. Ingresa un RUC autorizado. El resultado permite revisar la razón social, el estado y la condición sin modificar el pedido ni el checkout.

El conector usa la API HTTP de WordPress y conserva la clave en el servidor. El acceso se limita a quienes administran WordPress o WooCommerce.
