Autor: Adrian Guinea Perez

RESUMEN
-------
Lietuva Travel v6.2 (Graph Inductor Edition) es una aplicacion web de
planificacion de viajes a destinos lituanos (Vilnius, Kaunas, Klaipeda)
que utiliza conceptos de Teoria de Categorias (categorias libres
inducidas por un grafo dirigido, functores, monads Option/Either,
monoides y transformaciones naturales) para construir itinerarios de
viaje compuestos y con manejo de errores tipado. Combina vuelos,
alojamiento y actividades, usando datos en vivo de meteorologia
(Open-Meteo) y tipos de cambio (Frankfurter/ECB), y verifica 18/18
leyes matematicas de Teoria de Categorias mediante una suite de tests
dedicada, ademas de 19 chequeos adicionales de casos limite (37/37 en
total).

CONTENIDO DE LA ENTREGA
------------------------
- doc/  Informe en PDF (mainDocument_EN.pdf) y fuente LaTeX original
        (mainDocument_EN.tex y ficheros auxiliares), con las
        ilustraciones usadas en el documento (jb_VU_zenklas.pdf y
        app_screenshot.jpg).
- bin/  Instrucciones de ejecucion del prototipo y descripcion de los
        recursos remotos (APIs) que utiliza.
- src/  Codigo fuente completo de la aplicacion (PHP, CSS, JS,
        traducciones) y la suite de tests/verificacion.
