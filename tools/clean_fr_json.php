<?php

declare(strict_types=1);

$path = __DIR__ . '/../lang/fr.json';
if (!is_file($path)) {
    fwrite(STDERR, "fr.json not found.\n");
    exit(1);
}

$json = file_get_contents($path);
$decoded = json_decode($json ?: '', true);
if (!is_array($decoded)) {
    fwrite(STDERR, "Invalid fr.json\n");
    exit(1);
}

$clean = [];
foreach ($decoded as $ar => $fr) {
    if (!is_string($ar) || !is_string($fr)) {
        continue;
    }
    if (!isCleanPhrase($ar)) {
        continue;
    }
    if (trim($fr) === '') {
        continue;
    }
    $clean[$ar] = $fr;
}

ksort($clean, SORT_STRING);
file_put_contents($path, json_encode($clean, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL);

echo 'Original keys: ' . count($decoded) . PHP_EOL;
echo 'Clean keys: ' . count($clean) . PHP_EOL;

function isCleanPhrase(string $text): bool
{
    $text = trim($text);
    if ($text === '' || mb_strlen($text) < 2 || mb_strlen($text) > 140) {
        return false;
    }

    if (!preg_match('/[\x{0600}-\x{06FF}]/u', $text)) {
        return false;
    }

    $blocked = ['{{', '}}', '$', '->', '::', '<?', '?>', '@', ';', '<', '>', '[', ']', '='];
    foreach ($blocked as $token) {
        if (str_contains($text, $token)) {
            return false;
        }
    }

    return true;
}

