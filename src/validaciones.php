<?php
function validarEvento(array &$datos): array
{
    $errores = [];
    foreach (['titulo' => 100, 'asignatura' => 80] as $campo => $limite) {
        if ($datos[$campo] === '' || mb_strlen($datos[$campo]) > $limite) {
            $errores[$campo] = 'Campo obligatorio de hasta ' . $limite . ' caracteres.';
        }
    }
    if (!in_array($datos['tipo'], ['examen','entrega'], true)) {
        $errores['tipo'] = 'Selecciona examen o entrega.';
    }
    $momento = $datos['fecha'] . ' ' . $datos['hora'];
    $fecha = DateTimeImmutable::createFromFormat('!Y-m-d H:i', $momento);
    if (!$fecha || $fecha->format('Y-m-d H:i') !== $momento || $fecha->format('Y') < 1000) {
        $errores['fecha'] = 'Introduce una fecha y una hora válidas en Madrid.';
    } else {
        $datos['fechaSql'] = $fecha->format('Y-m-d H:i:s');
    }
    if (mb_strlen($datos['descripcion']) > 500) {
        $errores['descripcion'] = 'Máximo 500 caracteres.';
    }
    return $errores;
}
