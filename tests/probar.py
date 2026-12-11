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
from urllib import request, parse, error
from http.cookiejar import CookieJar
from html import unescape
import re
import uuid

base = os.environ.get("AGENDA_URL", "http://127.0.0.1:8000")
correo = "demo-" + uuid.uuid4().hex + "@example.test"
clave = "Agenda-para-pruebas-2026"
def navegador():
    return request.build_opener(request.HTTPCookieProcessor(CookieJar()))
cliente = navegador()
def abrir(ruta, datos=None, sesion=None, esperado=200):
    peticion = request.Request(base + ruta, data=parse.urlencode(datos).encode() if datos is not None else None)
    try:
        respuesta = (sesion or cliente).open(peticion)
    except error.HTTPError as fallo:
        respuesta = fallo
    with respuesta:
        cuerpo = respuesta.read().decode()
        assert respuesta.status == esperado, (ruta, respuesta.status, cuerpo[:300])
        return cuerpo
def ficha(ruta, sesion=None):
    html = abrir(ruta, sesion=sesion)
    return re.search(r'name="token" value="([^"]+)"', html).group(1)
def registro(direccion, contrasena, confirmacion, sesion=None):
    return abrir("/acciones/registro.php", {"token":ficha("/registro.php",sesion), "correo":direccion, "clave":contrasena, "confirmacion":confirmacion, "nombre":"Estudiante de prueba"},sesion)
assert "12 caracteres" in registro(correo,"corta","corta")
assert "no coincide" in registro(correo,clave,"distinta")
assert "Cuenta creada" in registro(correo,clave,clave)
assert "ya está registrado" in registro(correo.upper(),clave,clave)
print("Registro válido y 3 rechazos correctos.")

def entrar(direccion, contrasena, sesion=None):
    return abrir("/acciones/acceso.php",{"token":ficha("/login.php",sesion), "correo":direccion, "clave":contrasena},sesion)
assert "Iniciar sesión" in abrir("/agenda.php")
assert "Revisa el correo" in entrar(correo,"incorrecta")
assert "Mi agenda" in entrar(correo,clave)
abrir("/acciones/salida.php", esperado=405)
abrir("/acciones/salida.php", {"token":"caducado"}, esperado=403)
abrir("/acciones/salida.php", {"token":ficha("/logout.php")})
assert "Iniciar sesión" in abrir("/agenda.php")
entrar(correo,clave)
print("Sesión privada, salida y protección de formularios correctas.")

def guardar(titulo="Entrega de prueba", fecha="2020-05-01", tipo="entrega", identificador="", sesion=None):
    return abrir("/acciones/guardar-evento.php", {"token":ficha("/evento.php",sesion), "id":identificador, "titulo":titulo, "asignatura":"DAW", "tipo":tipo, "fecha":fecha, "hora":"12:30","descripcion":"Material ficticio"},sesion)
fallo = guardar(fecha="2026-02-31")
assert "fecha y una hora válidas" in fallo and "Entrega de prueba" in fallo
assert "Campo obligatorio" in guardar(titulo="")
assert "la fecha ya ha pasado" in guardar()
print("Validación, conservación del formulario y fecha pasada correctas.")

def primer_id():
    return re.search(r'data-evento="([0-9]+)"',abrir("/agenda.php")).group(1)
