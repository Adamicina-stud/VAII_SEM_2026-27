# CREEPYSTORIES

Adam Jelža  
5ZYI36

## Stručný opis projektu

Creepystories je komunitná webová aplikácia určená predovšetkým slovenským, prípadne aj českým čitateľom a autorom hororových príbehov, známych ako *creepypasty*.

Cieľom aplikácie je vytvoriť jedno prehľadné miesto, kde si návštevníci môžu čítať príbehy a registrovaní používatelia môžu pridávať vlastnú tvorbu a hodnotiť publikované príbehy.

Aplikácia je navrhnutá s dôrazom na čitateľnosť, jednoduchú orientáciu a použiteľnosť aj na mobilných zariadeniach.

## Role v projekte

- **Návštevník:** Môže prehliadať a čítať publikované príbehy a zobrazovať ich hodnotenia.
- **Registrovaný používateľ:** Má možnosti návštevníka. Navyše môže vytvárať, upravovať a odstraňovať vlastné príbehy a hodnotiť publikované príbehy.
- **Moderátor:** Má možnosti registrovaného používateľa. Kontroluje príbehy čakajúce na schválenie a rozhoduje o ich publikovaní alebo zamietnutí.
- **Administrátor:** Spravuje používateľské roly, môže upravovať a odstraňovať všetky príbehy a vykonávať moderátorské úkony.

## Testovacie prihlasovacie údaje

| Používateľské meno | Heslo             | Rola          |
|--------------------|-------------------|---------------|
| admin              | AdminTest123!     | Administrátor |
| moderator          | ModeratorTest123! | Moderátor     |
| autor1             | Autor1Test123!    | Používateľ    |
| autor2             | Autor2Test123!    | Používateľ    |


## Prípady použitia podľa rolí

### Návštevník

- Registrácia nového účtu.
- Prehliadanie najnovších a najlepšie hodnotených príbehov.
- Zobrazenie zoznamu publikovaných príbehov.
- Čítanie detailu publikovaného príbehu a zobrazenie jeho priemerného hodnotenia.

### Registrovaný používateľ

- Prihlásenie a odhlásenie.
- Vytvorenie nového príbehu.
- Uloženie rozpracovaného príbehu ako konceptu.
- Úprava a odstránenie vlastného príbehu.
- Odoslanie príbehu na schválenie.
- Opätovná úprava a odoslanie zamietnutého príbehu.
- Zobrazenie vlastných príbehov a ich stavov.
- Pridanie a zmena hodnotenia publikovaného príbehu od 1 do 10.
- Používanie Markdown editora so živým náhľadom.

### Moderátor

- Zobrazenie zoznamu príbehov čakajúcich na schválenie.
- Zobrazenie detailu príbehu určeného na moderovanie.
- Schválenie a publikovanie príbehu.
- Zamietnutie príbehu.

### Administrátor

- Zobrazenie zoznamu používateľov.
- Zmena rolí ostatných používateľov.
- Úprava a odstránenie ľubovoľného príbehu.

- Vykonávanie moderátorských úkonov.

## Databázové entity

### `users` – používatelia

Používateľské účty, prihlasovacie údaje a oprávnenia.

- `id` – primárny kľúč.
- `username` – jedinečné používateľské meno.
- `email` – jedinečná e-mailová adresa.
- `password` – hash hesla.
- `role` – používateľská rola (`user`, `moderator`, `admin`).
- `created_at` – dátum vytvorenia účtu.

### `stories` – príbehy

Príbehy vytvorené používateľmi a ich aktuálny stav.

- `id` – primárny kľúč.
- `user_id` – cudzí kľúč odkazujúci na používateľa.
- `title` – názov príbehu.
- `author` – zobrazované meno autora.
- `content` – obsah príbehu s podporou Markdown.
- `status` – aktuálny stav príbehu.
- `created_at` – dátum vytvorenia príbehu.

### `ratings` – hodnotenia príbehov

Číselné hodnotenia publikovaných príbehov.

- `id` – primárny kľúč.
- `story_id` – cudzí kľúč odkazujúci na príbeh.
- `user_id` – cudzí kľúč odkazujúci na používateľa.
- `score` – celočíselné hodnotenie od 1 do 10.

Jeden používateľ môže mať pri konkrétnom príbehu najviac jedno aktuálne hodnotenie.

## Vzťahy medzi entitami

- **1:N – `users` → `stories`:** Jeden používateľ môže vytvoriť viacero príbehov.
- **1:N – `users` → `ratings`:** Jeden používateľ môže ohodnotiť viacero príbehov.
- **1:N – `stories` → `ratings`:** Jeden príbeh môže obsahovať viacero hodnotení.

Kombinácia `story_id` a `user_id` v tabuľke `ratings` je jedinečná.

Pri odstránení príbehu sa automaticky odstránia aj jeho hodnotenia.

## Životný cyklus príbehu

Príbeh môže nadobúdať nasledujúce stavy:

