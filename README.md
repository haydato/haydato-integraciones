# Integraciones de Haydato

Conectores de servidor para consultar datos fiscales de RUC desde plataformas comerciales y ERP. La API utiliza una clave en la cabecera `x-api-key`.

| Plataforma | Integración | Validación disponible |
| --- | --- | --- |
| WordPress | [Plugin Haydato RUC](wordpress/) con pantalla de consulta en administración | Cliente probado con respuestas simuladas |
| WooCommerce | El mismo [plugin](wordpress/) añade un acceso desde el pedido | Validación del cliente; instalación en una tienda de prueba pendiente |
| Odoo 18 | [Módulo de Contactos](odoo/) con resultado fiscal en campos propios | Cliente probado con respuestas simuladas; instalación en Odoo pendiente |
| VTEX IO | [Cliente TypeScript](vtex/) para una aplicación con builder `node` | Cliente probado con transporte simulado; validación en workspace VTEX pendiente |

La consulta se ejecuta por acción del operador. Usa RUC autorizados y guarda tu clave en el servidor. Usa datos ficticios y un transporte simulado en pruebas automatizadas.

Consulta la [documentación de Haydato](https://haydato.com/documentacion#endpoint-ruc) y descarga el [contrato OpenAPI](https://haydato.com/openapi.json).

## Pruebas sin credenciales

```sh
php tests/wordpress_client_test.php
python tests/odoo_client_test.py
npm install --no-save --package-lock=false typescript
node --test tests/vtex-client.test.cjs
```

Los módulos de Odoo declaran LGPL-3.0. El código de WordPress y el ejemplo de VTEX se distribuyen bajo MIT.
