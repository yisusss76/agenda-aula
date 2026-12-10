# Defensa · 15 minutos

Preparad una terminal en la raíz, MySQL en marcha y el navegador cerrado o en blanco. La configuración local debe estar lista. Descargad el MP4 desde la ejecución de GitHub indicada en resultados.md y abridlo una vez sin conexión antes de ir a clase. Los datos que ve el profesor son ficticios.

| Tiempo | Quién | Qué enseñar y qué decir |
|---|---|---|
| 0:00–2:00 | Jesús | **Problema y usuarios.** «¿Qué día era el examen? Esa pregunta nos llevó a elegir el olvido de fechas. En la práctica anterior le dimos 12 de 15 en nuestra priorización. Cada alumno apunta sus propias fechas y puede consultarlas desde el móvil». Explica que las entrevistas preparadas son simuladas y que la validación externa queda pendiente. |
| 2:00–5:00 | Darío | **AGENTS.md.** Abre las reglas de trabajo. Explica por qué el agente toma una sola tarea, comprueba el criterio y registra un commit. Enseña la regla añadida tras el fallo de MySQL. Un ping local había dado el arranque por terminado mientras la conexión que usa la aplicación aún fallaba. Ahora se exige una consulta TCP. |
| 5:00–8:00 | José Manuel | **Plan y proceso.** Abre plan.md y el historial de la rama. Enseña las 12 tareas planificadas y sus comprobaciones. Como caso correcto, abre T8 y señala el límite de 48 horas. Como incidencia, compara la prueba roja 48512779136 con la verde 48512966132 y explica qué se cambió. |
| 8:00–10:00 | Ángel | **Skills.** Abre SKILLS.md y una carpeta con su SKILL.md. Explica qué se mira con formularios, fechas e interfaz. Enseña tests/limites.php. «Si reiniciamos la prueba dentro de seis meses seguirá probando exactamente las mismas fronteras porque fija el reloj». |
| 10:00–15:00 | Los cuatro | **Demo en directo.** Seguid los pasos de abajo y enseñad el resultado en pantalla tras cada uno. |

## Los cinco minutos de demo

1. **Jesús, 1 min.** Ejecuta `php -S 127.0.0.1:8000 -t public`, abre la dirección del README, crea una cuenta nueva con correo ficticio y entra. Se ve una agenda vacía.
2. **Darío, 1 min 15 s.** Crea «Entrega de DIW» para mañana a las 11:00 y un examen posterior a tres días. El panel muestra la entrega como próxima. Edita el título para demostrar que se guardó.
3. **José Manuel, 1 min 15 s.** Muestra la lista ordenada. Combina tipo entrega y estado pendiente. Explica cómo cambia lo que se ve aunque los registros sigan en la base.
4. **Ángel, 1 min 30 s.** Completa la entrega. Abre Completados y reábrela. Se recupera el aviso. Enseña la confirmación de borrado y cancela. Recarga para demostrar persistencia y cierra sesión.

## Si el profesor señala una función

| Pregunta | Archivo para abrir | Qué explicar en una frase |
|---|---|---|
| ¿Cómo identifica al estudiante? | src/autenticacion.php y public/acciones/acceso.php | La sesión conserva el identificador de usuario tras verificar la contraseña. |
| ¿Qué impide que una cuenta vea los eventos de otra? | src/eventos.php | Cada búsqueda y escritura usa el identificador del evento y el propietario de la sesión. |
| ¿Por qué 48 horas exactas cuentan? | src/avisos.php | Se resta la hora actual a la del evento y se incluye la frontera de 172800 segundos. |
| ¿Cómo se refresca el panel? | public/assets/js/agenda.js y public/api/avisos.php | El navegador consulta la API, reconstruye los avisos y vuelve a programar la actualización. |
| ¿Dónde se conserva lo completado? | public/acciones/cambiar-estado.php y database/schema.sql | Cambia el estado de la misma fila. El filtro y los avisos se recalculan a partir de ese estado. |

La rotación del equipo, la revisión por otra persona y la exposición se deben registrar cuando ocurran.

## Evidencias antes de exponer

En GitHub abrid el enlace de pruebas que acompaña a cada tarea del plan. En una ejecución correcta, el paso **Preparar y probar** muestra el resultado de las pruebas por HTTP y del navegador. La grabación de respaldo contiene el recorrido automatizado con datos de ejemplo. Para la demo evaluable, el equipo hará esos pasos en vivo.
