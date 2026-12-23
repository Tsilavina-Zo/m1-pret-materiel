# Préparation de la séance 2 : installation de PHP

| | |
|---|---|
| **Numéro ETU** | ETU005830 |
| **Système** (Windows, macOS, Linux et version) | Windows 11 Pro |
| **Méthode d'installation** | Archive officielle ZIP (PHP x64 Non Thread Safe) |
| **Durée de l'installation** | 28min |

## Résultats des tests

**Test 1, `php -v` :**

```powershell
PS C:\Users\ACER\Desktop\test-php> php -v
PHP 8.5.14 (cli) (built: Dec 15 2026 22:46:17) (NTS Visual C++ 2022 x64)
Copyright (c) The PHP Group
Built by The PHP Group
Zend Engine v4.5.14, Copyright (c) Zend Technologies
    with Zend OPcache v8.5.14, Copyright (c), by Zend Technologies
```

**Test 2, extensions :**

```powershell
PS C:\Users\ACER\Desktop\test-php> php -m | Select-String -Pattern "pdo_sqlite|sqlite3|mbstring"

mbstring
pdo_sqlite
sqlite3
```

**Test 3, `php test.php` :**

```powershell
PS C:\Users\ACER\Desktop\test-php> php .\test.php
PHP 8.5.14 fonctionne
SQLite OK : Aina
```

**Test 4, serveur intégré** (fonctionne : oui ou non) :

OUI

Résultat affiché dans le navigateur : `Bonjour depuis PHP 8.5.14`

## Difficultés rencontrées

| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
| | | |

## Usage de l'IA (si utilisée)

Prompt envoyé, réponse retenue, vérification effectuée :