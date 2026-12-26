---
title: "README"
type: note
tags: [documentation]
created: 2026-09-26
updated: 2026-09-26
qmd: "README"
issues: []
discussions: []
---

# Standard di Codice

Questa cartella contiene gli standard di codice e le convenzioni utilizzate nel progetto.

## File Contenuti

- `coding-standards.md` - Standard di codice generali
- `phpstan-rules.md` - Regole PHPStan specifiche
- `testing-standards.md` - Standard per i test

## Note

Questi standard si applicano a tutti i moduli del progetto e devono essere seguiti per mantenere la coerenza del codice.

## Collegamenti tra versioni di README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* [README.md](../../../Gdpr/docs/README.md)
* README.md
* README.md
* README.md
* README.md
* README.md
* [README.md](../README.md)
* README.md
* README.md
* README.md
* README.md
* README.md
* [README.md](../../../User/docs/README.md)
* [README.md](../../../User/docs/README.md)
* README.md
* [README.md](../../../UI/docs/README.md)
* README.md
* README.md
* README.md
* README.md
* [README.md](../../../Lang/docs/README.md)
* README.md
* [README.md](../../../Job/docs/README.md)
* README.md
* README.md
* README.md
* [README.md](../../../Tenant/docs/README.md)
* README.md
* README.md
* README.md
* README.md
* README.md

* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* README.md
* [README.md](../../../Gdpr/docs/README.md)
* README.md
* README.md
* README.md
* README.md
* README.md
* [README.md](../README.md)
* README.md
* README.md
* README.md
* README.md
* README.md
* [README.md](../../../User/docs/README.md)
* [README.md](../../../User/docs/README.md)
* README.md
* [README.md](../../../UI/docs/README.md)
* [README.md](../../../UI/docs/standards/README.md)
* README.md
* README.md
* README.md
* [README.md](../../../Lang/docs/README.md)
* README.md
* [README.md](../../../Job/docs/README.md)
* README.md
* README.md
* README.md
* [README.md](../../../Tenant/docs/README.md)
* README.md
* [README.md](../../../Activity/docs/README.md)
* README.md
* README.md
* README.md
* [README.md](../../../Cms/docs/blocks/README.md)
* [README.md](../../../Cms/docs/README.md)
* [README.md](../../../Cms/docs/standards/README.md)
* [README.md](../../../Cms/docs/content/README.md)
* [README.md](../../../Cms/docs/frontoffice/README.md)
* [README.md](../../../Cms/docs/components/README.md)
* README.md
* README.md

# Standard Xot: Ereditarietà dei Modelli

## Gestione campi e Single Table Inheritance (STI)

> **Nota importante:**
> Con Single Table Inheritance (STI), **tutti i campi usati dai modelli specializzati devono essere presenti nella tabella base** (`users`).
> Se aggiungi un campo (es. `certifications`), aggiorna la migration della tabella `users` e documenta la modifica.
> Esempio di errore tipico: `Unknown column 'certifications' in 'field list'`.

## Collegamenti
- Modello Doctor (Patient)
- Gestione campi e migrazioni con STI (README Patient)
- DoctorResource: Step Informazioni Personali (Patient)
- Struttura progetto e STI (Patient)
- Migrazioni e database (Patient)

## Regola generale

- I modelli specializzati (es. Doctor, Patient, ecc.) **devono** estendere il modello User del proprio modulo, **mai** Model o BaseModel direttamente.
- Devono usare sempre il trait `\Parental\HasParent` per il corretto funzionamento dello STI (Single Table Inheritance) con tighten/parental.
- Tutta la logica comune va nel modello User, mentre i modelli specializzati contengono solo le specificità.

**Esempio corretto:**
```php
namespace Modules\Patient\Models;

use Parental\HasParent;

class Doctor extends User
{
    use HasParent;
    // ...
}
```

## Moduli che applicano questa regola
// Aggiungere qui altri moduli se necessario
