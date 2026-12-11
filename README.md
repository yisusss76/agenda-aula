# Agenda Aula

Agenda privada de exámenes y entregas de **Los Mugiwara** · Jesús Godino Sánchez, Darío Reyes, José Manuel Reyes y Ángel Rosales. Cada estudiante puede organizar sus fechas, filtrarlas, consultar avisos y marcar lo terminado. Los avisos se actualizan dentro de la web cada minuto.

## Estado de la práctica 3

**Desarrollo completado.** Las 12 tareas del plan están verificadas y las cinco historias de usuario pasaron las pruebas por HTTP y en Chrome. La presentación, el guion para los cuatro integrantes y la grabación de respaldo están preparados para la defensa. [Resultados de las pruebas](https://github.com/yisusss76/agenda-aula/actions/runs/48729533353)

José Manuel Reyes ha revisado el proyecto, según confirma el equipo. La revisión técnica de Codex recoge dos mejoras para la agenda. [Ver la revisión técnica](https://github.com/yisusss76/agenda-aula/pull/1#pullrequestreview-6294344064)

## Preparar el equipo

PHP **8.3.x** con **pdo_mysql** y **mbstring**, MySQL **8.4.x**, Git 2.x y navegador. El entorno de referencia ejecutó PHP **8.3.6** y MySQL **8.4.13**. Git local **2.52.0.windows.1**. La aplicación funciona sin Composer, npm ni compilación. En Windows, ejecuta desde PowerShell con php, mysql y git en PATH. Comprueba las versiones antes de la demo.

```powershell
php --version
php -m
mysql --version
git --version
git clone --branch feat/agenda-aula https://github.com/yisusss76/agenda-aula.git
cd agenda-aula
Copy-Item config/config.example.php config/config.local.php
```

Con MySQL iniciado abre el cliente con `mysql -u root -p`. Desde la carpeta del proyecto ejecuta estas instrucciones dentro del cliente. Elige una contraseña local al crear el usuario. En una instalación ya preparada basta con reutilizar la base y el usuario.

```sql
CREATE DATABASE IF NOT EXISTS agenda_aula CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE agenda_aula;
SOURCE database/schema.sql;
CREATE USER 'agenda_app'@'127.0.0.1' IDENTIFIED BY 'SUSTITUIR_POR_TU_CLAVE';
GRANT SELECT, INSERT, UPDATE, DELETE ON agenda_aula.* TO 'agenda_app'@'127.0.0.1';
```

Edita `config/config.local.php` e introduce esa misma clave. El fichero está excluido de Git. La aplicación se conecta a 127.0.0.1:3306 con agenda_app. Las fechas se interpretan en Europe/Madrid.

## Arrancar y usar

```powershell
php -S 127.0.0.1:8000 -t public
```

Abre **http://127.0.0.1:8000**, pulsa **Crear cuenta** y usa un correo ficticio y una contraseña de al menos 12 caracteres. Añade una entrega para mañana, aplica los filtros y prueba **Completar** y **Reabrir**. Para salir usa **Cerrar sesión**. Ctrl+C detiene el servidor local.

## Verificar

GitHub Actions crea una base efímera, carga el esquema, arranca PHP, prueba las cinco historias por HTTP y recorre el flujo en Chrome. Para repetir la parte funcional en tu ordenador, usa una **base de pruebas dedicada** con el esquema cargado y apunta tu configuración local a ella. Los tests crean dos cuentas nuevas cada vez. Arranca la web y abre otra terminal en la raíz.

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName }
php tests/limites.php
py -3 tests/probar.py
```

Para probar la interfaz a mano, usa [los casos de clase](tests/casos-manuales.md). La prueba automática de Chrome y la grabación se ejecutan en el entorno de GitHub con las herramientas de pruebas definidas en [.github/workflows/pruebas.yml](.github/workflows/pruebas.yml). Al abrir una ejecución correcta, baja a **Artifacts → demo-agenda-aula** y descomprime el MP4 y las dos capturas.

## Para la entrega

- [Plan y comprobaciones](plan.md) · [Diario](DIARIO.md) · [Skills utilizadas](SKILLS.md) · [Resultados](tests/resultados.md).
- [Presentación para proyectar](defensa/presentacion.html). Abre la copia descargada en un navegador y avanza con las flechas.
- [Guion de los cuatro integrantes](defensa/guion.md). Incluye los cinco minutos de demo y las rutas del código.
- [Historial de la rama](https://github.com/yisusss76/agenda-aula/commits/feat/agenda-aula/).

## Material de la fase anterior

[Entrevistas simuladas](defensa/entrevistas-simuladas.md). Sirven para ensayar el razonamiento en la defensa. La prueba externa del desarrollador nuevo y las entrevistas a estudiantes reales siguen pendientes.

[Descargar la grabación MP4 y las capturas de la demo verificada](https://github.com/yisusss76/agenda-aula/actions/runs/48622135589/artifacts/16444140218). GitHub pide entrar con una cuenta que tenga acceso al repositorio privado.

## ZIP de entrega
En la ejecución correcta de GitHub Actions, **Agenda-Aula-entrega** reúne el código, la documentación y la carpeta `defensa/evidencias` con el vídeo y las dos capturas de esa ejecución. Descomprime el ZIP antes de abrir la presentación. Para la aplicación, sigue los pasos de instalación desde la carpeta que contiene este README. El historial por tarea se consulta en GitHub.
