# FM-Santa-Mar-a-
Actuá como experto en diseño y desarrollo web. Necesito renovar la web de una radio FM de Mercedes, Buenos Aires. El sitio ya funciona, pero está desactualizado y desordenado. Quiero modernizar su estética, organizar contenidos, destacar lo importante y lograr una navegación simple, intuitiva y atractiva, sin perder su identidad.

---

## Maqueta de la nueva web (etapa 1)

Portada estática de **UDPlay 88.1 · FM Santa María**. Se abre con cualquier servidor local:

```
python3 -m http.server 8000   # y entrar a http://localhost:8000
```

- `index.html`, `css/style.css`, `js/app.js`: la página.
- `data/schedule.js`: grilla de programación 2026 (según el listado enviado por la radio).
- `data/news.json`: noticias de respaldo; en línea se leen de la API de udplay.com.ar.
- WhatsApp de publicidad: completar `whatsapp` en `js/app.js` (CONFIG).

## Tema de WordPress

En `wp-theme/` está el tema para pasar este diseño a la web real (udplay.com.ar):
- `wp-theme/udplay.zip` → se sube desde *Apariencia → Temas → Añadir nuevo → Subir tema*.
- `wp-theme/LEEME-INSTALACION.md` → guía paso a paso (copia de seguridad, vista previa, activar, cómo actualizar cada cosa).
- `wp-theme/udplay/` → código fuente del tema. Si se cambia algo, volver a generar el `.zip` (carpeta `udplay/` en la raíz del zip).
- `tools/gen_theme_data.py` → regenera los datos iniciales (programación y auspiciantes) a partir de `data/`.
