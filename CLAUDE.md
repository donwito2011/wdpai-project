# CLAUDE.md

## Cel projektu

Character Vault — aplikacja do przechowywania kart postaci D&D 5e.
Projekt zaliczeniowy WDPAI, rozwijany etapami według kolejnych laboratoriów.
Prototyp ekranów: `.figma/Character Vault/` (PNG desktop + mobile, tylko do odczytu, poza Gitem).
Prototyp to szkic, nie specyfikacja — nie odwzorowujemy go 1:1. Pomijaj ozdobne i fabularne
dopiski (podtytuły, statusy, „lore”), jeśli nie niosą funkcji.

## Sposób pracy

Projekt rozwijamy warstwami („wide”), nie pionowymi wycinkami („tall slice”).
Każdy etap obejmuje jedną technologię lub jeden rodzaj zmian w całej aplikacji naraz —
np. HTML wszystkich ekranów → prosty CSS → rozbudowany CSS i motywy → baza danych → CRUD —
zamiast od razu w pełni działającej jednej funkcji (np. kompletnego logowania).

Ograniczenia w „Zasadach bieżącego etapu” to granice zakresu na teraz, a nie twarde zakazy.
Jeśli zadanie wymaga wyjścia poza nie, zaproponuj to i zapytaj, zamiast robić to po cichu.

## Stack

PHP 8.3 (FPM), Nginx, Docker Compose, Composer (tylko autoload PSR-4), JavaScript bez bibliotek.
Bez frameworków i zewnętrznych bibliotek.

## Struktura

- `public/index.php` — front controller; tu rejestrujemy wszystkie trasy.
- `src/Routing.php` — router (`App\Routing`), `{id}` przyjmuje tylko cyfry.
- `src/controllers/` — kontrolery (`App\Controller`), dziedziczą po `AppController`.
- `public/views/<obszar>/<akcja>.html.php` — widoki, np. `characters/show` (tylko treść strony).
- `public/views/layouts/` — rama dokumentu: `app` (sidebar + `<main>`) i `blank` (bez sidebaru: Login, Register, 404).
- `public/views/partials/` — fragmenty dołączane przez layouty: `sidebar.html.php`, `theme.html.php`.
- `public/css/style.css` — globalny arkusz (każda strona): tokeny i motywy, reset, base, komponenty
  (`.button`, `.field`, `.checkbox`, `.divider`), layouty.
- `public/css/sidebar.css` — style sidebaru, ładowane przez layout `app`.
- `public/css/views/<obszar>.css` — style konkretnych widoków, np. `auth.css`, `error.css`.
- `public/js/` — skrypty z `defer`: `theme.js` (motyw, ładowany przez layouty) i skrypty konkretnych widoków,
  np. `builder.js` (kreator: modyfikatory i podsumowanie liczone na żywo, wartości cech 8–20).
  Widok deklaruje je w pierwszej linii: `<?php $scripts = ['/js/builder.js']; ?>` — layout ładuje je po CSS.
- `public/assets/icons/sprite.svg` — sprite ikon Lucide (`<symbol id="nazwa">`), licencja w `LICENSE-lucide.txt`.

## Konwencje kodu

- Każdy plik PHP: `declare(strict_types=1)` i namespace zgodny z `composer.json`.
- Jedyne `require_once` w kodzie to `vendor/autoload.php` w `public/index.php`.
- Nowa strona = metoda kontrolera + trasa w `public/index.php` + widok w folderze obszaru.
  Folder widoku odpowiada kontrolerowi, nazwa pliku — akcji (`render('characters/index')`).
- `render($template, $variables, $layout = 'app')` renderuje widok do `$content` i wstawia go w layout.
  Widok zawiera tylko treść — bez `<!doctype>`, `<head>`, `<body>`, sidebaru ani `<main>` (w layoucie `app`).
  Wspólne elementy (`<head>`, CSS, skrypty, sidebar) dodawaj w layoucie, nie w widokach.
- Kontroler przygotowuje dane, widok je tylko wyświetla.
- Dane w HTML zawsze przez `htmlspecialchars()`, liczby przez `(int)`.
- CSS: tokeny w `:root` (nazwy wg roli, np. `--color-brand`), klasy w stylu BEM,
  nowe reguły tylko na istniejących tokenach. Bez stylów inline i `!important`.
- Style strony trafiają do `css/views/<obszar>.css`, nie do `style.css`. Widok deklaruje swoje arkusze
  w pierwszej linii: `<?php $stylesheets = ['/css/views/auth.css']; ?>` — layout ładuje je po `style.css`.
  Do `style.css` dodawaj tylko rzeczy współdzielone przez wiele stron (tokeny, komponenty, layouty).
- Na razie aplikacja jest testowana na PC — styluj wersję desktopową.

## Zasady bieżącego etapu

- Widoki to proste, semantyczne wireframe'y — nie kopia 1:1 desktopowego PNG.
  Uwzględniaj tylko treść obecną także w wersji mobilnej ekranu.
