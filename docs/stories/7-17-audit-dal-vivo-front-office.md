# Story 7.17: Audit dal vivo del front office

Status: review

## Story

As a visitatore di LaravelPizza, in qualunque lingua e con qualunque dispositivo,
I want che il sito pubblico sia veloce, leggibile, usabile da tastiera, sicuro e tradotto davvero,
so that trovo un meetup e mi iscrivo senza ostacoli.

Issue: laraxot/laravelpizza.com#626. Report con metodo, misure e punti aperti:
[`docs/audit/front-office-verifica-dal-vivo.md`](../audit/front-office-verifica-dal-vivo.md). Seguito della story [7-9](7-9-audit-completo-e-correzioni.md).

## Acceptance Criteria

1. Gli audit da fare sono scelti da fonti autorevoli e citati nel report.
2. Ogni problema è trovato sul sito acceso, non solo nel codice, e rimisurato dopo la correzione.
3. axe WCAG 2.2 AA senza violazioni in tema chiaro, scuro e a 320 px; focus mai coperto; bordi dei campi almeno 3:1.
4. Lighthouse mobile almeno 95 su home, eventi, dettaglio, accesso e registrazione; CLS sotto 0,1.
5. Titolo, descrizione e testi dei moduli nella lingua della pagina, nelle 6 lingue.
6. Il sito risponde solo al proprio dominio; nessun cookie non tecnico prima di una scelta.
7. Test Pest per ogni correzione verificabile; Pint, PHPStan livello 10 e suite `Project` verdi.

## Tasks / Subtasks

- [x] AC1: ricerca (WCAG-EM 2.0, Core Web Vitals, OWASP, Garante, W3C sostenibilità)
- [x] AC2: sito con PHP 8.4, MySQL e Apache, misure prima e dopo
- [x] AC3: `custom.css` (token `control`, `scroll-padding`), `initInvalidFieldFocus()`, header, `assistant-tokens`, `contact-form`
- [x] AC4: compressione e cache del JavaScript di Filament in `.htaccess`, barra dei cookie spenta
- [x] AC5: JSON di home, chi siamo, contatti ed eventi in 6 lingue, file `lang` mancanti, `MetatagData`, `ResolvePageMetaAction`
- [x] AC6: `trustHosts()`, CSP parziale, `security.txt`, cookie policy corretta
- [x] AC7: `FrontOfficeLiveAuditTest`, `PublicFolderHardeningTest`, `audit:fo` esteso (WCAG 2.2, scuro, 320 px)
- [ ] Nome del fornitore AI nell'informativa privacy (decisione del titolare)
- [ ] Prova con NVDA e VoiceOver; revisione delle traduzioni da madrelingua

## Dev Agent Record

### Scelte

- **Barra dei cookie spenta**: per i soli cookie tecnici basta l'informativa (FAQ del Garante). Si riaccende con
  `'info_banner' => true`; se si dichiara un cookie non tecnico la barra del consenso torna da sola.
- **CSP senza `script-src`**: Alpine e Livewire usano script inline; una politica con `unsafe-inline` darebbe una falsa sicurezza.
- **`text_lang` e non `lang`** nel JSON delle pagine legali: nelle view `$lang` è già la lingua della pagina.
- **FR-20**: il test sulle `hreflang` di `/events` ora aspetta sei lingue; la regola "solo le lingue scritte" si prova su `/privacy`.

### Test

`Modules/Meetup/tests/Feature/FrontOfficeLiveAuditTest.php`, `Modules/Meetup/tests/Unit/Architecture/PublicFolderHardeningTest.php`.
