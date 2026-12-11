# Plan de Agenda Aula
Cada casilla registra la comprobación técnica del agente. La revisión de otro integrante y la aceptación en clase se anotan por separado en DIARIO.md.
## Preparación
- [x] T1. Arrancar la página inicial (H1). Aceptación: HTTP 200 y título Agenda Aula.
  - Comprobado: La página inicial respondió correctamente mediante HTTP con PHP 8.3 y MySQL 8.4 disponible · [ejecución 48512372144](https://github.com/yisusss76/agenda-aula/actions/runs/48512372144).
## Datos
- [x] T2. Crear el esquema y la conexión (H1–H5). Aceptación: conectar con PDO y consultar las dos tablas.
  - Comprobado: PDO consulta usuarios y eventos tras cargar el esquema en MySQL 8.4 · [ejecución 48512581229](https://github.com/yisusss76/agenda-aula/actions/runs/48512581229).
## Funcionalidades
- [x] T3. Registrar estudiantes (H1). Aceptación: registro válido y rechazo de correo repetido, contraseña corta y confirmación distinta.
  - Comprobado: Registro válido y rechazo de duplicado, contraseña corta y confirmación distinta · [ejecución 48512966132](https://github.com/yisusss76/agenda-aula/actions/runs/48512966132).
- [x] T4. Abrir y cerrar sesiones (H1). Aceptación: acceso correcto, redirección de visitante y salida por POST.
  - Comprobado: Inicio y cierre de sesión, acceso protegido y rechazo de método o token inválidos · [ejecución 48513173562](https://github.com/yisusss76/agenda-aula/actions/runs/48513173562).
- [x] T5. Crear eventos (H2). Aceptación: guardar una entrega, conservar entradas inválidas y admitir fechas pasadas con advertencia.
  - Comprobado: La aplicación guarda una entrega pasada con advertencia, conserva el formulario y rechaza fechas imposibles · [ejecución 48513335716](https://github.com/yisusss76/agenda-aula/actions/runs/48513335716).
- [x] T6. Editar y eliminar con confirmación (H2). Aceptación: corregir un evento propio y confirmar expresamente su borrado.
  - Comprobado: Dos cuentas ficticias comprueban edición, aislamiento y borrado con confirmación · [prueba 48619758608](https://github.com/yisusss76/agenda-aula/actions/runs/48619758608).
- [x] T7. Listar y filtrar (H3). Aceptación: orden por fecha e id, filtros combinados y mensaje vacío.
  - Comprobado: La agenda conserva los datos y combina tipo y estado con orden estable y resultado vacío · [prueba 48620002826](https://github.com/yisusss76/agenda-aula/actions/runs/48620002826).
- [x] T8. Calcular avisos (H4). Aceptación: comprobar +49 h, +48 h, +24 h, 0 h y −1 min con reloj fijo.
  - Comprobado: Un reloj fijo valida −1 min, 0 h, +24 h, +48 h y +49 h, también para eventos completados y con cambio de hora · [prueba 48620242101](https://github.com/yisusss76/agenda-aula/actions/runs/48620242101).
- [x] T9. Refrescar el panel (H4). Aceptación: la API autentica al usuario y el cliente actualiza cada 60 segundos.
  - Comprobado: La API responde con avisos propios, rechaza visitantes y la agenda programa la actualización a 60 segundos · [prueba 48620473208](https://github.com/yisusss76/agenda-aula/actions/runs/48620473208).
- [x] T10. Completar y reabrir (H5). Aceptación: el evento sale de pendientes y deja de generar aviso hasta que se reabre.
  - Comprobado: Completar quita el aviso y conserva el evento en Completados; reabrir lo devuelve a pendientes y recupera su aviso · [prueba 48620771536](https://github.com/yisusss76/agenda-aula/actions/runs/48620771536).
## Diseño y cierre
- [x] T11. Adaptar la interfaz (H1–H5). Aceptación: probar móvil y escritorio, foco visible y botones de 44 px.
  - Comprobado: Chrome recorrió las cinco historias, comprobó teclado, zoom, dimensiones y fallos de refresco y guardó el vídeo y las capturas · [prueba 48622135589](https://github.com/yisusss76/agenda-aula/actions/runs/48622135589).
- [x] T12. Preparar la defensa y el arranque (H1–H5). Aceptación: instrucciones reproducibles, guion de 15 minutos y casos de prueba para el equipo.
  - Comprobado: desde una copia limpia se cargó MySQL, arrancó el servidor PHP y pasaron los casos por HTTP y en Chrome. El control de entrega verificó los enlaces, las cinco diapositivas y el guion para cuatro personas. [Ejecución 48622702700](https://github.com/yisusss76/agenda-aula/actions/runs/48622702700).
