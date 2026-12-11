# Resultados · 10 de diciembre de 2026

Entorno de integración: PHP 8.3.6, PDO MySQL y MySQL 8.4.13. La prueba web crea cuentas ficticias distintas en cada ejecución y hace las peticiones a la aplicación iniciada desde public/. Las siguientes filas registran pruebas automáticas ejecutadas por el agente.

| Prueba | Resultado esperado | Resultado observado | Evidencia |
|---|---|---|---|
| Registro y sesión | Rechazo de datos inválidos y acceso con cuenta correcta. | Pasó con correo repetido, contraseña corta y confirmación distinta. La salida protege la agenda. | [Registro](https://github.com/yisusss76/agenda-aula/actions/runs/48512966132) y [sesión](https://github.com/yisusss76/agenda-aula/actions/runs/48513173562) |
| Alta y validación | Conservar el formulario inválido y admitir fechas anteriores con aviso. | La fecha imposible se rechazó, se conservó el título y el evento pasado se guardó con advertencia. | [Alta](https://github.com/yisusss76/agenda-aula/actions/runs/48513335716) |
| Edición, borrado y privacidad | Confirmar borrado y limitar las operaciones a la cuenta. | A editó, canceló la eliminación y confirmó el borrado. B quedó sin acceso al evento de A. | [Dos cuentas](https://github.com/yisusss76/agenda-aula/actions/runs/48619758608) |
| Agenda | Ordenar los empates por id y combinar filtros. | Dos entregas a igual hora mantuvieron el orden. El examen quedó fuera y el filtro vacío mostró un mensaje. | [Filtros](https://github.com/yisusss76/agenda-aula/actions/runs/48620002826) |
| Avisos | Aplicar los límites y aislar los datos de usuario. | A 0 h, +24 h y +48 h aparece Próximo; a −1 min Vencido; a +49 h queda sin etiqueta. La API exigió sesión. | [Límites](https://github.com/yisusss76/agenda-aula/actions/runs/48620242101) y [API](https://github.com/yisusss76/agenda-aula/actions/runs/48620473208) |
| Completar y reabrir | Retirar el aviso al completar y recuperarlo al reabrir. | Pasaron la consulta de la lista, el filtro Completados y la consulta de la API. | [Estados](https://github.com/yisusss76/agenda-aula/actions/runs/48620771536) |
| Interfaz en Chrome | Acceso por teclado, botones ≥44 px, sin desbordamiento en 360/1366 px, prueba de zoom y gestión de errores de refresco. | La navegación llegó al contenido, los controles cumplieron las medidas y el recorrido produjo el MP4 y ambas capturas. Se comprobó el mensaje de error y su recuperación. | [Ejecución](https://github.com/yisusss76/agenda-aula/actions/runs/48622135589) · [Descargar vídeo y capturas](https://github.com/yisusss76/agenda-aula/actions/runs/48622135589/artifacts/16444140218) |

## Revisión presencial del equipo
Pendiente de realizar. Tras ejecutar [los casos manuales](casos-manuales.md), anotad la fecha, la persona que los probó, el resultado y cualquier incidencia en la solicitud de incorporación. La batería de cierre también ejercita el temporizador real y el fallo de guardado en CI. La revisión por los integrantes y la prueba del desarrollador nuevo requieren su participación.
