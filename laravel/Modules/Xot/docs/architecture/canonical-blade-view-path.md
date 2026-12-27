---
title: "Viste Blade di Xot: solo resources/views"
type: decision
module: Xot
issue: "laraxot/laravelpizza.com#621"
---

# Viste Blade di Xot: solo `resources/views`

Il namespace `xot::` e' registrato da `XotBaseServiceProvider` su `Modules/Xot/resources/views`.

C'era anche `Modules/Xot/app/Resources/views` con quattro file (`test.blade.php`, `livewire/test.blade.php`,
`admin/index/acts/test.blade.php`, `admin/test/index/acts/test_mail.blade.php`). Nessun provider lo caricava e ognuno
dei quattro aveva una copia identica (a meno di una riga vuota) in `resources/views`: un test congelava il residuo e
falliva appena le copie canoniche sono arrivate. In #621 la cartella legacy e' stata rimossa.

Guardia: `Modules/Xot/tests/Unit/Architecture/CanonicalBladeViewPathTest.php` (la cartella legacy non deve tornare).
