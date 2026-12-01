# Flashcards AI – aplikacja do nauki słówek z OCR i AI

🇬🇧 [English summary](#english-summary)

Projekt inżynierski (informatyka, MUP Oświęcim, 2026). Aplikacja webowa w PHP, która tworzy fiszki językowe na dwa sposoby:

- **ze zdjęcia** – np. zdjęcia strony podręcznika albo notatek. Tekst jest rozpoznawany przez OCR (Tesseract) i zamieniany na pary słówek,
- **z AI** – podajesz temat, język i liczbę słówek, a OpenAI API generuje gotowy zestaw.

## Zrzuty ekranu

| Panel użytkownika | Zestawy fiszek |
|---|---|
| ![Panel użytkownika](docs/screenshots/dashboard.png) | ![Lista zestawów fiszek](docs/screenshots/zestawy.png) |

| Nauka | Dopasuj pary |
|---|---|
| ![Nauka z fiszkami](docs/screenshots/nauka.png) | ![Tryb dopasowania par](docs/screenshots/dopasowanie.png) |

**Widok na telefonie**

<p>
  <img src="docs/screenshots/mobile-zestawy.png" alt="Lista zestawów na telefonie" width="240">
  <img src="docs/screenshots/mobile-nauka.png" alt="Nauka na telefonie" width="240">
  <img src="docs/screenshots/mobile-dopasowanie.png" alt="Dopasowywanie par na telefonie" width="240">
</p>

## Funkcje

- rejestracja i logowanie
- zestawy fiszek dla języków: angielski, niemiecki, francuski, hiszpański
- import słówek ze zdjęcia JPG, PNG lub WebP (Tesseract OCR) – pary w formacie `słowo - tłumaczenie`
- generowanie zestawu na zadany temat (OpenAI, domyślnie `gpt-4o-mini`)
- edycja fiszek, wyszukiwanie zestawów i filtrowanie według języka
- tryby nauki: klasyczne fiszki oraz „Dopasuj pary”
- prosty system powtórek: każda fiszka ma poziom 0–3, a nauka zaczyna od słówek o najniższym poziomie; można też uczyć się tylko nieopanowanych
- historia sesji i statystyki (ostatni i najlepszy wynik dla każdego zestawu)
- widok dopasowany do komputera i telefonu

## Bezpieczeństwo

- hasła hashowane przez `password_hash`, zmiana ID sesji po zalogowaniu
- zapytania do bazy przez PDO z parametrami (prepared statements)
- tokeny CSRF we wszystkich formularzach POST
- dostęp tylko do własnych zestawów fiszek
- sprawdzanie typu (na podstawie zawartości), rozmiaru i rozdzielczości przesyłanych zdjęć; pliki są usuwane po OCR
- walidacja danych po stronie serwera, a klucz API poza repozytorium

Aplikacja jest przygotowana do uruchomienia lokalnego. Przed publicznym wdrożeniem warto dodać m.in. limit prób logowania i limit zapytań do AI.

## Technologie

- **Backend:** PHP 8.1+ (bez frameworka), PDO
- **Baza danych:** MySQL / MariaDB
- **Frontend:** HTML, CSS, JavaScript
- **OCR:** Tesseract
- **AI:** OpenAI Chat Completions API (cURL)
- **Środowisko:** XAMPP (Windows)

## Struktura projektu

```
api/          endpointy: upload zdjęcia + OCR, generowanie fiszek przez AI
auth/         logowanie, rejestracja, wylogowanie
config/       adres bazowy aplikacji, konfiguracja bazy, OpenAI i ścieżki do Tesseracta
flashcards/   tworzenie, edycja, lista, nauka, dopasowywanie par, historia
services/     komunikacja z OpenAI i parsowanie odpowiedzi
includes/     wspólny nagłówek i stopka, funkcje pomocnicze, sprawdzanie logowania
uploads/      tymczasowe zdjęcia (usuwane po OCR)
ocr/          tymczasowe wyniki OCR (usuwane po odczycie)
docs/         zrzuty ekranu
css/, js/, assets/
database.sql  schemat bazy danych
```

## Uruchomienie lokalnie

1. Zainstaluj [XAMPP](https://www.apachefriends.org/) (PHP 8.1+, MySQL) i [Tesseract OCR](https://github.com/UB-Mannheim/tesseract/wiki) z pakietami języków `pol`, `eng`, `deu`, `fra`, `spa`.
2. Sklonuj repozytorium do `htdocs`:
   ```
   git clone https://github.com/lukasz92lks/Praca-inzynierska.git
   ```
3. Uruchom Apache i MySQL w panelu XAMPP, a potem zaimportuj `database.sql` w phpMyAdmin (utworzy bazę `project` i tabele).
4. Skopiuj `config/openai.example.php` jako `config/openai.php` i wpisz swój klucz OpenAI API. Bez klucza nie działa tylko generator AI.
5. Jeśli Tesseract jest zainstalowany w innym miejscu niż `C:\Tesseract`, popraw ścieżkę w `config/tesseract.php`.
6. Otwórz `http://localhost/Praca-inzynierska/` i załóż konto.

---

## English summary

**Flashcards AI** is a language-learning web app built as my engineering degree project (Computer Science, 2026). The user interface is in Polish. It creates flashcard sets in two ways:

- **from a photo** – Tesseract OCR reads the text and the app turns it into word pairs,
- **with AI** – the OpenAI API generates a vocabulary set for a given topic, language and size.

**Features:** user accounts, English, German, French and Spanish sets, flashcard editing, two study modes (flashcards and pair matching), a simple level-based review system, study history and statistics, and a responsive layout.

**Security:** password hashing, prepared statements, CSRF tokens on all POST forms, per-user access control, image upload validation, and an API key kept out of the repository.

**Tech stack:** PHP 8.1+ (no framework), PDO, MySQL / MariaDB, HTML, CSS, JavaScript, Tesseract OCR, OpenAI API.

**Running locally (XAMPP on Windows):**

1. Install XAMPP (PHP 8.1+) and Tesseract OCR with the `pol`, `eng`, `deu`, `fra` and `spa` language packs.
2. Clone this repository into `htdocs`, then start Apache and MySQL.
3. Import `database.sql` in phpMyAdmin.
4. Copy `config/openai.example.php` to `config/openai.php` and add your OpenAI API key (only needed for the AI generator).
5. If Tesseract is not installed in `C:\Tesseract`, update the path in `config/tesseract.php`.
6. Open `http://localhost/Praca-inzynierska/` and create an account.
