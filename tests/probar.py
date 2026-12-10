"""Pruebas con datos ficticios. Ejecutar contra una base de pruebas dedicada."""
from pathlib import Path
import subprocess
import os

raiz = Path(__file__).resolve().parents[1]
codigo = """require 'src/conexion.php';
foreach (['usuarios', 'eventos'] as $tabla) {
    conectar()->query("SELECT id FROM $tabla LIMIT 1");
}
echo 'PDO: usuarios y eventos accesibles.';"""
subprocess.run([os.environ.get("PHP_AGENDA","php"), "-r", codigo], cwd=raiz, check=True)
