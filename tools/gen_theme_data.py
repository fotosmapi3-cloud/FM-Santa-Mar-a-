"""Genera wp-theme/udplay/inc/default-data.php a partir de data/schedule.js y data/sponsors.json
(datos iniciales que el tema carga solo la primera vez que se activa)."""
import json, re, os
R = os.path.join(os.path.dirname(__file__), '..')
js = open(os.path.join(R, 'data/schedule.js'), encoding='utf-8').read()
slots = []
for m in re.finditer(r'\{\s*days:\s*\[([\d,\s]+)\],\s*start:\s*([\d.]+),\s*end:\s*([\d.]+),\s*name:\s*"([^"]+)"(?:,\s*host:\s*"([^"]*)")?', js):
    slots.append(dict(days=[int(x) for x in m.group(1).split(',')], start=float(m.group(2)), end=float(m.group(3)), name=m.group(4), host=m.group(5) or ''))
spons = json.load(open(os.path.join(R, 'data/sponsors.json'), encoding='utf-8'))

def php(v):
    if isinstance(v, bool): return 'true' if v else 'false'
    if isinstance(v, (int, float)): return repr(int(v)) if float(v).is_integer() else repr(v)
    if isinstance(v, list): return '[' + ', '.join(php(x) for x in v) + ']'
    if isinstance(v, dict): return '[' + ', '.join('%s => %s' % (php(k), php(x)) for k, x in v.items()) + ']'
    return "'" + str(v).replace('\\', '\\\\').replace("'", "\\'") + "'"

out = ["<?php", "// Archivo generado por tools/gen_theme_data.py. Son los datos iniciales (se cargan una sola vez).", "if (!defined('ABSPATH')) exit;", "", "function udp_default_slots() {", "\treturn ["]
for s in slots: out.append('\t\t' + php(s) + ',')
out += ["\t];", "}", "", "function udp_default_sponsors() {", "\treturn ["]
for s in spons:
    form = 'redondo' if s.get('round') else ('ancho' if s.get('wide') else 'normal')
    out.append('\t\t' + php(dict(name=s['name'], file=os.path.basename(s['logo']), form=form, color=s.get('bleed', ''))) + ',')
out += ["\t];", "}", ""]
open(os.path.join(R, 'wp-theme/udplay/inc/default-data.php'), 'w', encoding='utf-8').write('\n'.join(out))
print(len(slots), 'franjas;', len(spons), 'auspiciantes')
