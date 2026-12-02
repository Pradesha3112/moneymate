<?php
$theme     = Auth::user()['theme_pref'] ?? ($_COOKIE['mm_theme'] ?? 'light');
$siteName  = site_setting('site_name', APP_NAME);
$pageTitle = ($title ?? '') !== '' ? ($title . ' · ' . $siteName) : $siteName;
?>
<!doctype html>
<html lang="en" data-theme="<?= e($theme) ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light dark">
    <meta name="description" content="<?= e(site_setting('site_tagline', 'Track. Save. Share.')) ?>">
    <title><?= e($pageTitle) ?></title>
    <link rel="stylesheet" href="<?= asset('css/theme.css') ?>">
    <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
</head>
<body>