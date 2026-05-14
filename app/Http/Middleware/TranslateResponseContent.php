<?php

namespace App\Http\Middleware;

use Closure;
use DOMDocument;
use DOMXPath;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TranslateResponseContent
{
    private static ?array $cachedFrenchMap = null;
    private static ?array $cachedFrenchReplacementMap = null;

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (app()->getLocale() !== 'fr') {
            return $response;
        }

        $routeName = (string) optional($request->route())->getName();
        if (
            $request->is('login') ||
            $request->is('logout') ||
            $request->is('register') ||
            $request->is('forgot-password') ||
            $request->is('reset-password*') ||
            str_starts_with($routeName, 'password.') ||
            str_starts_with($routeName, 'verification.')
        ) {
            return $response;
        }

        if (!method_exists($response, 'getContent')) {
            return $response;
        }

        $contentType = (string) $response->headers->get('Content-Type', '');
        if (!str_contains($contentType, 'text/html')) {
            return $response;
        }

        $content = $response->getContent();
        if (!is_string($content) || trim($content) === '') {
            return $response;
        }

        $map = $this->loadFrenchMap();
        if ($map === []) {
            return $response;
        }

        $translated = $this->translateHtml($content, $map);
        if ($translated !== null) {
            $response->setContent($translated);
        }

        return $response;
    }

    private function translateHtml(string $html, array $map): ?string
    {
        libxml_use_internal_errors(true);

        $protectedAttributes = [];
        $protectedHtml = $this->protectDirectiveAttributes($html, $protectedAttributes);

        $dom = new DOMDocument('1.0', 'UTF-8');

        $options = 0;
        if (defined('LIBXML_HTML_NOERROR')) {
            $options |= constant('LIBXML_HTML_NOERROR');
        }
        if (defined('LIBXML_HTML_NOWARNING')) {
            $options |= constant('LIBXML_HTML_NOWARNING');
        }

        $loaded = $options === 0
            ? $dom->loadHTML('<?xml encoding="UTF-8">' . $protectedHtml)
            : $dom->loadHTML('<?xml encoding="UTF-8">' . $protectedHtml, $options);

        if (!$loaded) {
            libxml_clear_errors();
            return null;
        }

        $xpath = new DOMXPath($dom);

        $textNodes = $xpath->query(
            '//text()[normalize-space() != "" and not(ancestor::script) and not(ancestor::style) and not(ancestor::noscript) and not(ancestor::template)]'
        );

        if ($textNodes !== false) {
            foreach ($textNodes as $textNode) {
                $original = $textNode->nodeValue ?? '';
                if ($original === '' || !$this->containsArabic($original)) {
                    continue;
                }

                $translated = $this->translateText($original, $map);
                if ($translated !== $original) {
                    $textNode->nodeValue = $translated;
                }
            }
        }

        $attributeNodes = $xpath->query('//*[@placeholder or @title or @aria-label or @alt or @value]');
        if ($attributeNodes !== false) {
            foreach ($attributeNodes as $element) {
                foreach (['placeholder', 'title', 'aria-label', 'alt', 'value'] as $attribute) {
                    if (!$element->hasAttribute($attribute)) {
                        continue;
                    }

                    if ($attribute === 'value' && !$this->shouldTranslateValueAttribute($element->nodeName, $element->getAttribute('type'))) {
                        continue;
                    }

                    $original = $element->getAttribute($attribute);
                    if ($original === '' || !$this->containsArabic($original)) {
                        continue;
                    }

                    $translated = $this->translateText($original, $map);
                    if ($translated !== $original) {
                        $element->setAttribute($attribute, $translated);
                    }
                }
            }
        }

        $result = $dom->saveHTML();
        libxml_clear_errors();
        if (!is_string($result)) {
            return null;
        }

        $result = preg_replace('/^<\?xml[^>]+>\s*/', '', $result) ?? $result;
        if ($protectedAttributes !== []) {
            $result = strtr($result, $protectedAttributes);
        }

        return $result;
    }

    private function protectDirectiveAttributes(string $html, array &$protectedAttributes): string
    {
        $counter = 0;

        $pattern = '/\s([@:][a-zA-Z0-9_\.\-:]+|x-[a-zA-Z0-9_\-]+:[a-zA-Z0-9_\.\-]+)\s*=\s*(["\'])(.*?)\2/us';
        $rewritten = preg_replace_callback($pattern, function (array $match) use (&$protectedAttributes, &$counter): string {
            $originalName = $match[1];
            $quote = $match[2];
            $value = $match[3];
            $safeName = 'data-cdx-attr-' . $counter++;
            $protectedAttributes[$safeName] = $originalName;

            return ' ' . $safeName . '=' . $quote . $value . $quote;
        }, $html);

        return is_string($rewritten) ? $rewritten : $html;
    }

    private function shouldTranslateValueAttribute(string $nodeName, string $type): bool
    {
        $nodeName = strtolower($nodeName);
        $type = strtolower($type);

        if ($nodeName === 'button' || $nodeName === 'option') {
            return true;
        }

        if ($nodeName !== 'input') {
            return false;
        }

        return in_array($type, ['submit', 'button', 'reset'], true);
    }

    private function translateText(string $text, array $map): string
    {
        if (isset($map[$text])) {
            return $map[$text];
        }

        $trimmed = trim($text);
        if ($trimmed !== '' && isset($map[$trimmed])) {
            $prefix = '';
            $suffix = '';

            if (preg_match('/^\s+/u', $text, $m)) {
                $prefix = $m[0];
            }
            if (preg_match('/\s+$/u', $text, $m)) {
                $suffix = $m[0];
            }

            return $prefix . $map[$trimmed] . $suffix;
        }

        $translated = $this->translateFragments($text, $map);

        return $translated !== '' ? $translated : $text;
    }

    private function translateFragments(string $text, array $map): string
    {
        $replacementMap = self::$cachedFrenchReplacementMap;
        if ($replacementMap === null) {
            $replacementMap = $map;
            uksort($replacementMap, static fn (string $a, string $b): int => mb_strlen($b) <=> mb_strlen($a));
            self::$cachedFrenchReplacementMap = $replacementMap;
        }

        $translated = $text;
        foreach ($replacementMap as $arabic => $french) {
            if (mb_strlen($arabic) < 2 || !str_contains($translated, $arabic)) {
                continue;
            }

            $translated = str_replace($arabic, $french, $translated);
        }

        return $translated;
    }

    private function loadFrenchMap(): array
    {
        if (self::$cachedFrenchMap !== null) {
            return self::$cachedFrenchMap;
        }

        $path = lang_path('fr.json');
        if (!is_file($path)) {
            self::$cachedFrenchMap = [];
            return self::$cachedFrenchMap;
        }

        $json = @file_get_contents($path);
        if ($json === false || trim($json) === '') {
            self::$cachedFrenchMap = [];
            return self::$cachedFrenchMap;
        }

        $decoded = json_decode($json, true);
        if (!is_array($decoded)) {
            self::$cachedFrenchMap = [];
            return self::$cachedFrenchMap;
        }

        $map = [];
        foreach ($decoded as $arabic => $french) {
            if (!is_string($arabic) || !is_string($french)) {
                continue;
            }

            $normalizedArabic = $this->normalizeArabicKey($arabic);
            if ($normalizedArabic === null) {
                continue;
            }

            $normalizedFrench = $this->normalizeFrenchValue($french);
            if ($normalizedFrench === '') {
                continue;
            }

            $map[$normalizedArabic] = $normalizedFrench;
        }

        // Domain overrides and correction of low-quality auto translations.
        $map['البوليصة'] = 'Police';
        $map['البواليص'] = 'Polices';
        $map['المطالبة'] = 'Sinistre';
        $map['المطالبات'] = 'Sinistres';
        $map['أنواع المطالبات'] = 'Types de sinistres';
        $map['قائمة المطالبات'] = 'Liste des sinistres';
        $map['أداءات الشركات'] = 'Paiements compagnies';
        $map['أداء لشركة'] = 'Paiement compagnie';
        $map['مخزون attestation auto'] = 'Stock attestation auto';
        $map['تنبيه مخزون attestation auto'] = 'Alerte stock attestation auto';

        $map['الصندوق'] = 'La caisse';
        $map['الصناديق'] = 'Caisses';
        $map['الصندوق النقدي'] = 'La caisse';
        $map['حساب بنكي'] = 'Compte bancaire';
        $map['تحويل بنكي'] = 'Virement bancaire';
        $map['شيك'] = 'Chèque';
        $map['شيكات'] = 'Chèques';
        $map['شيكات قيد التحصيل'] = 'Chèques à encaisser';
        $map['مديون'] = 'En dette';
        $map['غير مؤدى'] = 'Non payé';
        $map['مؤدى'] = 'Payé';
        $map['جزئي'] = 'Partiel';
        $map['د.م'] = 'DH';
        $map['دين'] = 'Dette';
        $map['التهيئة الافتتاحية'] = 'Configuration initiale';

        self::$cachedFrenchMap = $map;
        self::$cachedFrenchReplacementMap = null;
        return self::$cachedFrenchMap;
    }

    private function containsArabic(string $text): bool
    {
        return (bool) preg_match('/[\x{0600}-\x{06FF}]/u', $text);
    }

    private function normalizeArabicKey(string $text): ?string
    {
        $text = trim($text);
        if ($text === '') {
            return null;
        }

        if ($this->containsArabic($text)) {
            return $text;
        }

        $fixed = $this->repairMojibake($text);
        if ($this->containsArabic($fixed)) {
            return trim($fixed);
        }

        return null;
    }

    private function normalizeFrenchValue(string $text): string
    {
        $text = trim($text);
        if ($text === '') {
            return '';
        }

        $fixed = $this->repairMojibake($text);
        if ($this->mojibakeScore($fixed) < $this->mojibakeScore($text)) {
            return $fixed;
        }

        return $text;
    }

    private function repairMojibake(string $text): string
    {
        if ($text === '' || $this->containsArabic($text)) {
            return $text;
        }

        $fixed = @iconv('ISO-8859-1', 'UTF-8//IGNORE', $text);
        if (!is_string($fixed) || $fixed === '') {
            return $text;
        }

        return $fixed;
    }

    private function mojibakeScore(string $text): int
    {
        preg_match_all('/[ÃƒÃ˜Ã™Ã¢Ã°]/u', $text, $matches);
        return count($matches[0] ?? []);
    }
}
