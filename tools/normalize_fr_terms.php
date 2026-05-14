<?php

declare(strict_types=1);

$path = __DIR__ . '/../lang/fr.json';
if (!is_file($path)) {
    fwrite(STDERR, "fr.json not found.\n");
    exit(1);
}

$json = file_get_contents($path);
if ($json === false) {
    fwrite(STDERR, "Unable to read fr.json.\n");
    exit(1);
}

$data = json_decode($json, true);
if (!is_array($data)) {
    fwrite(STDERR, "Invalid fr.json JSON structure.\n");
    exit(1);
}

$normalized = [];
foreach ($data as $ar => $fr) {
    if (!is_string($ar) || !is_string($fr)) {
        continue;
    }

    $fr = preg_replace('/\bPolitiques\b/u', 'Polices', $fr) ?? $fr;
    $fr = preg_replace('/\bpolitiques\b/u', 'polices', $fr) ?? $fr;
    $fr = preg_replace('/\bPolitique\b/u', 'Police', $fr) ?? $fr;
    $fr = preg_replace('/\bpolitique\b/u', 'police', $fr) ?? $fr;
    $fr = preg_replace('/\bstratégies\b/u', 'polices', $fr) ?? $fr;
    $fr = preg_replace('/\bstratégie\b/u', 'police', $fr) ?? $fr;
    $fr = preg_replace('/\brevendication\b/u', 'sinistre', $fr) ?? $fr;
    $fr = preg_replace('/\brevendications\b/u', 'sinistres', $fr) ?? $fr;
    $fr = preg_replace('/\bréclamation\b/u', 'sinistre', $fr) ?? $fr;
    $fr = preg_replace('/\bréclamations\b/u', 'sinistres', $fr) ?? $fr;
    $fr = preg_replace('/\bdemande\b/u', 'sinistre', $fr) ?? $fr;
    $fr = preg_replace('/\bdemandes\b/u', 'sinistres', $fr) ?? $fr;

    $normalized[$ar] = $fr;
}

$forced = [
    'البوليصة' => 'Police',
    'البواليص' => 'Polices',
    'بوليصة' => 'Police',
    'قائمة المطالبات' => 'Liste des sinistres',
    'المطالبات' => 'Sinistres',
    'المطالبة' => 'Sinistre',
    'أنواع المطالبات' => 'Types de sinistres',
    'أداءات الشركات' => 'Paiements compagnies',
    'تسجيل الخروج' => 'Se déconnecter',
    'الملف الشخصي' => 'Profil',
    'لوحة التحكم' => 'Tableau de bord',
    'إعدادات النظام' => 'Paramètres système',
    'تسجيل الدخول' => 'Connexion',
];

foreach ($forced as $ar => $fr) {
    $normalized[$ar] = $fr;
}

$normalized['تم حفظ الإعدادات بنجاح'] = 'Paramètres enregistrés avec succès';
$normalized['تسجيل الدخول إلى نظام إدارة التأمين'] = 'Connexion au système de gestion d\'assurance';

ksort($normalized, SORT_STRING);

$encoded = json_encode($normalized, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
if ($encoded === false) {
    fwrite(STDERR, "Failed to encode normalized translations.\n");
    exit(1);
}

file_put_contents($path, $encoded . PHP_EOL);
echo 'Normalized keys: ' . count($normalized) . PHP_EOL;
