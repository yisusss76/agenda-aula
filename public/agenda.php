<?php
require_once __DIR__ . '/../src/autenticacion.php';
require_once __DIR__ . '/../src/eventos.php';
require_once __DIR__ . '/../templates/cabecera.php';
require_once __DIR__ . '/../src/avisos.php';
$ahora = new DateTimeImmutable();
$usuario = exigirUsuario();
$tipo = is_string($_GET['tipo'] ?? null) ? $_GET['tipo'] : '';
$estado = is_string($_GET['estado'] ?? null) ? $_GET['estado'] : 'pendiente';
$eventos = listarEventos($usuario, $tipo, $estado);
$avisos = avisosDeEventos(listarEventos($usuario), $ahora);
inicio('Mi agenda');
?>
<div class="titulo"><h1>Mi agenda</h1><a class="boton" href="/evento.php">Añadir evento</a></div>
<form method="get" class="filtros">
    <div><label for="tipo">Tipo</label><select name="tipo" id="tipo">
    <?php foreach (['' => 'Todos los tipos', 'examen' => 'Examen', 'entrega' => 'Entrega'] as $valor => $nombre): ?>
        <option value="<?= $valor ?>" <?= $tipo === $valor ? 'selected' : '' ?>><?= $nombre ?></option>
    <?php endforeach; ?></select></div>
    <div><label for="estado">Estado</label><select name="estado" id="estado">
    <?php foreach (['pendiente'=>'Pendientes', 'completado'=>'Completados', 'todos'=>'Todos los estados'] as $valor => $nombre): ?>
        <option value="<?= $valor ?>" <?= $estado === $valor ? 'selected' : '' ?>><?= $nombre ?></option>
    <?php endforeach; ?></select></div><button>Aplicar filtros</button>
</form>
<div class="distribucion"><section aria-label="Mis eventos">
<?php if (!$eventos): ?><p class="vacio">No hay eventos con estos filtros.</p><?php endif; ?>
<?php foreach ($eventos as $evento): ?>
    <article data-evento="<?= (int)$evento['id'] ?>">
        <p><?= texto($evento['asignatura']) ?> · <?= $evento['tipo'] === 'examen' ? 'Examen' : 'Entrega' ?></p>
        <h2><?= texto($evento['titulo']) ?></h2>
        <p class="estado"><?= $evento['estado'] === 'pendiente' ? 'Pendiente' : 'Completado' ?></p>
        <span class="etiqueta" data-aviso><?= texto(etiquetaAviso($evento['fecha_hora'], $evento['estado'], $ahora)) ?></span>
        <time><?= texto((new DateTimeImmutable($evento['fecha_hora']))->format('d/m/Y H:i')) ?></time>
        <p><?= texto($evento['descripcion']) ?></p>
        <div class="acciones"><a href="/evento.php?id=<?= (int)$evento['id'] ?>">Editar</a>
        <a href="/eliminar.php?id=<?= (int)$evento['id'] ?>">Eliminar</a>
        <form method="post" action="/acciones/cambiar-estado.php">
            <?= campoToken() ?><input type="hidden" name="id" value="<?= (int)$evento['id'] ?>">
            <input type="hidden" name="estado" value="<?= $evento['estado'] === 'pendiente' ? 'completado' : 'pendiente' ?>">
            <button><?= $evento['estado'] === 'pendiente' ? 'Completar' : 'Reabrir' ?></button>
        </form></div>
    </article>
<?php endforeach; ?>
</section>
<aside aria-labelledby="titulo-avisos"><h2 id="titulo-avisos">Avisos</h2>
<p>Eventos pendientes vencidos o que vencen en las próximas 48 horas.</p>
<p id="estado-avisos" role="status"><?= $avisos ? '' : 'No tienes avisos.' ?></p>
<ul id="avisos"><?php foreach ($avisos as $aviso): ?>
    <li><strong><?= texto($aviso['etiqueta']) ?></strong> · <?= texto($aviso['titulo']) ?></li>
<?php endforeach; ?></ul></aside></div>
<script src="/assets/js/agenda.js" defer></script>
<?php require __DIR__ . '/../templates/pie.php'; ?>