identificador = primer_id()
assert "Entrega de prueba" in abrir("/evento.php?id="+identificador)
assert "Cambiada" in guardar(titulo="Cambiada",identificador=identificador)
assert "Confirmar eliminación" in abrir("/eliminar.php?id="+identificador)
assert "Cambiada" in abrir("/agenda.php")
otra = navegador()
otro_correo = "otro-" + correo
registro(otro_correo,clave,clave,otra)
entrar(otro_correo,clave,otra)
assert "Cambiada" not in abrir("/agenda.php",sesion=otra)
abrir("/evento.php?id="+identificador,sesion=otra,esperado=404)
abrir("/acciones/eliminar.php",{"id":identificador,"token":ficha("/logout.php",otra)},otra,404)
abrir("/acciones/guardar-evento.php",{"id":identificador,"token":ficha("/evento.php",otra),"titulo":"Cambio","asignatura":"Prueba","tipo":"examen","fecha":"2026-12-10","hora":"10:00"},otra,404)
assert "Cambiada" in abrir("/agenda.php")
abrir("/acciones/eliminar.php",{"id":identificador,"token":ficha("/eliminar.php?id="+identificador)})
assert "Cambiada" not in abrir("/agenda.php")
print("Edición, borrado confirmado y aislamiento de dos cuentas correctos.")
guardar("Entrega primera","2023-01-03")
guardar("Entrega segunda","2023-01-03")
guardar("Examen posterior","2024-01-01","examen")
listado=abrir("/agenda.php?tipo=entrega&estado=pendiente")
assert listado.index("Entrega primera") < listado.index("Entrega segunda")
assert "<h2>Examen posterior</h2>" not in listado
assert "No hay eventos" in abrir("/agenda.php?tipo=examen&estado=completado")
abrir("/acciones/salida.php", {"token":ficha("/logout.php")})
entrar(correo,clave)
assert "Entrega primera" in abrir("/agenda.php")
print("Persistencia tras salir, orden estable, combinación de filtros y estado vacío correctos.")

import json
avisos = json.loads(abrir("/api/avisos.php"))
assert any(a["titulo"]=="Entrega primera" and a["etiqueta"]=="Vencido" for a in avisos)
assert json.loads(abrir("/api/avisos.php",sesion=otra)) == []
abrir("/api/avisos.php",sesion=navegador(),esperado=401)
print("API de avisos autenticada y limitada a la cuenta.")

evento = primer_id()
def cambiar(estado):
    return abrir("/acciones/cambiar-estado.php",{"token":ficha("/logout.php"),"id":evento,"estado":estado})
assert "Evento completado" in cambiar("completado")
assert "<h2>Entrega primera</h2>" not in abrir("/agenda.php")
assert "<h2>Entrega primera</h2>" in abrir("/agenda.php?estado=completado")
assert not any(str(a["id"])==evento for a in json.loads(abrir("/api/avisos.php")))
assert "Evento reabierto" in cambiar("pendiente")
assert any(str(a["id"])==evento for a in json.loads(abrir("/api/avisos.php")))
print("Completar y reabrir recalculan agenda y avisos.")

# Instancia desechable que puede abrir formularios, pero carece de base de datos.
if os.environ.get("GITHUB_ACTIONS") == "true":
    import shutil
    import socket
    import tempfile
    import time

    direccion_normal = base
    with tempfile.TemporaryDirectory() as carpeta:
        copia = Path(carpeta)
        for nombre in ["public", "src", "templates"]:
            shutil.copytree(raiz / nombre, copia / nombre)
        (copia / "config").mkdir()
        (copia / "config/config.local.php").write_text(
            "<?php return ['host'=>'127.0.0.1','puerto'=>1,'base'=>'agenda_aula','usuario'=>'agenda_app','clave'=>'ficticia'];",
            encoding="utf-8")
        with socket.socket() as reserva:
            reserva.bind(("127.0.0.1", 0))
            puerto = reserva.getsockname()[1]
        servidor = subprocess.Popen([os.environ.get("PHP_AGENDA","php"),"-S",f"127.0.0.1:{puerto}","-t","public"],
            cwd=copia, stdout=subprocess.DEVNULL, stderr=subprocess.DEVNULL)
        try:
            base = f"http://127.0.0.1:{puerto}"
            for intento in range(30):
                try:
                    token_formulario = ficha("/evento.php")
                    break
                except error.URLError:
                    if intento == 29: raise
                    time.sleep(0.1)
            pantalla = abrir("/acciones/guardar-evento.php", {"token":token_formulario, "titulo":"Entrega sin conexión",
                "asignatura":"DIW","tipo":"entrega","fecha":"2027-01-19","hora":"12:30"})
            assert "No se ha podido guardar" in pantalla and "Entrega sin conexión" in pantalla
            assert "Evento guardado." not in pantalla
        finally:
            base = direccion_normal
            servidor.terminate()
            servidor.wait()
    assert "<h2>Entrega sin conexión</h2>" not in abrir("/agenda.php")
    print("Fallo de guardado: se conservó el formulario y no se insertó el evento.")
