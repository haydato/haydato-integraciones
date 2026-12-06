# VTEX IO

Usa este cliente desde una aplicación de servicio con builder `node`. Copia `node/clients/haydato.ts` y registra `HaydatoClient` con `this.getOrSet('haydato', HaydatoClient)` en el registro de clientes del servicio.

Agrega la política de acceso al `manifest.json` de tu aplicación.

```json
{
  "name": "outbound-access",
  "attrs": { "host": "haydato.com", "path": "/api/ruc/*" }
}
```

Invoca `ctx.clients.haydato.getRuc(ruc, apiKey)` desde un controlador de servidor autorizado. Recupera la clave de la configuración privada de tu instalación. Limita cada consulta a un operador o flujo autenticado y devuelve solo los campos que necesite la tienda.

Para probarlo en un workspace de desarrollo, enlaza tu aplicación existente con `vtex link` y consulta un RUC autorizado desde tu servicio. Este repositorio entrega el cliente y la política para el app de cada tienda.

[Guía oficial de clientes VTEX IO](https://developers.vtex.com/docs/guides/vtex-io-documentation-how-to-create-and-use-clients) · [Políticas de acceso externo](https://developers.vtex.com/docs/guides/accessing-external-resources-within-a-vtex-io-app)
