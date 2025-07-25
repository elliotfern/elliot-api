# API Elliot.cat - Documentación de Endpoints

## Índice

-   [Autenticación](#autenticación)
    -   [POST /api/login](#post-apilogin)
    -   [GET /api/auth-status](#get-apiauth-status)
-   [Usuarios](#usuarios)
    -   [POST /api/users](#post-apiusers)
    -   [GET /api/users](#get-apiusers)
    -   [GET /api/usersid](#get-apiusersid)
    -   [PUT /api/usersid](#put-apiusersid)
    -   [DELETE /api/usersid](#delete-apiusersid)
-   [Estado de la API](#estado-de-la-api)
    -   [GET /](#get-)

---

Todas las respuestas siguen el formato:

```json
{
    "status": "success | error",
    "message": "Mensaje informativo",
    "data": {},
    "errors": {}
}
```
