<?php
require_once __DIR__ . '/../src/autenticacion.php';
require_once __DIR__ . '/../src/eventos.php';
require_once __DIR__ . '/../templates/cabecera.php';
$usuario = exigirUsuario();
if (!isset($datos) && isset($_GET['id'])) {
    $datos = obtenerEvento($usuario, (int)$_GET['id']);
    $datos['fecha'] = substr($datos['fecha_hora'], 0, 10);
    $datos['hora'] = substr($datos['fecha_hora'], 11, 5);
}
$datos ??= [];
$errores ??= [];
inicio('Evento');
?>
<a href="/agenda.php">Volver a mi agenda</a><h1><?= empty($datos['id']) ? 'Añadir evento' : 'Editar evento' ?></h1>
<form method="post" action="/acciones/guardar-evento.php">
    <?= campoToken() ?>
    <input type="hidden" name="id" value="<?= texto($datos['id'] ?? '') ?>">
    <?php entrada('titulo','Título',$datos,$errores,'text',100); ?>
    <?php entrada('asignatura','Asignatura',$datos,$errores,'text',80); ?>
    <label for="tipo">Tipo</label><select required name="tipo" id="tipo">
        <option value="examen">Examen</option><option value="entrega" <?= ($datos['tipo'] ?? '') === 'entrega' ? 'selected' : '' ?>>Entrega</option>
    </select>
    <?php if (isset($errores['tipo'])): ?><small class="error"><?= texto($errores['tipo']) ?></small><?php endif; ?>
    <?php entrada('fecha','Fecha',$datos,$errores,'date'); ?>
    <?php entrada('hora','Hora (Madrid)',$datos,$errores,'time'); ?>
    <label for="descripcion">Descripción (opcional)</label>
    <textarea id="descripcion" name="descripcion" maxlength="500"><?= texto($datos['descripcion'] ?? '') ?></textarea>
    <?php if (isset($errores['descripcion'])): ?><small class="error"><?= texto($errores['descripcion']) ?></small><?php endif; ?>
    <?php if (isset($errores['guardar'])): ?><p role="alert"><?= texto($errores['guardar']) ?></p><?php endif; ?>
    <button>Guardar evento</button>
</form>
<?php require __DIR__ . '/../templates/pie.php'; ?>
