/* E-Rechnung anzeigen (WordPress): Datei-Auswahl, Ziehen und Ablegen, Beispielrechnung.
   Darstellung und Prüfung: viewer.js + xrechnung-reader.js (MIT, github.com/looksgoods/xrechnung-reader).
   Die Datei wird nur im Browser gelesen, es gibt keine Anfrage an den Server (außer dem Laden der Beispieldatei). */
(function () {
  'use strict';
  var drop = document.getElementById('erv-drop');
  var inp = document.getElementById('erv-datei');
  if (!drop || !inp || !window.ERViewer) { return; }

  function datei(f) {
    if (!f) { return; }
    f.arrayBuffer().then(function (b) { window.ERViewer.anzeigen(b, f.name); });
  }

  inp.addEventListener('change', function () { datei(inp.files[0]); inp.value = ''; });
  ['dragenter', 'dragover'].forEach(function (t) {
    drop.addEventListener(t, function (ev) { ev.preventDefault(); drop.classList.add('ueber'); });
  });
  ['dragleave', 'drop'].forEach(function (t) {
    drop.addEventListener(t, function (ev) { ev.preventDefault(); drop.classList.remove('ueber'); });
  });
  drop.addEventListener('drop', function (ev) {
    if (ev.dataTransfer && ev.dataTransfer.files[0]) { datei(ev.dataTransfer.files[0]); }
  });

  var bsp = document.getElementById('erv-beispiel');
  if (bsp) {
    bsp.addEventListener('click', function () {
      fetch(bsp.getAttribute('data-url'), { credentials: 'omit' })
        .then(function (r) { return r.text(); })
        .then(function (x) { window.ERViewer.anzeigen(x, 'beispiel-xrechnung.xml'); });
    });
  }
})();
