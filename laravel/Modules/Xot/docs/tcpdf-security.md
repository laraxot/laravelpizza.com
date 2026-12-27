---
title: "TCPDF 6 e l'advisory SSRF: perche' non si passa a TCPDF 7 e cosa si fa intanto"
type: decision
module: Xot
issue: "laraxot/laravelpizza.com#621"
---

# TCPDF 6 e l'advisory SSRF

`composer audit` segnala `tecnickcom/tcpdf` < 7.0.0: *TCPDF follows HTTP redirects to arbitrary hosts when loading
remote resources (SSRF)* (GHSA-w76r-cf73-c2vx).

## Chi lo richiede

`composer why tecnickcom/tcpdf` → `spipu/html2pdf` v5.4.0 (`^6.11`), richiesto da `Modules/Xot/composer.json`.
html2pdf e' l'unico motore PDF di Xot: `HtmlToPdfAction`, `GeneratePdfAction`, `Export\PdfByHtmlAction`,
`Pdf\ContentPdfAction`, `Pdf\StreamDownloadPdfAction`, `Pdf\GetPdfContentByRecordAction`, `Datas\PdfData`,
`Pdf\Engine\*PdfByHtmlAction` (export PDF delle liste Filament).

## Perche' TCPDF 7 non si puo' installare (verificato il 2026-12-27, #621)

- Ogni versione di html2pdf, compreso `dev-master`, dichiara `tecnickcom/tcpdf ^6.11`: Composer non risolve 7.x.
- TCPDF 7 e' una facciata su `tecnickcom/tc-lib-pdf` (pacchetto dichiarato "deprecated legacy", si consiglia
  tc-lib-pdf). Prova in una cartella di scarto con l'alias `"tecnickcom/tcpdf": "7.1.3 as 6.11.99"`:
  1. senza generare i font (`make -C vendor/tecnickcom/tc-lib-pdf-font deps fonts`, non eseguito da Composer per le
     dipendenze) `new Html2Pdf()` muore con `unable to read file: helvetica.json`;
  2. con i font generati muore con `Class "TCPDF_COLORS" not found` (`Spipu\Html2Pdf\CssConverter`): html2pdf usa le
     classi di supporto di TCPDF 6 (`TCPDF_COLORS`, `TCPDF_STATIC`...) che in 7 non esistono piu'.

Serve quindi una di queste:
- una release di spipu/html2pdf compatibile con TCPDF 7 (da seguire upstream: https://github.com/spipu/html2pdf);
- oppure cambiare motore PDF in Xot (es. `spatie/laravel-pdf`, gia' previsto da `MakePdfSpatieTestAction`, o
  tc-lib-pdf diretto): riscrive le Action elencate sopra e i template PDF, lavoro da story dedicata.

## Mitigazione attiva

`XotServiceProvider::hardenTcpdfRemoteFetch()` definisce `K_CURLOPTS` (punto di estensione di TCPDF 6, letto da
`TCPDF_STATIC::fileGetContents()` e `url_exists()`) prima del primo caricamento di TCPDF:
`CURLOPT_FOLLOWLOCATION => false`, `CURLOPT_MAXREDIRS => 0`, protocolli solo HTTP/HTTPS (niente FTP).
Il vettore dell'advisory (un URL esterno che rimbalza su un host interno) e' chiuso; restano scaricabili solo gli URL
scritti nell'HTML, che e' generato dalle viste del progetto. L'audit continuera' a segnalare la versione finche' non si
passa a TCPDF 7 o a un altro motore.

Guardia: `Modules/Xot/tests/Unit/Pdf/TcpdfRemoteFetchHardenedTest.php`.
