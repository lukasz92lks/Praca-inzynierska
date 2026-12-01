<?php
require_once __DIR__ . '/includes/helpers.php';

$pageTitle = 'O stronie';
require __DIR__ . '/includes/header.php';
?>

<main class="about-page">
    <h1>O stronie</h1>

    <p>
       Aplikacja Flashcards AI została stworzona jako projekt inżynierski z zakresu analizy obrazu 
       oraz wykorzystania narzędzi sztucznej inteligencji w procesie nauki języków obcych. 
       System łączy klasyczne metody nauki oparte na fiszkach z nowoczesnymi technologiami OCR
        oraz generatywną sztuczną inteligencją.
    </p>

    <h2>Cel aplikacji</h2>
    <p>
        Celem aplikacji jest ułatwienie samodzielnej nauki słownictwa poprzez automatyczne 
        tworzenie interaktywnych zestawów fiszek. Aplikacja umożliwia zarówno przekształcenie 
        materiałów w formie graficznej (np. zdjęć podręczników, notatek lub zrzutów ekranu) w 
        zestawy do nauki, jak również generowanie nowych zestawów słownictwa na podstawie wybranej 
        tematyki przy użyciu sztucznej inteligencji.
    </p>

    <h2>Jak działa aplikacja?</h2>
    <p>Użytkownik może tworzyć zestawy fiszek na dwa sposoby:</p>
    <ul>
        <li>poprzez wgranie obrazu zawierającego słownictwo,</li>
        <li>poprzez wygenerowanie zestawu słówek na wybrany temat z wykorzystaniem sztucznej inteligencji.</li>
    </ul>
    <p>
    W przypadku importu obrazu system wykorzystuje mechanizm OCR do rozpoznania tekstu, 
    a następnie przetwarza go do postaci par słówek. W trybie generowania tematycznego 
    użytkownik określa język, tematykę oraz liczbę fiszek, a system automatycznie tworzy 
    zestaw słownictwa przy użyciu zewnętrznego API sztucznej inteligencji.</p>
    <p>
    Podczas nauki aplikacja analizuje odpowiedzi użytkownika i dostosowuje kolejność wyświetlania 
    fiszek, koncentrując się na tych, które nie zostały jeszcze opanowane.
    </p>


    <h2>Mechanizm nauki</h2>
    <p>
       Każda fiszka posiada poziom zaawansowania, który zmienia się w zależności od poprawności 
       odpowiedzi użytkownika. Poprawne odpowiedzi zwiększają poziom fiszki, natomiast błędne 
       powodują jego obniżenie. Dzięki temu system realizuje adaptacyjny model nauki, w którym większy 
       nacisk kładziony jest na słowa sprawiające użytkownikowi trudność, 
       co zwiększa efektywność przyswajania materiału.
    </p>

    <h2>Technologie</h2>
    <ul>
        <li>PHP – logika aplikacji</li>
        <li>MySQL – przechowywanie danych</li>
        <li>HTML / CSS – interfejs użytkownika</li>
        <li>JavaScript – obsługa interakcji</li>
        <li>OCR (Tesseract) – rozpoznawanie tekstu z obrazu</li>
        <li>OpenAI API – generowanie słownictwa przy użyciu sztucznej inteligencji</li>
    </ul>

    <h2>Autor</h2>
    <p>
        Projekt wykonany w ramach pracy inżynierskiej.
    </p>
</main>

<?php
require __DIR__ . '/includes/footer.php';
?>
