# Diario de desarrollo
## 10 de diciembre de 2026 · preparación
Jesús aportó la ficha y autorizó el repositorio. El agente trabaja en feat/agenda-aula. José Manuel tiene una invitación pendiente en GitHub. Las comprobaciones que figuran aquí pertenecen al agente. El equipo debe anotar la revisión de cada tarea, quién manejó el agente en cada sesión de clase y el resultado de su prueba presencial. La prueba del desarrollador nuevo sigue pendiente.
El portátil ofrece PHP 8.2.12 y MariaDB 10.4.32 en XAMPP, frente al objetivo PHP 8.3.x y MySQL 8.4.x. Las pruebas locales se harán en un directorio de datos temporal independiente.
- T1 verificada: La página inicial respondió correctamente mediante HTTP con PHP 8.3 y MySQL 8.4 disponible. Ejecución 48512372144.
- T2 verificada: PDO consulta usuarios y eventos tras cargar el esquema en MySQL 8.4. Ejecución 48512581229.
- Incidencia en T3: la ejecución 48512779136 perdió la conexión en la comprobación inicial de MySQL. El ping local declaró listo el servidor temporal de arranque. Se corrige el control para probar la conexión TCP a la base, con el usuario real de pruebas. T3 sigue pendiente hasta repetir el flujo.
- T3 verificada: Registro válido y rechazo de duplicado, contraseña corta y confirmación distinta. Ejecución 48512966132.
- T4 verificada: Inicio y cierre de sesión, acceso protegido y rechazo de método o token inválidos. Ejecución 48513173562.
- T5 verificada: La aplicación guarda una entrega pasada con advertencia, conserva el formulario y rechaza fechas imposibles. Ejecución 48513335716.
- T6. Dos cuentas ficticias comprueban edición, aislamiento y borrado con confirmación. Ejecución 48619758608.
- T7. La agenda conserva los datos y combina tipo y estado con orden estable y resultado vacío. Ejecución 48620002826.
- T8. Un reloj fijo valida −1 min, 0 h, +24 h, +48 h y +49 h, también para eventos completados y con cambio de hora. Ejecución 48620242101.
- T9. La API responde con avisos propios, rechaza visitantes y la agenda programa la actualización a 60 segundos. Ejecución 48620473208.
- T10. Completar quita el aviso y conserva el evento en Completados; reabrir lo devuelve a pendientes y recupera su aviso. Ejecución 48620771536.
- T11. Chrome recorrió las cinco historias, comprobó teclado, zoom, dimensiones y fallos de refresco y guardó el vídeo y las capturas. Ejecución 48622135589.

## 11 de diciembre de 2026 · cierre técnico
- T12. La ejecución 48622702700 pasó con los documentos, las cinco historias, la prueba de navegador, la grabación y las capturas. Las 12 casillas tienen comprobación técnica.
- Para reproducir la entrega se empaquetan los archivos versionados y las evidencias del mismo recorrido. El ZIP excluye la configuración local de la base.
- Equipo: José Manuel figuraba como colaborador. GitHub confirmó el envío de las invitaciones a Darío y Ángel. La revisión de un compañero, la rotación en clase y la defensa en vivo quedan para sus autores.

- Prueba de caída de la base: el primer método cambiaba la configuración de un servidor en marcha y produjo un resultado inconsistente entre ejecuciones. La prueba ahora usa una segunda instancia temporal con configuración independiente para reproducir el fallo sin tocar la aplicación que usa Chrome.
