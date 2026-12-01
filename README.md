# Flashcards AI – aplikacja do nauki słówek z OCR i AI

Projekt inżynierski (informatyka, MUP Oświęcim, 2026). Aplikacja webowa w PHP, która tworzy fiszki językowe na dwa sposoby:

- **ze zdjęcia** – np. zdjęcia strony podręcznika albo notatek. Tekst jest rozpoznawany przez OCR (Tesseract) i zamieniany na pary słówek,
- **z AI** – podajesz temat, język i liczbę słówek, a OpenAI API generuje gotowy zestaw.


## Funkcje

- rejestracja i logowanie (hasła hashowane przez `password_hash`)
- zestawy fiszek w folderach, dla języków: angielski, niemiecki, francuski, hiszpański
- import słówek ze zdjęcia (Tesseract OCR) oraz generowanie zestawu na zadany temat (OpenAI, `gpt-4o-mini`)
- ręczne tworzenie i edycja fiszek
- tryby nauki: klasyczne fiszki oraz „Dopasuj pary”
- prosty system powtórek: każda fiszka ma poziom 0–3, a nauka zaczyna od słówek jeszcze nieopanowanych
- historia sesji i statystyki (ostatni i najlepszy wynik dla każdego zestawu)

## Technologie

- **Backend:** PHP 8 (bez frameworka), PDO
- **Baza danych:** MySQL / MariaDB
- **Frontend:** HTML, CSS, JavaScript
- **OCR:** Tesseract
- **AI:** OpenAI Chat Completions API (cURL)
- **Środowisko:** XAMPP (Windows)

## Struktura projektu

```
api/          endpointy: upload zdjęcia + OCR, generowanie przez AI, zapis wyników, statystyki
auth/         logowanie, rejestracja, wylogowanie
config/       konfiguracja bazy, OpenAI i ścieżki do Tesseracta
flashcards/   tworzenie, edycja, lista, nauka, dopasowywanie par, historia
services/     komunikacja z OpenAI i parsowanie odpowiedzi
includes/     wspólny nagłówek, stopka, sprawdzanie logowania
css/, js/, assets/
database.sql  schemat bazy danych
```

## Uruchomienie lokalnie

1. Zainstaluj [XAMPP](https://www.apachefriends.org/) (PHP 8+, MySQL) i [Tesseract OCR](https://github.com/UB-Mannheim/tesseract/wiki) z pakietami języków `pol`, `eng`, `deu`, `fra`, `spa`.
2. Sklonuj repozytorium do `htdocs`:
   ```
   git clone https://github.com/lukasz92lks/Praca-inzynierska.git
   ```
3. Zaimportuj `database.sql` w phpMyAdmin (utworzy bazę `project` i tabele).
4. Skopiuj `config/openai.example.php` jako `config/openai.php` i wpisz swój klucz OpenAI API.
5. Jeśli Tesseract jest zainstalowany w innym miejscu niż `C:\Tesseract`, popraw ścieżkę w `config/tesseract.php`.
6. Otwórz `http://localhost/Praca-inzynierska/` i załóż konto.
