---
title: "Ricerca e acquisizione clienti B2B (agnostico)"
type: concept
module: AI
created: 2026-11-27
updated: 2026-12-02
tags: [bmad, ecc, prospecting, closer-skill, sellbird, pipeline, consenso]
qmd: "AI prospecting acquisizione clienti closer sellbird pipeline consenso solleciti riattivazione previsione ssrf"
issues:
  - "https://github.com/laraxot/module_ai_fila5/issues/32"
  - "https://github.com/laraxot/module_ai_fila5/issues/33"
  - "https://github.com/laraxot/module_ai_fila5/issues/35"
  - "https://github.com/laraxot/module_ai_fila5/issues/36"
  - "https://github.com/laraxot/module_ai_fila5/issues/40"
---

# Ricerca e acquisizione clienti B2B

Il modulo trova aziende, ne legge una pagina pubblica, assegna un punteggio spiegabile, segue la trattativa e
prepara bozze. **Non invia mai nulla**: registra solo ciò che una persona ha approvato e mandato, e controlla prima la
base giuridica. Fonti di studio: [Closer](https://github.com/jakeschincariol/closer-skill) (MIT, idee e soglie) e
[Sellbird](https://github.com/ethanplusai/sellbird) (AGPL-3.0: solo idee e numeri, nessuna riga di codice o testo copiata).

## Mappa: da Closer e Sellbird al modulo

| Idea di origine | Dove vive nel modulo |
|---|---|
| Closer prospector: gap del sito con punteggio | `Prospect/DetectWebsiteSignalsAction` + `WebsiteSignalCatalog` (pesi in `ai.prospect.signals.weights`) |
| Sellbird PROFILE: una pagina per sito, zero LLM | `Prospecting/FetchPublicPageAction` → `AuditWebsiteFromHtmlAction` → `ResearchProspectWebsiteAction` |
| Closer researcher: scheda prima della chiamata | `Prospect/BuildProspectBriefAction` |
| Closer pipeline: fasi e probabilità | `ProspectStageEnum` (colonna `stage`), `MoveProspectStageAction` |
| Closer record-keeper, Sellbird outbox | `AiProspectActivity` (append-only), `RecordProspectActivityAction` |
| Closer `parse_yes`: un sì per un messaggio | `ParseExplicitApprovalAction` (italiano e inglese) |
| Sellbird handler: regole prima del modello | `ClassifyProspectReplyAction`, `RecordProspectReplyAction` |
| Soppressione permanente | `SuppressProspectAction` (+ revoca consensi, fase `rejected`) |
| Consenso per canale (assente in entrambi, serve in UE) | `AiProspectConsent`, `RecordProspectConsentAction`, `CheckProspectOutreachPermissionAction` |
| Closer follow-up | `ComputeProspectFollowUpAction` |
| Closer win-back | `AssessProspectWinBackAction` |
| Closer forecaster | `ForecastProspectPipelineAction` |

## Regole che non si toccano

1. **Nessun invio automatico.** Il modulo prepara bozze e registra messaggi inviati da una persona.
2. **Un «sì» per messaggio.** «ok», «va bene», «sì a tutti», «sì ma domani» non sono approvazioni.
3. **Canale chiuso di default.** Email, telefono, SMS e LinkedIn si aprono solo con un consenso registrato (con prova)
   o con una policy del workspace scritta dopo una verifica legale (`ai.prospecting.outreach.open_channels`).
   Il Garante: un indirizzo pubblicato online non autorizza messaggi promozionali
   ([provv. 21/09/2017](https://garanteprivacy.it/garante/doc.jsp?ID=7221917)). Non è una consulenza legale.
4. **Opt-out e reclami prima di qualsiasi AI.** «Cancellatemi», «non scriveteci più», «stop» sospendono l'azienda per
   sempre e revocano i consensi; «avvocato», «diffida», «segnalazione al Garante» passano a una persona. Le parole tipiche
   delle firme («sede legale», «GDPR») non contano da sole.
5. **Il registro non si modifica.** Una correzione è una nuova nota.
6. **Un passaggio automatico va solo avanti** e non decide mai qualificazione, proposta, contratto, vittoria o esclusione.
7. **Segnali = indizi.** Un'assenza sulla pagina esaminata è una domanda da fare, non un fatto.

## Fasi commerciali

`discovered → researched → qualified → contacted → replied → meeting → proposal → contract_sent → won`, più `lost`
(motivo obbligatorio) e `rejected` (soppresso). Probabilità di partenza: 2, 2, 5, 10, 20, 30, 50, 80, 100 %. La colonna
`status` (`AiProspectStatusEnum`) resta la qualificazione automatica dai segnali; `stage` è la trattativa.

## Cadenze (configurabili in `ai.prospecting`)

- **Solleciti:** 2, 2 e 4 giorni dopo il messaggio precedente; un sabato o domenica slitta a lunedì; al massimo 3; stop dopo
  30 giorni di silenzio. Una risposta passa il turno a noi; un incontro, un no o un opt-out fermano la sequenza.
- **Riattivazione:** un solo tentativo; 60 giorni dopo una perdita, 180 se hanno scelto un concorrente, dalla data
  `revisit_on` se concordata; dopo un tentativo senza risposta mai più; dopo una risposta, 90 giorni di pausa.
- **Previsione:** solo trattative aperte con chiusura nel mese; con almeno 10 trattative chiuse le probabilità si
  correggono sul tasso reale (base 25 %, massimo 95 %). Segnala chiusure scadute o mancanti e 14 giorni senza contatti.

## Lettura sicura dei siti (#33)

`FetchPublicPageAction` è spenta finché l'host non imposta `ai.prospecting.site_fetch_enabled`. Quando è accesa:
solo http/https su porte 80 e 443; niente credenziali nell'URL né IP scritti in qualunque forma (`127.1`, `0x7f.1`,
`[::1]`); host locali o interni rifiutati; **ogni** indirizzo DNS dev'essere pubblico (anche quelli IPv4 dentro IPv6);
la connessione è fissata all'IP verificato (`CURLOPT_RESOLVE`, nessun proxy); redirect seguiti a mano e ricontrollati
(massimo `ai.prospecting.max_redirects`); limite di byte contato sui dati decompressi; solo HTML. DNS e trasporto
sono contratti (`HostResolverContract`, `HttpTransportContract`) per testare senza rete.

## Comandi

```bash
php artisan ai:prospects:import demo tests/Fixtures/prospects-demo.csv   # importa (dry-run se previsto)
php artisan ai:prospects:audit-html <fonte> /percorso/pagina.html --website=https://azienda.example
php artisan ai:prospects:research <workspace> <id>                       # legge il sito (fetch acceso)
php artisan ai:prospects:agenda <workspace>                              # risposte da dare, solleciti, riattivazioni
php artisan ai:prospects:forecast <workspace> --month=2026-12            # previsione del mese
```

## Prove

- `tests/Unit/Prospecting/ProspectPipelineRulesTest.php`: approvazione, risposte, solleciti, riattivazione, previsione.
- `tests/Unit/Prospecting/ProspectWorkflowTest.php`: consenso, registro append-only, effetti delle risposte, fasi.
- `tests/Unit/Prospecting/FetchPublicPageActionTest.php` (gruppo `AI-PROSPECTING-SSRF`): URL e indirizzi rifiutati.
- Suite AI nell'host TechPlanner: 1173 test verdi; PHPStan `Modules/AI` a 0 errori.

## Da fare

- Risorsa Filament: azioni «Scheda», «Cambia fase», «Non contattare più», registro attività in sola lettura (#38).
- Dashboard con previsione e agenda (#38).
- `status` e `stage`: decidere se la qualificazione automatica resta una colonna separata (#40).
- Due migrazioni creano `ai_prospect_suppressions` e il modello `AiProspectSuppression` non ha più chiamanti:
  la soppressione canonica è `AiSuppression` (#40).
- `BaseModel` del modulo usa la connessione `ai`, ma l'host TechPlanner registra `a_i`: i modelli prospect usano
  `XotBaseModel` finché non si allinea (#41).
