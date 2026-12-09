Author: Adrian Guinea Perez

SUMMARY
-------
Lietuva Travel v6.2 (Graph Inductor Edition) is a web application for
planning trips to Lithuanian destinations (Vilnius, Kaunas, Klaipeda)
that uses Category Theory concepts (free categories induced by a
directed graph, functors, Option/Either monads, monoids and natural
transformations) to build composed travel itineraries with typed error
handling. It combines flights, accommodation and activities, using live
weather data (Open-Meteo) and exchange rates (Frankfurter/ECB), and
verifies 18/18 Category Theory laws with a dedicated test suite, plus
19 additional edge-case checks (37/37 in total).

CONTENTS OF THE SUBMISSION
--------------------------
- doc/  PDF report (mainDocument_EN.pdf) and its original LaTeX source
        (mainDocument_EN.tex and supporting files), with the
        illustrations used in the document (jb_VU_zenklas.pdf and
        app_screenshot.jpg).
- bin/  Instructions for running the prototype and a description of
        the remote resources (APIs) it uses.
- src/  Full source code of the application (PHP, CSS, JS,
        translations) and the test/verification suites.