| Stav        | Význam                               |
|-------------|--------------------------------------|
| `draft`     | Rozpracovaný koncept.                |
| `pending`   | Príbeh čakajúci na schválenie.       |
| `published` | Schválený a verejne dostupný príbeh. |
| `rejected`  | Zamietnutý príbeh.                   |

Autor môže príbeh uložiť ako koncept alebo ho odoslať na schválenie. Moderátor alebo administrátor následne rozhodne o jeho publikovaní alebo zamietnutí.

Zamietnutý príbeh môže autor upraviť a opätovne odoslať na schválenie.

Úprava už publikovaného príbehu vyžaduje jeho opätovné schválenie pred verejným zobrazením.

## Hlavné stránky aplikácie

1. **Domovská stránka:** Výber najnovších a najlepšie hodnotených publikovaných príbehov.
2. **Prehľad príbehov:** Dynamický zoznam publikovaných príbehov.
3. **Detail príbehu:** Obsah príbehu, autor, dátum vytvorenia, priemerné hodnotenie a možnosť hodnotenia.
4. **Editor príbehov:** Vytváranie a úprava príbehov s podporou Markdown.
5. **Moje príbehy:** Prehľad vlastných príbehov s informáciami o ich aktuálnom stave.
6. **Moderácia:** Zoznam čakajúcich príbehov s možnosťou schválenia alebo zamietnutia.
7. **Administrácia:** Prehľad používateľov a správa ich rolí.
8. **Prihlásenie:** Prihlasovací formulár.
9. **Registrácia:** Formulár na vytvorenie používateľského účtu.

## Implementovaná funkcionalita

### Serverová časť

- PHP s frameworkom Vaííčko (verzia 3.0.7).
- Architektúra MVC.
- Databáza MariaDB.
- CRUD operácie nad príbehmi a hodnoteniami.
- Registrácia, prihlásenie a odhlásenie.
- Databázová autentifikácia prostredníctvom mechanizmov frameworku.
- Autorizácia podľa používateľských rolí a vlastníctva príbehov.
- Moderovanie príbehov.
- Administrácia používateľských rolí.
- Dynamický výpočet priemerného hodnotenia príbehu.

### Klientská časť

- Responzívne používateľské rozhranie.
- Vlastné CSS a JavaScript.
- Markdown editor.
- Formátovacie nástroje editora.
- Živý náhľad Markdown obsahu.
- Prepínanie medzi editorom, náhľadom a kombinovaným režimom.
- Počítanie slov a znakov.
- Výpočet odhadovaného času čítania v editore.
- Automatické ukladanie lokálneho konceptu pomocou Local Storage.
- Obnovenie alebo zahodenie lokálne uloženého konceptu.
- Interaktívne hodnotenie príbehov.

### Bezpečnosť

- Validácia formulárov na strane klienta a servera.
- Hashovanie hesiel pomocou `password_hash()`.
- Overovanie hesiel pomocou `password_verify()`.
- Používanie parametrizovaných SQL dotazov.
- Ochrana pred neoprávneným prístupom k akciám aplikácie.
- Kontrola vlastníctva príbehov.
- Ochrana formulárov pomocou CSRF tokenov.
- Ošetrovanie výstupov proti XSS.

## Plánované rozšírenia

- Vyhľadávanie príbehov podľa názvu alebo autora.
- Komentáre k príbehom.
- Používateľské profily.
- Asynchrónne operácie so serverom pomocou AJAX.
- Pokročilé triedenie a filtrovanie príbehov.
- Nahrávanie a správa titulných obrázkov.
- Pridávanie tagov k príbehom.

## Použité technológie

- PHP
- Vaííčko MVC Framework 3.0.7
- MariaDB
- HTML5
- CSS3
- JavaScript
- Docker a Docker Compose
- Adminer

## Spustenie aplikácie

Na spustenie aplikácie je potrebný Docker s podporou Docker Compose.

V koreňovom adresári projektu vykonajte:

```
cd docker
docker compose up -d
```

Po spustení sú dostupné nasledujúce služby:

- Aplikácia: http://localhost/
- Adminer: http://localhost:8080/

Pri prvej inicializácii databázy sa automaticky importuje SQL dump `docker/sql/creepystories.sql`.

Dump obsahuje databázovú štruktúru, používateľské účty, ukážkové príbehy a hodnotenia.

## Testovanie aplikácie

Databáza obsahuje:

- 12 používateľských účtov.
- 19 príbehov.
- 23 hodnotení.

Príbehy sú rozdelené podľa stavu:

| Stav                   | Počet |
|------------------------|------:|
| Publikované            |     9 |
| Čakajúce na schválenie |     5 |
| Zamietnuté             |     3 |
| Koncepty               |     2 |

Testovací používatelia `autor1` a `autor2` majú každý pripravených päť vlastných príbehov:

- Jeden koncept.
- Dva príbehy čakajúce na schválenie.
- Jeden publikovaný príbeh.
- Jeden zamietnutý príbeh.

Obaja používatelia majú vytvorené aj ukážkové hodnotenia.

Účet moderátora umožňuje otestovať schvaľovanie a zamietanie príbehov. Účet administrátora umožňuje otestovať správu používateľských rolí, príbehov a hodnotení.