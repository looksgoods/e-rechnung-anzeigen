=== E-Rechnung anzeigen ===
Contributors: looksgoods
Tags: xrechnung, zugferd, e-rechnung, invoice, factur-x
Requires at least: 6.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 0.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Let visitors open and check German e-invoices (XRechnung, ZUGFeRD, Factur-X) in the browser. The file is never uploaded.

== Description ==

Since 2025 every business in Germany has to be able to receive e-invoices. Many people get an XRechnung as an XML file that no mail program shows in readable form, or a ZUGFeRD PDF whose binding data sits in an embedded XML file.

This plugin adds a viewer to any page or post. Visitors drop the file in and see a readable invoice: seller, buyer, line items, VAT breakdown, totals, payment details and embedded attachments. A plausibility check lists missing mandatory fields and arithmetic errors (EN 16931 business terms, § 14 UStG, Leitweg-ID, IBAN check digits).

**Privacy by design:** the invoice is read in the visitor's browser with JavaScript. Nothing is sent to your server or to anybody else. The plugin stores no data, sets no cookies and makes no external requests.

Supported formats:

* XRechnung in UBL and CII syntax
* ZUGFeRD 2.x and Factur-X (PDF with embedded XML, all profiles)
* The profiles MINIMUM and BASIC WL are flagged by the check, because they are not complete invoices under German law

Not supported: ZUGFeRD 1.0 (no longer an e-invoice since 2025).

The check is a plausibility check, not a replacement for the official KoSIT validator.

The user interface of the viewer is in German.

= Usage =

* Block editor: add the block "E-Rechnung anzeigen".
* Shortcode: `[e_rechnung_anzeigen]`, without the sample button: `[e_rechnung_anzeigen beispiel="nein"]`.

One viewer per page.

= Open source =

The parser is the MIT-licensed library [xrechnung-reader](https://github.com/looksgoods/xrechnung-reader), which also runs the free online viewer on looksgoods.de.

== Frequently Asked Questions ==

= Is the invoice uploaded to my server? =

No. The file is read with the browser's File API and processed in JavaScript on the visitor's device. You can verify this in the network tab of the browser's developer tools.

= Does the plugin validate against the XRechnung schematron? =

No. It checks mandatory fields and totals, which catches the errors that matter in everyday bookkeeping. For a formal validation use the KoSIT validator.

= Which browsers are supported? =

Current versions of Chrome, Edge, Firefox and Safari. Reading PDFs needs the DecompressionStream API, available in all current browsers.

== Screenshots ==

1. The drop zone on a page.
2. A ZUGFeRD invoice with the check result.

== Changelog ==

= 0.1.0 =
* First version: block and shortcode, XRechnung UBL/CII, ZUGFeRD/Factur-X PDF, plausibility check, attachments, print view.

== Third-party code ==

* xrechnung-reader.js and viewer.js, Copyright (c) 2026 Looks Einkaufs & Verwaltungs GmbH, MIT License (GPL-compatible), https://github.com/looksgoods/xrechnung-reader
