<?php

// plik z kluczem nie jest w repozytorium, więc po sklonowaniu może go brakować
if (is_file(__DIR__ . '/../config/openai.php')) {
    require_once __DIR__ . '/../config/openai.php';
}

function isOpenAIConfigured(): bool
{
    return defined('OPENAI_API_KEY')
        && defined('OPENAI_MODEL')
        && !in_array(OPENAI_API_KEY, ['', 'your-api-key-here'], true);
}

function generatePairsFromAI(
    string $sourceLang,
    string $targetLang,
    string $topic,
    int $amount
): array {

    $prompt = <<<PROMPT
You are a language learning assistant.

Generate {$amount} vocabulary word pairs.

Topic: {$topic}
Source language: {$sourceLang}
Target language: {$targetLang}

Rules:
- basic, everyday vocabulary
- single words only (no phrases)
- no explanations
- no numbering

Output format:
One pair per line, exactly like:
airport | lotnisko
plane | samolot
PROMPT;

    $response = callOpenAI($prompt);

    // model może zwrócić więcej par, niż było w poleceniu
    $pairs = array_slice(parseAIPairs($response), 0, $amount);

    if (count($pairs) < 3) {
        throw new Exception('AI zwróciło zbyt mało par słówek.');
    }

    return $pairs;
}

function callOpenAI(string $prompt): string
{
    $apiKey = OPENAI_API_KEY;

    $payload = [
        'model' => OPENAI_MODEL,
        'messages' => [
            [
                'role' => 'system',
                'content' => 'You are a helpful language learning assistant.'
            ],
            [
                'role' => 'user',
                'content' => $prompt
            ]
        ],
        'temperature' => 0.7,
    ];

    $ch = curl_init('https://api.openai.com/v1/chat/completions');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 60,
        CURLOPT_HTTPHEADER => [
            'Content-Type: application/json',
            'Authorization: Bearer ' . $apiKey,
        ],
        CURLOPT_POSTFIELDS => json_encode($payload),
    ]);

    $response = curl_exec($ch);

    if ($response === false) {
        throw new Exception('Błąd CURL: ' . curl_error($ch));
    }

    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    $data = json_decode($response, true);

    if ($httpCode !== 200) {
        $msg = $data['error']['message'] ?? 'Nieznany błąd API';
        throw new Exception('OpenAI API error: ' . $msg);
    }

    $content = $data['choices'][0]['message']['content'] ?? null;


    if (!$content) {
        throw new Exception('Niepoprawna odpowiedź OpenAI (brak content)');
    }

    return $content;
}


function parseAIPairs(string $content): array
{
    $lines = preg_split('/\r\n|\r|\n/', trim($content));

    $flashcards = [];

    foreach ($lines as $line) {
        if (!str_contains($line, '|')) {
            continue;
        }

        [$front, $back] = array_map('trim', explode('|', $line, 2));

        if ($front !== '' && $back !== '') {
            $flashcards[] = [
                'front_word' => $front,
                'back_word'  => $back,
            ];
        }
    }

    return $flashcards;
}
