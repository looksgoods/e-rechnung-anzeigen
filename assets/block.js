/* Block "E-Rechnung anzeigen" – ohne Build-Schritt. Im Editor nur ein Platzhalter, die Ausgabe kommt vom Server. */
(function (blocks, element, i18n, components, blockEditor) {
  'use strict';
  var el = element.createElement, __ = i18n.__;
  blocks.registerBlockType('eranz/e-rechnung-anzeigen', {
    apiVersion: 2,
    title: __('E-Rechnung anzeigen', 'e-rechnung-anzeigen'),
    description: __('Besucher öffnen XRechnung- und ZUGFeRD-Dateien im Browser. Kein Upload.', 'e-rechnung-anzeigen'),
    icon: 'media-spreadsheet',
    category: 'widgets',
    keywords: ['xrechnung', 'zugferd', 'e-rechnung', 'invoice'],
    attributes: { beispiel: { type: 'boolean', default: true } },
    supports: { html: false, multiple: false },
    edit: function (props) {
      return el('div', blockEditor.useBlockProps({ style: { border: '2px dashed #2f7a5d', borderRadius: '14px', padding: '24px', textAlign: 'center' } }),
        el(blockEditor.InspectorControls, null,
          el(components.PanelBody, { title: __('Einstellungen', 'e-rechnung-anzeigen') },
            el(components.ToggleControl, {
              label: __('Knopf „Beispielrechnung ansehen“ zeigen', 'e-rechnung-anzeigen'),
              checked: !!props.attributes.beispiel,
              onChange: function (v) { props.setAttributes({ beispiel: v }); }
            }))),
        el('strong', null, __('E-Rechnung anzeigen', 'e-rechnung-anzeigen')),
        el('p', { style: { margin: '6px 0 0' } }, __('Hier erscheint das Feld zum Öffnen von XRechnung- und ZUGFeRD-Dateien.', 'e-rechnung-anzeigen')));
    },
    save: function () { return null; }
  });
})(window.wp.blocks, window.wp.element, window.wp.i18n, window.wp.components, window.wp.blockEditor);
