<?php
// Picks the language: ?lang= first, then the cookie, then Russian.
const LANGS = ['kk', 'ru', 'en'];

$lang = $_GET['lang'] ?? $_COOKIE['lang'] ?? 'ru';
if (!in_array($lang, LANGS, true)) {
    $lang = 'ru'; // anything unknown (including arrays) falls back to Russian
}
if (($_GET['lang'] ?? null) === $lang) {
    setcookie('lang', $lang, [
        'expires' => time() + 31536000,
        'path' => '/',
        'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']),
    ]);
}

$T = require __DIR__ . "/../lang/$lang.php";

// Every text goes through htmlspecialchars, so nothing in the texts can inject HTML.
function t(string $key): string
{
    global $T;
    return htmlspecialchars($T[$key] ?? $key, ENT_QUOTES, 'UTF-8');
}

// Link to one of our pages that keeps the current language.
function url(string $file): string
{
    global $lang;
    return $file . '?lang=' . $lang;
}
