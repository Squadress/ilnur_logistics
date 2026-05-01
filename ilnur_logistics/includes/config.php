<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('SITE_NAME', 'ILNUR Logistics');
$scriptDir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? ''));
if (substr($scriptDir, -6) === '/admin') {
    $scriptDir = substr($scriptDir, 0, -6);
}
define('BASE_URL', $scriptDir === '/' ? '' : rtrim($scriptDir, '/'));

define('DB_HOST', 'localhost');
define('DB_NAME', 'ilnur_logistics');
define('DB_USER', 'root');
define('DB_PASS', '');

$allowedLangs = ['ru', 'kk', 'en'];
if (isset($_GET['lang']) && in_array($_GET['lang'], $allowedLangs, true)) {
    $_SESSION['lang'] = $_GET['lang'];
}

$lang = $_SESSION['lang'] ?? 'ru';
if (!in_array($lang, $allowedLangs, true)) {
    $lang = 'ru';
}

require_once __DIR__ . '/../lang/' . $lang . '.php';

function t(string $key): string
{
    global $translations;
    return htmlspecialchars($translations[$key] ?? $key, ENT_QUOTES, 'UTF-8');
}

function raw_t(string $key): string
{
    global $translations;
    return $translations[$key] ?? $key;
}

function current_lang(): string
{
    return $_SESSION['lang'] ?? 'ru';
}

function lang_url(string $langCode): string
{
    $path = strtok($_SERVER['REQUEST_URI'], '?') ?: '/';
    $params = $_GET;
    $params['lang'] = $langCode;
    return htmlspecialchars($path . '?' . http_build_query($params), ENT_QUOTES, 'UTF-8');
}

function e(?string $value): string
{
    return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8');
}

function is_admin_logged_in(): bool
{
    return !empty($_SESSION['admin_id']);
}

function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}
