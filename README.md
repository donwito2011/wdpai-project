# Character Vault

Aplikacja webowa do prowadzenia kart postaci D&D 5e i porządkowania ich w kampaniach — jedno miejsce
zamiast papierowych kart i rozproszonych notatek, dla graczy i prowadzących sesje (Mistrzów Gry).

## Problem i odbiorcy

- **Gracze** trzymają karty postaci na papierze lub w plikach: łatwo je zgubić, trudno aktualizować
  (punkty życia, ekwipunek, poziomy), a każda zmiana wymaga ręcznego przeliczania modyfikatorów.
- **Prowadzący sesje** muszą mieć szybki podgląd całej drużyny i wielu kampanii jednocześnie.
- **Character Vault** przechowuje karty w jednym miejscu, grupuje je w kampanie i (docelowo) sam
  przelicza wartości zależne od statystyk.

## Funkcje

| Obszar                  | Co robi                                                         | Stan                                 |
| ----------------------- | --------------------------------------------------------------- | ------------------------------------ |
| Foldery i kampanie      | Lista kampanii i przypisanych do nich postaci                   | widok (dane przykładowe)             |
| Karta postaci           | Statystyki, rzuty obronne, umiejętności, ataki, ekwipunek       | widok (dane przykładowe)             |
| Kreator postaci         | Tworzenie postaci krok po kroku (cechy, pochodzenie, ekwipunek) | widok (dane przykładowe)             |
| Ustawienia              | Profil, motyw jasny / ciemny / systemowy, zasady gry            | widok, działający przełącznik motywu |
| Logowanie i rejestracja | Formularze z walidacją po stronie serwera                       | formularze POST, bez bazy danych     |

**W planie:** PostgreSQL i pełny CRUD postaci, sesje i uwierzytelnianie, dynamiczna walidacja
formularzy w JavaScript, API JSON i Fetch, wysyłka e-maili (Mailpit), testy i przegląd bezpieczeństwa.

## Tech stack

| Warstwa        | Technologie                                                                                                |
| -------------- | ---------------------------------------------------------------------------------------------------------- |
| Frontend       | HTML5 (semantyczny), CSS (custom properties, Grid, Flexbox, motywy `data-theme`), JavaScript bez bibliotek |
| Backend        | PHP 8.3, własny szkielet MVC (front controller, router, kontrolery, widoki z layoutami)                    |
| Serwer HTTP    | Nginx                                                                                                      |
| Autoloading    | Composer (PSR-4)                                                                                           |
| Konteneryzacja | Docker Compose                                                                                             |
| Baza danych    | PostgreSQL (planowane)                                                                                     |
| Prototyp       | Figma                                                                                                      |

## Szybki start

Wymagania: Docker Desktop (z Docker Compose) i Git.

```bash
git clone https://github.com/donwito2011/wdpai-project.git
cd wdpai-project
docker compose up --build -d
```

Aplikacja: http://localhost:8080

## Adresy

| Adres                | Ekran                    |
| -------------------- | ------------------------ |
| `/characters`        | Foldery i kampanie       |
| `/characters/{id}`   | Karta postaci            |
| `/characters/create` | Kreator postaci          |
| `/settings`          | Ustawienia               |
| `/login`             | Logowanie (GET + POST)   |
| `/register`          | Rejestracja (GET + POST) |

Nieznany adres zwraca stronę 404.

## Struktura projektu

```
docker/                  konfiguracja obrazów Nginx i PHP
public/                  katalog udostępniany przez serwer WWW
├── index.php            front controller — rejestracja tras, jedyny punkt wejścia
├── css/                 style.css (globalny), sidebar.css, views/<obszar>.css
├── js/                  skrypty interfejsu (theme.js)
└── views/
    ├── layouts/         rama dokumentu: app (z sidebarem), blank (logowanie, 404)
    ├── partials/        fragmenty layoutów: sidebar, skrypt motywu
    └── <obszar>/        widoki ekranów: auth, characters, settings, errors
src/
├── Routing.php          router (trasy GET/POST, parametry {id})
└── controllers/         kontrolery dziedziczące po AppController
```

Przepływ żądania: przeglądarka → Nginx → `public/index.php` → `Routing` → kontroler →
`render()` → widok osadzony w layoucie.

## Zasady developmentu

- Każda zmiana na osobnym branchu (`feature/...`, `fix/...`, `chore/...`, `docs/...`),
  do `main` przez Pull Request z opcją „Create a merge commit” — bez squashowania.
- Małe, logiczne commity z prefiksem: `feat:`, `fix:`, `refactor:`, `docs:`, `chore:`, `test:`.
- Sekrety wyłącznie w `.env` (nie trafia do repozytorium).
- Dane z formularzy walidowane po stronie serwera.

## Autorzy

- Witold Niedźwiedź — całość projektu (prototyp, frontend, backend, dokumentacja)
