---
title: "Rating: componenti Filament via XotBase"
type: decision
module: Rating
issue: "laraxot/laravelpizza.com#621"
---

# Rating: componenti Filament via XotBase

In #621 due classi di Rating estendevano Filament direttamente, contro la regola XotBase
(`Modules/Xot/tests/Arch/ArchitectureTest.php`, `NeverExtendFilamentDirectlyTest`):

| Classe | Prima | Ora (allineata a `module_rating_fila5`) |
|--------|-------|-----------------------------------------|
| `HasRatingResource\RelationManagers\RatingsRelationManager` | `RelationManager` con `table()` | `XotBaseRelationManager` con gli hook `getTableColumns()`, `getTableHeaderActions()`, `getTableActions()`, `getTableBulkActions()` |
| `HasRatingResource\Widgets\StatsOverview` | `Filament\Widgets\StatsOverviewWidget` | `XotBaseStatsOverviewWidget`; i cast `(string)` diventano `SafeStringCastAction::cast()` e l'icona `predict-bottlecap` (di un altro progetto) diventa `heroicon-o-circle-stack` |

Colonne, azioni e statistiche sono le stesse di prima.
