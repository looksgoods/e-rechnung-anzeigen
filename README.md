# E-Rechnung anzeigen (WordPress-Plugin)

Block und Shortcode `[e_rechnung_anzeigen]`: Besucher öffnen XRechnung (UBL/CII) und ZUGFeRD/Factur-X im Browser, mit Plausibilitätsprüfung. Kein Upload, keine Cookies, keine externen Anfragen.

- Parser: `../xrechnung-reader/src/xrechnung-reader.js` (MIT), Darstellung: `../e-rechnung-viewer-extension/viewer.js` (MIT). `build.sh` kopiert beide und baut `dist/e-rechnung-anzeigen-<version>.zip`.
- Getestet 08.12.2026 in WordPress Playground (WP latest, PHP 8.2): Block im Editor, Shortcode, nur ein Viewer je Seite, Beispielrechnung, kaputtes XML, falscher Zahlbetrag (BT-115), PDF ohne XML, ZUGFeRD-PDF p08 aus dem Testkorpus, keine Konsolenfehler.
- Offen vor WordPress.org: Konto `looksgoods` (Karsten), Plugin Check (PCP) laufen lassen, Screenshots für readme.txt, öffentliches GitHub-Repo (Plugin URI im Kopf zeigt auf github.com/looksgoods/e-rechnung-anzeigen).
