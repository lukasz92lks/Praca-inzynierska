<?php
require_once __DIR__ . '/includes/header.php';
?>

<main class="about-page">
    <h1>O stronie</h1>

    <p>
        Aplikacja <strong>Flashcards AI</strong> została stworzona jako projekt inżynierski
        z zakresu analizy obrazu oraz wykorzystania narzędzi sztucznej inteligencji
        w procesie nauki języków obcych.
    </p>

    <h2>Cel aplikacji</h2>
    <p>
        Celem aplikacji jest ułatwienie samodzielnej nauki słownictwa poprzez automatyczne
        tworzenie fiszek na podstawie zdjęć podręczników, notatek lub zrzutów ekranu.
        Użytkownik może szybko przekształcić materiał papierowy w interaktywną formę nauki.
    </p>

    <h2>Jak działa aplikacja?</h2>
    <ul>
        <li>Użytkownik wgrywa zdjęcie zawierające słownictwo.</li>
        <li>System wykorzystuje mechanizm OCR do rozpoznania tekstu z obrazu.</li>
        <li>Na podstawie rozpoznanego tekstu tworzone są pary słówek (fiszki).</li>
        <li>Podczas nauki aplikacja analizuje odpowiedzi użytkownika i dostosowuje kolejność fiszek.</li>
    </ul>

    <h2>Mechanizm nauki</h2>
    <p>
        Każda fiszka posiada poziom zaawansowania, który zmienia się w zależności od
        poprawności odpowiedzi użytkownika. Dzięki temu aplikacja koncentruje się na
        słowach sprawiających największą trudność, co zwiększa efektywność nauki.
    </p>

    <h2>Technologie</h2>
    <ul>
        <li>PHP – logika aplikacji</li>
        <li>MySQL – przechowywanie danych</li>
        <li>HTML / CSS – interfejs użytkownika</li>
        <li>OCR (Tesseract) – rozpoznawanie tekstu z obrazu</li>
    </ul>

    <h2>Autor</h2>
    <p>
        Projekt wykonany w ramach pracy inżynierskiej.
    </p>
</main>

<?php
require_once __DIR__ . '/includes/footer.php';
?>
