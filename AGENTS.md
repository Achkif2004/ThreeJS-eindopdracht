# AGENTS.md

Deze repository bevat een eenvoudige PHP-projectstructuur.

## Algemene regels

- Werk de bestaande code minimaal en doelgericht bij.
- Gebruik duidelijke, leesbare namen voor bestanden, classes, functies en variabelen.
- Behoud Nederlands als taal voor projectdocumentatie en issues wanneer dit de bestaande stijl volgt.
- Voeg geen secrets of omgevingsspecifieke configuratie toe aan de repository.
- Controleer wijzigingen lokaal voordat je ze afrondt.

## PHP

- Gebruik PHP 7.4+ conventies, tenzij het project een andere versie vereist.
- Begin PHP-bestanden met `<?php`.
- Gebruik PSR-4-achtige classnamen die overeenkomen met hun bestandspad.
- Voorkom onnodige globale variabelen en hardgecodeerde paden.
- Valideer en ontsmet gebruikersinput aan de rand van de applicatie.

## Bestandsstructuur

- De applicatie-start bevindt zich in `index.php`.
- Gemeenschappelijke initialisatie hoort in `bootstrap.php`.
- Herbruikbare PHP-classes horen in `classes/`.
- GitHub issue-instellingen staan in `.github/ISSUE_TEMPLATE/`.

## Wijzigingen

- Maak bij bugfixes alleen gerichte wijzigingen.
- Voeg bij nieuw gedrag korte PHP-tests toe wanneer een testframework aanwezig is.
- Controleer PHP-syntax na wijzigingen aan PHP-bestanden.