- Sidebar (na podstawie desktopowego prototypu) jest w `partials/sidebar.html.php` i dołącza go
  tylko layout `app`. Ekrany aplikacji używają `app`, Login, Register i 404 — `blank`.
- Sidebar jest statyczny: bez zmiennych PHP i bez wyróżniania aktywnej pozycji.
- Motyw: `partials/theme.html.php` (w `<head>` layoutów, przed CSS) ustawia `data-theme` na `<html>`
  z `localStorage` lub `prefers-color-scheme`. `public/js/theme.js` obsługuje radio Light / Dark / System
  w Settings (System usuwa zapisany wybór). Kolory tylko przez tokeny, z wartością w obu motywach.
- Bez górnego paska i dolnej nawigacji mobilnej.
- Formularze (etap GET/POST, jeszcze bez bazy danych):
  - Formularz wysyłający dane to `<form method="post" action="/...">` z przyciskiem `type="submit"`.
    Każde pole ma `name`, a `<label for>` wskazuje jego `id`; nazwy pól spójne w widoku i kontrolerze.
  - Ten sam adres ma trasę GET (wyświetlenie) i POST (obsługa) wskazującą tę samą akcję kontrolera;
    akcja rozróżnia je przez `isGet()` / `isPost()` z `AppController`.
  - Dane z `$_POST` waliduj po stronie serwera (`trim`, wymagane pola, format e-maila itp.).
    Przy błędzie renderuj formularz ponownie z komunikatami i wcześniej wpisanymi wartościami
    (nigdy hasła), escapowanymi przez `htmlspecialchars()`.
  - Po poprawnym POST przekieruj (wzorzec POST → redirect → GET), nie renderuj widoku z odpowiedzi POST.
  - Bez `var_dump()` / `print_r()` w kodzie aplikacji.
  - Do czasu bazy danych nie ma prawdziwego logowania, rejestracji ani zapisu — tylko odbiór i walidacja danych.
    Formularze CRUD (np. Create Character) czekają na etap z PostgreSQL.
- Przyciski, które niczego nie wysyłają, mają `type="button"`. JavaScript tylko do zachowań interfejsu
  (motyw, podgląd wyliczeń w kreatorze), bez zapisu danych i logiki aplikacji.
  Reguły (zakresy, bazy wyliczeń) przekazuj z PHP przez atrybuty `min`/`max`/`data-*`, nie duplikuj ich w JS;
  serwer i tak waliduje dane, gdy formularz zostanie wysłany.
- Ikony wyłącznie z **Lucide** (https://lucide.dev, licencja ISC) — jedno źródło, jeden styl.
  - Wstawiaj przez sprite, nie kopiuj SVG do widoków:
    `<svg class="icon" aria-hidden="true" focusable="false"><use href="/assets/icons/sprite.svg#heart"></use></svg>`.
  - Brakującą ikonę dodaj do `sprite.svg` jako `<symbol id="nazwa" viewBox="0 0 24 24">` z treścią pliku
    `https://unpkg.com/lucide-static@<wersja>/icons/<nazwa>.svg` — ta sama wersja paczki co w nagłówku sprite'a.
  - Ikony są dekoracyjne (`aria-hidden`); znaczenie niesie tekst obok albo `aria-label` przycisku.
    Kolor i rozmiar dziedziczą z tekstu (`.icon` w `style.css`), więc działają w obu motywach.
- Na razie bez obrazków rastrowych i zdjęć (`<img>`, portrety, logotypy).
- Nowe widoki dodawaj pojedynczo i czekaj na akceptację przed następnym.

## Uruchamianie i weryfikacja

- Start / przebudowa: `docker compose up --build -d`
- Po świeżym klonie i po zmianie `composer.json`: `docker compose exec php composer dump-autoload`
  (`vendor/` nie jest w repozytorium).
- Składnia: `docker compose exec -T php php -l <ścieżka/do/pliku.php>`
- Zmiany w PHP i widokach działają od razu (wolumen). `nginx.conf` i Dockerfile wymagają `--build`.
- Zadanie jest gotowe, gdy: `php -l` przechodzi, nowa trasa zwraca 200,
  błędny adres (np. `/characters/abc`) zwraca 404, a zmienione pliki są krótko podsumowane.

## Git

- Praca na branchach `feature/...` (nowa funkcja), `fix/...` (błąd), `refactor/...` (zmiana struktury kodu),
  `chore/...` (konfiguracja, porządki), `docs/...` (dokumentacja); do `main` tylko przez Pull Request
  z opcją „Create a merge commit”. Bez squasha i bez `push --force` na `main`.
- Małe, logiczne commity z prefiksem: `feat:`, `fix:`, `refactor:`, `docs:`, `chore:`, `test:`.
- Nie commituj i nie pushuj bez wyraźnej prośby.

## Bezpieczeństwo

- Nie odczytuj i nie commituj `.env` ani innych sekretów.
- Nie edytuj `vendor/` (generowany) ani `.figma/`.
- Nie wykonuj destrukcyjnych poleceń (`git reset --hard`, `docker compose down -v`, usuwanie plików)
  bez potwierdzenia.
