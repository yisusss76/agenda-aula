# Revisión presencial por otro integrante
Usad dos cuentas ficticias A y B y una base de pruebas. Anotad en resultados.md fecha, integrante, esperado, obtenido e incidencias. Repetid registro, acceso y agenda al terminar cada corrección.

| Caso | Acciones en la aplicación | Qué debe ocurrir |
|---|---|---|
| Registro | Registrar A, repetir su correo en mayúsculas, probar contraseña corta y confirmación distinta | Se crea una sola cuenta y cada error aparece en su campo. |
| Acceso y persistencia | Crear una entrega, recargar, cerrar sesión y volver a entrar | A sigue viendo la entrega. Con la sesión cerrada la agenda pide acceso. |
| Privacidad | Abrir la agenda de B y el enlace de edición del evento de A con B | La lista de B está vacía y el evento de A no está disponible. |
| Crear y editar | Dejar el título vacío, escribirlo y guardar un evento de ayer; después cambiarlo a mañana | Se conservan los campos al fallar, aparece una advertencia de fecha pasada y el aviso cambia tras editar. |
| Eliminar | Pulsar Eliminar, cancelar, volver y confirmar | Cancelar conserva el evento. Confirmar lo quita. |
| Orden y filtros | Crear dos entregas a igual hora y un examen posterior. Elegir tipo entrega y estado pendiente | Se ven las dos entregas en el orden de alta. Un filtro sin coincidencias da un mensaje. |
| Avisos | Ejecutar php tests/limites.php. En la web dejar abierto un evento a punto de vencer y esperar la actualización | +49 h sin aviso; +48 h, +24 h y 0 h «Próximo»; pasado un minuto «Vencido». |
| Estado | Completar el evento próximo. Buscarlo en Completados y reabrirlo | Desaparece del panel y vuelve al reabrir. |
| Interfaz | Usar 360 y 1366 px, zoom 200 %, Tab y Enter | Foco visible, etiquetas legibles, sin desplazamiento horizontal y controles accesibles. |
| Fallo de actualización | Con la agenda abierta, activar modo sin conexión en el navegador y esperar un minuto; restablecer la conexión | El panel informa del fallo y deja de mostrar avisos antiguos. Recupera los avisos en la siguiente actualización. |
| Fallo de guardado | En una copia de pruebas, dejar abierto el formulario y detener su base antes de guardar. Restaurar el servicio | Se conserva lo escrito y aparece un error. No aparece «Evento guardado». |
