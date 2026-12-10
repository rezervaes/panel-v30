# Doble factor en el login

El login valida email y contraseña y después llama a `DobleFactorVerifier::verify($request, $usuario)` antes de `Auth::login()`. Sin registro asociado, el acceso sigue su flujo normal.

Si existe un registro, se espera `secret[]`: una lista de seis strings, cada uno con un dígito. Un código ausente, mal formado, incorrecto o caducado produce `DobleFactorException`, con HTTP 422, `code: two_factor_required` y un error en `secret`. No se crea sesión ni cookie de recordar hasta superar la verificación.

`FormRequest` reconoce esa respuesta en cualquier formulario, muestra su contenedor `data-two-factor-challenge` y habilita sus inputs `name="secret[]"`. Usa `data-form-field="secret"` y `data-form-error` para presentar el error. El siguiente envío incluye las credenciales originales y el código. El login permite seis peticiones por minuto e IP.

El verificador se puede reutilizar antes de otras operaciones pasando el usuario y la petición. Lanzar la excepción directamente sirve para pedir el código; no sustituye la verificación.

Los secretos se guardan con el cast `encrypted` y se ocultan al serializar el modelo. Los antiguos hashes no se pueden descifrar y requieren recuperar/reconfigurar el factor; nunca permiten saltarse el código. No se modifican automáticamente registros existentes.

Validación: `php artisan test --filter=DobleFactorLoginTest`.
