"""Comprobaciones del material de defensa y de los enlaces relativos del README."""
from pathlib import Path
import re
from html.parser import HTMLParser

raiz = Path(__file__).resolve().parents[1]
for destino in re.findall(r'\]\(([^)]+)\)', (raiz/"README.md").read_text(encoding="utf-8")):
    if "://" not in destino:
        assert (raiz/destino).is_file(), destino
plan = (raiz/"plan.md").read_text(encoding="utf-8")
assert len(re.findall(r"^- \[[ x]\] T\d+\.", plan, re.M))==12
assert len(list((raiz/"skills").glob("*/SKILL.md")))>=3
class Diapositivas(HTMLParser):
    def __init__(self):
        super().__init__()
        self.total = 0
    def handle_starttag(self, tag, attrs):
        if tag == "section":
            self.total += 1
presentacion = Diapositivas()
presentacion.feed((raiz/"defensa/presentacion.html").read_text(encoding="utf-8"))
assert presentacion.total == 5
guion = (raiz/"defensa/guion.md").read_text(encoding="utf-8")
assert all(nombre in guion for nombre in ["Jesús", "Darío", "José Manuel", "Ángel"])
print("README, 12 tareas, tres skills, cinco diapositivas y guion de cuatro integrantes comprobados.")
