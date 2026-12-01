# CLAUDE.md

## Cel projektu

Character Vault — aplikacja do przechowywania kart postaci D&D 5e.
Projekt zaliczeniowy WDPAI, rozwijany etapami według kolejnych laboratoriów.
Prototyp ekranów: `.figma/Character Vault/` (PNG desktop + mobile, tylko do odczytu, poza Gitem).
Prototyp to szkic, nie specyfikacja — nie odwzorowujemy go 1:1. Pomijaj ozdobne i fabularne
dopiski (podtytuły, statusy, „lore”), jeśli nie niosą funkcji.

## Stack

PHP 8.3 (FPM), Nginx, Docker Compose, Composer (tylko autoload PSR-4).
Bez frameworków i zewnętrznych bibliotek.

## Struktura

- `public/index.php` — front controller; tu rejestrujemy wszystkie trasy.
- `src/Routing.php` — router (`App\Routing`), `{id}` przyjmuje tylko cyfry.
- `src/controllers/` — kontrolery (`App\Controller`), dziedziczą po `AppController`.
- `public/views/<obszar>/<akcja>.html.php` — widoki, np. `characters/show` (tylko treść strony).
- `public/views/layouts/` — rama dokumentu: `app` (sidebar + `<main>`) i `blank` (bez sidebaru, np. Login, 404).
- `public/views/partials/` — fragmenty dołączane przez layouty: `sidebar.html.php`, `theme.html.php`.
- `public/css/style.css` — jeden wspólny arkusz.
- `ProjectController` i widoki `project`/`projects` to przykład z laboratorium — nie rozbudowuj ich.

## Konwencje kodu

- Każdy plik PHP: `declare(strict_types=1)` i namespace zgodny z `composer.json`.
- Jedyne `require_once` w kodzie to `vendor/autoload.php` w `public/index.php`.
- Nowa strona = metoda kontrolera + trasa w `public/index.php` + widok w folderze obszaru.
  Folder widoku odpowiada kontrolerowi, nazwa pliku — akcji (`render('characters/index')`).
- `render($template, $variables, $layout = 'app')` renderuje widok do `$content` i wstawia go w layout.
  Widok zawiera tylko treść — bez `<!doctype>`, `<head>`, `<body>`, sidebaru ani `<main>` (w layoucie `app`).
  Wspólne elementy (`<head>`, CSS, skrypty, sidebar) dodawaj w layoucie, nie w widokach.
  `$layout = null` — widok bez layoutu (tylko widoki z laboratorium: `home`, `project`, `projects`).
- Kontroler przygotowuje dane, widok je tylko wyświetla.
- Dane w HTML zawsze przez `htmlspecialchars()`, liczby przez `(int)`.
- CSS: tokeny w `:root` (nazwy wg roli, np. `--color-brand`), klasy w stylu BEM,
  nowe reguły tylko na istniejących tokenach. Bez stylów inline i `!important`.
- Na razie aplikacja jest testowana na PC — styluj wersję desktopową.

## Zasady bieżącego etapu

- Widoki to proste, semantyczne wireframe'y — nie kopia 1:1 desktopowego PNG.
  Uwzględniaj tylko treść obecną także w wersji mobilnej ekranu.
- Sidebar (na podstawie desktopowego prototypu) jest w `partials/sidebar.html.php` i dołącza go
  tylko layout `app`. Ekrany aplikacji używają `app`, Login i 404 — `blank`.
- Sidebar jest statyczny: bez zmiennych PHP i bez wyróżniania aktywnej pozycji.
- Motyw: `partials/theme.html.php` (w `<head>` layoutów, przed CSS) ustawia `data-theme` na `<html>`
  z `localStorage` lub `prefers-color-scheme`. Kolory tylko przez tokeny, z wartością w obu motywach.
- Bez górnego paska i dolnej nawigacji mobilnej.
- Na razie bez POST, obsługi formularzy i logiki: przyciski `type="button"`, bez `<form method="post">`.
- Na razie bez obrazków (`<img>`, logotypy, ikony).
- Nowe widoki dodawaj pojedynczo i czekaj na akceptację przed następnym.

## Uruchamianie i weryfikacja

- Start / przebudowa: `docker compose up --build -d`
- Po zmianie `composer.json`: `docker compose exec php composer dump-autoload`
- Składnia: `docker compose exec -T php php -l <ścieżka/do/pliku.php>`
- Zmiany w PHP i widokach działają od razu (wolumen). `nginx.conf` i Dockerfile wymagają `--build`.
- Zadanie jest gotowe, gdy: `php -l` przechodzi, nowa trasa zwraca 200,
  błędny adres (np. `/characters/abc`) zwraca 404, a zmienione pliki są krótko podsumowane.

## Git

- Praca na branchach `feature/...`, `fix/...`, `docs/...`; do `main` tylko przez Pull Request
  z opcją „Create a merge commit”. Bez squasha i bez `push --force` na `main`.
- Małe, logiczne commity z prefiksem: `feat:`, `fix:`, `refactor:`, `docs:`, `chore:`, `test:`.
- Nie commituj i nie pushuj bez wyraźnej prośby.

## Bezpieczeństwo

- Nie odczytuj i nie commituj `.env` ani innych sekretów.
- Nie edytuj `vendor/` (generowany) ani `.figma/`.
- Nie wykonuj destrukcyjnych poleceń (`git reset --hard`, `docker compose down -v`, usuwanie plików)
  bez potwierdzenia.
