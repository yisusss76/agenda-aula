<?php
require_once __DIR__ . '/../src/autenticacion.php';
require_once __DIR__ . '/../src/eventos.php';
require_once __DIR__ . '/../templates/cabecera.php';
$evento = obtenerEvento(exigirUsuario(), (int)($_GET['id'] ?? 0));
inicio('Confirmar eliminación');
?><h1>¿Eliminar este evento?</h1><p><?= texto($evento['titulo']) ?> · <?= texto($evento['asignatura']) ?></p>
<form action="/acciones/eliminar.php" method="post"><?= campoToken() ?><input type="hidden" name="id" value="<?= (int)$evento['id'] ?>"><button>Confirmar eliminación</button></form>
<a href="/agenda.php">Cancelar y volver</a>
<?php require __DIR__ . '/../templates/pie.php'; ?>
