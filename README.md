# FM-Santa-Mar-a-
Actuá como experto en diseño y desarrollo web. Necesito renovar la web de una radio FM de Mercedes, Buenos Aires. El sitio ya funciona, pero está desactualizado y desordenado. Quiero modernizar su estética, organizar contenidos, destacar lo importante y lograr una navegación simple, intuitiva y atractiva, sin perder su identidad.

---

## Maqueta de la nueva web (etapa 1)

Portada estática de **UDPlay 88.1 · FM Santa María**. Se abre con cualquier servidor local:

```
python3 -m http.server 8000   # y entrar a http://localhost:8000
```

- `index.html`, `css/style.css`, `js/app.js`: la página.
- `data/schedule.js`: grilla de programación 2026 (transcripta de la imagen; **falta confirmar con la radio**).
- `data/news.json`: noticias de respaldo; en línea se leen de la API de udplay.com.ar.
- WhatsApp de publicidad: completar `whatsapp` en `js/app.js` (CONFIG).
