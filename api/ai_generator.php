<?php

/**
 * Generuje pary słówek (mock / placeholder pod AI)
 *
 * @param string $sourceLang  np. 'eng'
 * @param string $targetLang  np. 'pol'
 * @param string $topic       tematyka słówek
 * @param int    $amount      liczba fiszek
 *
 * @return array
 */


function generatePairsFromAI(
    string $sourceLang,
    string $targetLang,
    string $topic,
    int $amount
): array {

    $prompt = <<<PROMPT
    You are a language learning assistant.
    Generate a list of vocabulary word pairs for language learning.
    Requirements:
    - Topic: {$topic}
    - Source language: {$sourceLang}
    - Target language: {$targetLang}
    - Number of word pairs: {$amount}
    - Difficulty: basic, everyday vocabulary
    - Words should be single words
    Output format:
    source_word | target_word
    PROMPT;

    // fallback jeśli temat nieznany
    $aiResponse = '';

    // losowanie
    shuffle($pairs);

    return array_slice($pairs, 0, $amount);
}
