# Tema UDPlay 88.1 para WordPress — guía de instalación

Archivo a instalar: **`udplay.zip`** (en esta misma carpeta).

## Antes de empezar (5 minutos, no te lo saltees)

1. Entrá al panel: `udplay.com.ar/wp-admin`.
2. **Copia de seguridad:** menú *All-in-One WP Migration → Exportar → Exportar a → Archivo*. Descargá el archivo `.wpress` a tu computadora y guardalo. Con eso se puede volver todo atrás.
3. Si tu hosting tiene "staging" (sitio de pruebas), mejor: hacé todo primero ahí.

## Instalar

1. *Apariencia → Temas → Añadir nuevo → Subir tema*.
2. Elegí `udplay.zip` → **Instalar ahora**.
3. **No lo actives todavía.** Tocá *Vista previa en vivo* para verlo funcionando sin que lo vea el público.
4. Si te gusta, tocá **Activar**.

Al activarlo por primera vez, el tema carga solo:
- las páginas **Noticias** y **Programación** (si ya tenías páginas con esos nombres, las reutiliza para no perder los enlaces);
- la grilla completa de programas;
- los 27 auspiciantes con sus logos.

Esto se hace una sola vez. Si después borrás o cambiás algo, no se vuelve a cargar.

## Cómo se actualiza cada cosa

| Qué | Dónde | Cómo |
|---|---|---|
| **Noticias** | *Entradas → Añadir nueva* | Igual que siempre: título, texto, categoría y **imagen destacada**. Aparece sola en la portada y en Noticias. |
| **Videos de YouTube** | — | Automático. Se leen solos del canal cada ~30 minutos. |
| **Programación** | Menú *Programación* | Cada fila es una franja (programa + días + horario). Para cambiar un horario, editás la franja. Para un programa nuevo, *Añadir franja horaria*. |
| **Auspiciantes** | Menú *Auspiciantes* | *Añadir auspiciante*: nombre + logo (en "Logo", a la derecha). Elegí la forma (normal, ancho o redondo). El orden se cambia con «Orden». Para sacar uno, a la papelera. |
| **WhatsApp, redes, canal de YouTube** | *Ajustes → UDPlay* | Se cambian ahí sin tocar código. |

## Si algo sale mal

- *Apariencia → Temas*: activá de nuevo el tema anterior. La web vuelve a verse como antes (las noticias no se tocan).
- Si algo más se rompió: *All-in-One WP Migration → Importar* y subís el archivo de la copia de seguridad.

## Detalles técnicos

- Requiere WordPress 6.0+ y PHP 7.4+.
- Los videos se traen del RSS público del canal (`youtube.com/feeds/videos.xml`). Si el hosting bloqueara conexiones salientes, el tema muestra la última lista guardada o una lista de respaldo incluida.
- Con WP Super Cache puede tardar unos minutos en verse una nota nueva en la portada; si molesta, se baja el tiempo de caché.
- La hora de "Ahora / Después" se calcula siempre con horario de Argentina, sin importar la zona horaria configurada en WordPress.
