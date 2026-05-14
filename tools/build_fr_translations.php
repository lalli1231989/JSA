<?php

declare(strict_types=1);

/**
 * Build / update lang/fr.json from Arabic phrases found in views/controllers/services.
 *
 * Usage:
 *   php tools/build_fr_translations.php
 */

$basePath = realpath(__DIR__ . '/..');
if ($basePath === false) {
    fwrite(STDERR, "Unable to resolve base path.\n");
    exit(1);
}

$sourceDirs = [
    $basePath . DIRECTORY_SEPARATOR . 'resources' . DIRECTORY_SEPARATOR . 'views',
    $basePath . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'Http' . DIRECTORY_SEPARATOR . 'Controllers',
    $basePath . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'Services',
    $basePath . DIRECTORY_SEPARATOR . 'app' . DIRECTORY_SEPARATOR . 'Models',
];

$phrases = [];
foreach ($sourceDirs as $dir) {
    if (!is_dir($dir)) {
        continue;
    }

    $iterator = new RecursiveIteratorIterator(
        new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS)
    );

    /** @var SplFileInfo $file */
    foreach ($iterator as $file) {
        if (!$file->isFile()) {
            continue;
        }

        $path = $file->getPathname();
        if (!preg_match('/\.(php|blade\.php)$/i', $path)) {
            continue;
        }

        $content = @file_get_contents($path);
        if ($content === false) {
            continue;
        }

        // Capture translation helper strings: __('...')
        if (preg_match_all('/__\(\s*[\'"]([^\'"\n\r]*[\x{0600}-\x{06FF}][^\'"\n\r]*)[\'"]\s*\)/u', $content, $matches)) {
            foreach ($matches[1] as $phrase) {
                $phrase = normalizePhrase($phrase);
                if ($phrase !== '') {
                    $phrases[$phrase] = true;
                }
            }
        }

        // Capture Arabic text nodes between tags.
        if (preg_match_all('/>([^<]*[\x{0600}-\x{06FF}][^<]*)</u', $content, $matches)) {
            foreach ($matches[1] as $phrase) {
                $phrase = normalizePhrase($phrase);
                if ($phrase !== '') {
                    $phrases[$phrase] = true;
                }
            }
        }

        // Capture short Arabic strings in JS (alerts/placeholders).
        if (preg_match_all('/[\'"]([^\'"\n\r]{1,120}[\x{0600}-\x{06FF}][^\'"\n\r]{0,120})[\'"]/u', $content, $matches)) {
            foreach ($matches[1] as $phrase) {
                $phrase = normalizePhrase($phrase);
                if ($phrase !== '') {
                    $phrases[$phrase] = true;
                }
            }
        }
    }
}

$phrases = array_keys($phrases);
sort($phrases, SORT_STRING);

$langFile = $basePath . DIRECTORY_SEPARATOR . 'lang' . DIRECTORY_SEPARATOR . 'fr.json';
$translations = [];
if (is_file($langFile)) {
    $json = @file_get_contents($langFile);
    if ($json !== false) {
        $decoded = json_decode($json, true);
        if (is_array($decoded)) {
            $translations = $decoded;
        }
    }
}

$added = 0;
foreach ($phrases as $phrase) {
    if (isset($translations[$phrase])) {
        continue;
    }

    if (mb_strlen($phrase) > 160) {
        continue;
    }

    $translated = translateArToFr($phrase);
    if ($translated === null || $translated === '') {
        $translated = $phrase;
    }

    $translations[$phrase] = $translated;
    $added++;
    if ($added % 50 === 0) {
        echo "Added: {$added}" . PHP_EOL;
    }
}

ksort($translations, SORT_STRING);

$encoded = json_encode(
    $translations,
    JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
);

if ($encoded === false) {
    fwrite(STDERR, "Failed to encode fr.json\n");
    exit(1);
}

file_put_contents($langFile, $encoded . PHP_EOL);

echo "Phrases found: " . count($phrases) . PHP_EOL;
echo "Added translations: {$added}" . PHP_EOL;
echo "Total fr keys: " . count($translations) . PHP_EOL;

function normalizePhrase(string $phrase): string
{
    $phrase = html_entity_decode($phrase, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    $phrase = preg_replace('/\s+/u', ' ', trim($phrase)) ?? '';
    $phrase = trim($phrase, " \t\n\r\0\x0B|");

    // Skip tiny fragments and pure punctuation.
    if ($phrase === '' || mb_strlen($phrase) < 2) {
        return '';
    }
    if (!preg_match('/[\x{0600}-\x{06FF}]/u', $phrase)) {
        return '';
    }

    $blocked = ['{{', '}}', '$', '->', '::', '<?', '?>', '@', ';', '<', '>', '[', ']', '='];
    foreach ($blocked as $token) {
        if (str_contains($phrase, $token)) {
            return '';
        }
    }

    return $phrase;
}

function translateArToFr(string $text): ?string
{
    $url = 'https://translate.googleapis.com/translate_a/single?client=gtx&sl=ar&tl=fr&dt=t&q=' . rawurlencode($text);
    $context = stream_context_create([
        'http' => [
            'timeout' => 6,
            'header' => "User-Agent: Mozilla/5.0\r\n",
        ],
    ]);

    $json = @file_get_contents($url, false, $context);
    if ($json === false) {
        return null;
    }

    $decoded = json_decode($json, true);
    if (!is_array($decoded) || !isset($decoded[0]) || !is_array($decoded[0])) {
        return null;
    }

    $parts = [];
    foreach ($decoded[0] as $segment) {
        if (is_array($segment) && isset($segment[0]) && is_string($segment[0])) {
            $parts[] = $segment[0];
        }
    }

    $translated = trim(implode('', $parts));
    return $translated !== '' ? $translated : null;
}
