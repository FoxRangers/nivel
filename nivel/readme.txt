=== Nivel ===
Versión: 1.1.0
Requiere WordPress: 6.3 o superior · PHP 7.4 o superior

Theme ligero para blogs de ingeniería y topografía, con bloque Clúster
compatible con el editor de bloques actual.

== INSTALACIÓN ==

1. Escritorio → Apariencia → Temas → Añadir nuevo → Subir tema.
2. Sube nivel.zip, pulsa "Instalar ahora" y luego "Activar".
3. Ve a Apariencia → Personalizar → "Opciones de Nivel" para colores, anuncios y diseño.
4. Apariencia → Menús: asigna tu menú a "Menú principal".
5. Apariencia → Widgets: añade lo que quieras a "Barra lateral" (si la dejas vacía, el
   contenido ocupa todo el ancho).

Consejo: antes de activarlo en tu web real, pruébalo con el botón "Vista previa en vivo".

== BLOQUE CLÚSTER ==

En el editor, pulsa "+" y busca "Clúster". En el panel derecho eliges:

- Origen: por categoría, por etiqueta, selección manual (busca por título),
  últimas entradas o páginas hijas de la página actual.
- Número de entradas, orden, columnas (1 a 4), cuadrícula o lista,
  mostrar/ocultar imagen y extracto.

La vista previa en el editor es exactamente lo que verá tu visitante.

== SHORTCODE (alternativa) ==

[cluster titulo="Curso de Topografía" categoria="topografia" numero="6" columnas="3"]
[cluster ids="12,45,78" estilo="lista"]
[cluster etiqueta="nivelacion,poligonal" orden="titulo" extracto="no"]
[cluster hijas="si"]

Opciones: titulo, categoria, etiqueta, ids, hijas, numero, columnas,
orden (fecha | actualizado | titulo | aleatorio | menu), extracto (si/no),
imagen (si/no), estilo (cuadricula/lista).

== CLÚSTERES ANTIGUOS (de Orbital u otro theme) ==

Al cambiar de theme, los bloques de clúster antiguos ya no estarían registrados.
Nivel intenta leer sus datos (IDs de entradas, categorías o etiquetas) y mostrarlos
con el nuevo diseño automáticamente. Revisa tus entradas principales: si alguna
no muestra el clúster, reemplázalo por el bloque "Clúster (Nivel)".

== DISEÑO TIPO ORBITAL (por defecto) ==

- Entradas a una columna ancha: texto de 1200 px, sin barra lateral.
- Imagen destacada centrada (máx. 1024 px).
- Botones cuadrados para compartir (Facebook, X/Twitter, LinkedIn, WhatsApp)
  bajo la imagen destacada.

Todo se cambia en Apariencia → Personalizar → Opciones de Nivel:
- "Diseño y entradas": ancho del texto, ancho de la imagen destacada,
  activar barra lateral.
- "Colores y tipografía": tamaño del texto y fuentes (Open Sans, Ubuntu, Lato…).
- "Botones para compartir": posición, estilo y redes (también Telegram y correo).

== QUÉ INCLUYE ==

- Bloque Clúster + shortcode [cluster]
- Entradas relacionadas automáticas (por etiquetas y categorías)
- Migas de pan con schema BreadcrumbList
- Meta descripción, Open Graph y schema Article (se desactiva solo si usas
  Yoast, Rank Math, AIOSEO, SEOPress o The SEO Framework)
- Espacios de anuncios: bajo cabecera, antes/dentro/después del contenido y barra lateral
- Casilla "Sin anuncios en esta página" en cada entrada
- Código en <head> para Analytics / AdSense
- Tiempo de lectura, fecha de actualización, menú móvil, buscador en cabecera
- Sin jQuery ni fuentes externas: carga muy rápida
