<?php
require_once __DIR__ . '/../src/autenticacion.php';
require_once __DIR__ . '/../src/eventos.php';
require_once __DIR__ . '/../templates/cabecera.php';
$usuario = exigirUsuario();
$eventos = listarEventos($usuario);
inicio('Mi agenda');
?>
<div class="titulo"><h1>Mi agenda</h1><a class="boton" href="/evento.php">Añadir evento</a></div>
<section aria-label="Mis eventos">
<?php foreach ($eventos as $evento): ?>
    <article data-evento="<?= (int)$evento['id'] ?>">
        <p><?= texto($evento['asignatura']) ?> · <?= $evento['tipo'] === 'examen' ? 'Examen' : 'Entrega' ?></p>
        <h2><?= texto($evento['titulo']) ?></h2>
        <time><?= texto((new DateTimeImmutable($evento['fecha_hora']))->format('d/m/Y H:i')) ?></time>
        <p><?= texto($evento['descripcion']) ?></p>
        <div class="acciones"><a href="/evento.php?id=<?= (int)$evento['id'] ?>">Editar</a>
        <a href="/eliminar.php?id=<?= (int)$evento['id'] ?>">Eliminar</a></div>
    </article>
<?php endforeach; ?>
</section>
<?php require __DIR__ . '/../templates/pie.php'; ?>
