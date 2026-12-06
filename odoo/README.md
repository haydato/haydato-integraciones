# Odoo 18

1. Copia `haydato_ruc` a una carpeta del `addons_path` de Odoo.
2. Configura la variable de entorno `HAYDATO_API_KEY` para el proceso de Odoo y reinicia el servicio.
3. Actualiza la lista de aplicaciones e instala **Haydato RUC**.
4. En un contacto editable y guardado, coloca un RUC peruano de 11 dígitos en la identificación fiscal. Abre la pestaña **Haydato** y pulsa **Consultar RUC**.

El módulo guarda razón social, estado y condición en campos propios. El nombre y la identificación fiscal conservan sus valores. Para Odoo gestionado, el alojamiento debe admitir módulos personalizados y variables de entorno.
