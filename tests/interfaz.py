"""Demo y pruebas de interfaz en Chrome. En CI se graba el escritorio virtual con FFmpeg."""
from datetime import datetime, timedelta
from pathlib import Path
from zoneinfo import ZoneInfo
import os
import subprocess
import time
import uuid
from selenium import webdriver
from selenium.webdriver.common.by import By
from selenium.webdriver.common.keys import Keys
from selenium.webdriver.support.ui import Select, WebDriverWait

opciones = webdriver.ChromeOptions()
opciones.add_argument("--window-size=1366,850")
opciones.add_argument("--disable-dev-shm-usage")
opciones.add_argument("--no-first-run")
opciones.add_experimental_option("prefs", {"credentials_enable_service":False, "profile.password_manager_enabled":False, "translate.enabled":False})
opciones.add_argument("--lang=es")
opciones.set_capability("goog:loggingPrefs", {"browser": "ALL"})
navegador = webdriver.Chrome(options=opciones)
base = os.environ.get("AGENDA_URL", "http://127.0.0.1:8000")
correo = "demo-" + uuid.uuid4().hex[:8] + "@example.test"
clave = "Agenda-ficticia-2026"
evidencias = Path("evidencias")
evidencias.mkdir(exist_ok=True)
grabador = None

def campo(nombre):
    return navegador.find_element(By.NAME, nombre)

def pulsar(selector):
    navegador.find_element(By.CSS_SELECTOR, selector).click()

def enviar(ruta_destino):
    formulario = navegador.find_element(By.CSS_SELECTOR, "form[method='post']")
    errores = navegador.execute_script("return Array.from(arguments[0].elements).filter(e=>e.validity && !e.validity.valid).map(e=>[e.name,e.validationMessage])", formulario)
    assert not errores, errores
    navegador.execute_script("arguments[0].requestSubmit()", formulario)
    WebDriverWait(navegador,10).until(lambda d: ruta_destino in d.current_url)

def pausa():
    time.sleep(1.2)

def anchura(pixeles):
    navegador.execute_cdp_cmd("Emulation.setDeviceMetricsOverride", {
        "width":pixeles, "height":760, "deviceScaleFactor":1, "mobile":False})
    assert navegador.execute_script("return document.documentElement.scrollWidth <= innerWidth")
    assert navegador.execute_script("return [...document.querySelectorAll('button')].every(b => b.offsetHeight >= 44 && b.offsetWidth >= 44)")

try:
    if os.environ.get("DISPLAY"):
        grabador = subprocess.Popen(["ffmpeg","-loglevel","error","-y","-f","x11grab","-framerate","12",
            "-video_size","1366x850","-i",os.environ["DISPLAY"],"-c:v","libx264","-preset","ultrafast",
            "-pix_fmt","yuv420p","-movflags","+faststart",str(evidencias/"demo-agenda-aula.mp4")],stdin=subprocess.PIPE)
    navegador.get(base)
    navegador.find_element(By.TAG_NAME,"body").send_keys(Keys.TAB)
    assert navegador.switch_to.active_element.get_attribute("class") == "salto"
    assert navegador.execute_script("return getComputedStyle(document.activeElement).outlineStyle !== 'none'")
    navegador.switch_to.active_element.send_keys(Keys.ENTER)
    navegador.find_element(By.LINK_TEXT,"Crear cuenta").click()
    campo("nombre").send_keys("Estudiante de ejemplo")
    campo("correo").send_keys(correo)
    campo("clave").send_keys(clave)
    campo("confirmacion").send_keys(clave)
    pausa()
    enviar("/login.php")
    campo("correo").send_keys(correo)
    campo("clave").send_keys(clave)
    enviar("/agenda.php")
    WebDriverWait(navegador,10).until(lambda d:"Mi agenda" in d.title)
    pausa()
    navegador.find_element(By.LINK_TEXT,"Añadir evento").click()
    campo("titulo").send_keys("Práctica de accesibilidad")
    campo("asignatura").send_keys("Diseño de interfaces")
    Select(campo("tipo")).select_by_value("entrega")
    manana = (datetime.now(ZoneInfo("Europe/Madrid")) + timedelta(days=1)).strftime("%Y-%m-%d")
    navegador.execute_script("arguments[0].value = arguments[1]; arguments[2].value = '11:00';", campo("fecha"), manana, campo("hora"))
    assert campo("fecha").get_property("value") == manana
    assert campo("hora").get_property("value") == "11:00"
    pausa()
    enviar("/agenda.php")
    try:
        WebDriverWait(navegador,10).until(lambda d:"Mi agenda" in d.title)
    except Exception:
        print("Página tras guardar:", navegador.current_url, navegador.find_element(By.TAG_NAME,"main").text)
        print("Campos inválidos:", navegador.execute_script("return Array.from(document.querySelectorAll(':invalid')).map(e=>[e.name,e.validationMessage])"))
        raise
    assert "Próximo" in navegador.find_element(By.ID,"avisos").text
    Select(campo("tipo")).select_by_value("entrega")
    pulsar("form.filtros button")
    pausa()
    anchura(1366)
    navegador.save_screenshot(str(evidencias/"agenda-escritorio.png"))
    anchura(360)
    navegador.save_screenshot(str(evidencias/"agenda-movil.png"))
    navegador.execute_script("document.documentElement.style.zoom='200%'")
    assert navegador.execute_script("return document.documentElement.scrollWidth <= innerWidth")
    navegador.execute_script("document.documentElement.style.zoom=''")
    anchura(1366)
    navegador.find_element(By.LINK_TEXT,"Editar").click()
    campo("titulo").clear()
    campo("titulo").send_keys("Práctica de accesibilidad revisada")
    enviar("/agenda.php")
    pausa()
    pulsar(".acciones form button")
    assert "No tienes avisos" in navegador.find_element(By.ID,"estado-avisos").text
    Select(campo("estado")).select_by_value("completado")
    pulsar("form.filtros button")
    pausa()
    pulsar(".acciones form button")
    assert "Próximo" in navegador.find_element(By.ID,"avisos").text
    pausa()
    errores = [r for r in navegador.get_log("browser") if r["level"]=="SEVERE" and "favicon" not in r["message"]]
    assert not errores, errores
    print("Chrome: registro, teclado, acceso, alta, filtros, edición, completar y reabrir. Móvil 360, escritorio 1366 y zoom 200 %.")
    if grabador:
        grabador.communicate(input=b"q", timeout=20)
        assert grabador.returncode == 0
        grabador = None
    # Dejamos que el temporizador real detecte el fallo y después la recuperación.
    navegador.execute_script("window.consultaOriginal=window.fetch; window.fetch=()=>Promise.reject(new Error('prueba'))")
    WebDriverWait(navegador,75).until(lambda d:"No se han podido" in d.find_element(By.ID,"estado-avisos").text)
    assert navegador.find_element(By.ID,"avisos").text == ""
    navegador.execute_script("window.fetch=window.consultaOriginal")
    WebDriverWait(navegador,75).until(lambda d:"Próximo" in d.find_element(By.ID,"avisos").text)
    print("Dos actualizaciones periódicas reales: fallo visible y recuperación del panel.")
except Exception:
    print("Pantalla del fallo:", navegador.current_url, navegador.find_element(By.TAG_NAME,"body").text[:1500], flush=True)
    raise
finally:
    if grabador:
        grabador.communicate(input=b"q",timeout=20)
        if grabador.returncode != 0:
            raise RuntimeError("Falló la grabación del escritorio.")
    navegador.quit()
