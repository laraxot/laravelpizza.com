# Indice Regole Critiche - Tema Meetup

## 📚 Documentazione Regole Critiche

### Regole Consolidate

1. **Regole Critiche Consolidate**
   - Frontend Asset Management
   - Componenti Blade Anonimi
   - Vite Configuration
   - Metatags Component

### Regole Specifiche

2. **[Frontend Asset Management](./development-workflow-css-js-changes.md)**
   - Workflow build e copy
   - Dev mode vs Production
   - Troubleshooting
   - Verifica modifiche

3. **Componenti Blade Anonimi**
   - Sintassi corretta
   - Analisi errore namespace
   - Soluzione implementata

4. **Vite Configuration**
   - Path tema corretto
   - Build output directory
   - Copy workflow

5. **Metatags Component**
   - Uso obbligatorio
   - Cosa include automaticamente
   - Slot per contenuti aggiuntivi

6. **Build e Copy Workflow**
   - Struttura directory
   - Comando copy corretto
   - Verifica asset

7. **Risoluzione tema e workflow**
   - Catena: APP_URL → config tenant → xra.php → pub_theme → Themes/Meetup
   - **Per modifiche CSS/JS standard**: `npm run build`
   - **Per setup iniziale o modifiche PHP**: `composer update -W`, `npm install`, `npm run build`
   - Regola agenti: `.cursor/rules/theme-resolution-critical.md`

8. **Filament 5 – riferimento tema**
   - Requisiti Filament 5 (PHP 8.2+, Laravel 11.28+, Tailwind v4.1+)
   - Panel builder vs componenti singoli; nostro setup (CSS nel tema, admin in app)
   - Riferimento: https://filamentphp.com/docs/5.x/introduction/installation

9. **Grafica vs laravelpizza.com**, **Differenze grafica e miglioramenti**, **Approfondimento tecnico** (file, codice, checklist), **Footer logo confronto**
   - Confronto struttura e contenuti; uso MCP o `npm run screenshots` / `npm run screenshots:footer` (Playwright)
   - Screenshot in screenshots/grafica-confronto, screenshots/footer-logo-confronto

10. **[Accessibilità & WCAG](./wcag.md)**
    - Checklist WCAG 2.2 Level AA
    - Focus states, contrasto colore, navigazione tastiera
    - Strumenti di verifica


### Riferimenti Cross-Module

11. **Regole Xot**
    - Regole generali Laraxot
    - Filosofia Migrazioni
    - Estensioni Filament

12. **Regole Modulo Meetup**
    - Architettura Frontoffice
    - Folio + Volt pattern

13. **CMS Theme Runtime Memory**
   - Verità runtime persistenti per debug rapido
   - Breakpoint ad alta probabilità sotto chaos

14. **Chaos Monkey Debug Skills**
   - Skill operative per incident response su template/theme/CMS
   - Checklist di recovery in 5 punti

15. **Chaos Monkey Incident Playbook**
   - Protocollo operativo ridotto per recovery rapido
   - Guardrail per non introdurre regressioni durante fix urgenti

16. **Chaos Monkey Theme Recovery Playbook**
   - Runbook operativo per guasti su layout, section e blocchi tema
   - Procedure di ripristino rapido senza rompere la pipeline CMS

17. **Dependency Intelligence**
   - Toolchain frontend del tema + runtime PHP critico per rendering
   - Punto di controllo rapido in caso di regressioni da aggiornamento pacchetti

17. **Package Dependency Chaos Map**
   - Pacchetti critici lato tema
   - Failure mode e verifiche operative

## 🔄 Aggiornamenti Recenti

- Aggiunta regola Risoluzione tema e workflow (APP_URL → config → pub_theme; build e copy)
- Aggiunta regola Frontend Asset Management
- Aggiunta regola Componenti Blade Anonimi
- Consolidata Vite Configuration
- Consolidata Metatags Component
- Aggiunti Filament 5 theme reference e Grafica vs laravelpizza.com (MCP)
- Aggiunto Chaos Monkey Incident Playbook
- Aggiunto Chaos Monkey Theme Recovery Playbook
- Aggiunto Package Dependency Chaos Map

18. **Composer Packages Study Rules**
   - Regole di governance pacchetti e prevenzione regressioni da dipendenze
