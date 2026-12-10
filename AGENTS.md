# Agenda Aula · Los Mugiwara
## Proyecto y alcance
Jesús Godino, Darío Reyes, José Manuel Reyes y Ángel Rosales. Un estudiante accede desde móvil u ordenador para organizar su agenda privada. H1 cuenta y sesión, H2 crear/editar/eliminar, H3 lista con filtros, H4 avisos internos, H5 completar/reabrir. Fuera de alcance: profesores, cuentas compartidas, push, correo, IA, adjuntos, pagos, sincronización externa, recuperación automática y modo sin conexión.
## Tecnologías y datos
PHP 8.3.x, PDO MySQL, MySQL 8.4.x InnoDB utf8mb4, HTML5, CSS3, JS ES2020 y Git 2.x. Sin paquetes en la aplicación. usuarios(id, nombre, correo único normalizado, contrasena_hash, creado_en); eventos(id, usuario_id FK restrictiva, titulo, asignatura, tipo, fecha_hora, descripcion, estado, creado_en, actualizado_en). Índice por propietario, estado y fecha. Calcular avisos en Europe/Madrid según diferencia de segundos; límites 0 y 48 h incluidos.
## Carpetas y diseño
public/ contiene páginas, acciones/ POST, api/avisos.php y assets/. src/ contiene conexión, validación, autenticación, eventos y avisos. templates/ contiene los elementos comunes. config/ guarda el ejemplo y la copia privada. database/ contiene esquema y permisos, tests/ pruebas y resultados. Móvil primero, Arial 16 px, fondo #F8FAFC, texto #0F172A y botones #1E3A5F. Desde 768 px separar agenda y avisos. Controles de 44 px, etiquetas visibles, estado escrito, navegación por teclado y zoom 200 %.
## Código y seguridad
Variables y funciones en español camelCase sin tildes; ficheros en minúsculas con guiones; campos SQL snake_case. Cuatro espacios y UTF-8. Validar en servidor, mantener campos al fallar, escapar HTML y usar PDO preparado, contraseñas hash y CSRF en POST. Obtener usuario de la sesión en toda operación. Prohibido guardar secretos, usar datos reales, modificar por GET, exponer errores internos o usar root desde la app.
## Flujo y terminado
1. Lee plan.md y ejecuta la primera casilla pendiente, una por vez.
2. Antes de programar explica en dos o tres frases qué harás y qué archivos tocarás.
3. Arranca con php -S 127.0.0.1:8000 -t public y comprueba el criterio en la web. Para la instalación consulta README.md. PHP no requiere compilación. Comprueba php -v, php -m y mysql --version.
4. Repite la batería de regresión disponible y comprueba la sintaxis con php -l en cada fichero PHP.
5. Marca la casilla solo al pasar el criterio y registra qué comprobaste.
6. Haz un commit por tarea en feat/nombre-tarea o fix/nombre-error con feat:, fix:, test: o docs:. Integra en main tras revisión de otro integrante.
7. Si el mismo fallo persiste tras tres intentos, detente, deja la casilla pendiente y explícala.
8. Pregunta si hay decisiones fuera de esta ficha y del plan.
9. Pide permiso para instalar dependencias o cambiar tecnologías.
El equipo abre la aplicación, comprueba los resultados, anota la revisión y acepta o reabre la tarea. Debe validar privacidad, persistencia, escritorio, móvil, errores y regresión antes de cerrar. Documenta incidencias y reglas que se aclaren en commits identificables.
## Skills
Lee skills/validar-formularios/SKILL.md en T3–T6, skills/revisar-avisos/SKILL.md en T8–T10 y skills/revisar-interfaz/SKILL.md en T11.
## Ajuste tras una prueba real
Antes de lanzar pruebas de la app, espera a que el usuario de pruebas ejecute SELECT 1 por TCP en la base objetivo. Un ping local puede responder durante el arranque provisional de MySQL.

## Comandos de regresión
Desde la raíz, ejecuta `php tests/limites.php` y, con el servidor y la base de pruebas en marcha, `python tests/probar.py`. En Windows utiliza también `py -3 tests/probar.py`. Comprueba los documentos con `python tests/comprobar-entrega.py`. El flujo de GitHub ejecuta la misma batería y la prueba de interfaz. Espera al resultado de la navegación después de enviar un formulario antes de verificar la pantalla siguiente.
