<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Northstar Studio — a student portfolio built with CodeIgniter 4.">
    <title><?= esc($title ?? 'Northstar Studio') ?> · Northstar Studio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/style.css') ?>">
</head>
<body>
<div class="site-shell">
    <header class="site-header">
        <a class="brand" href="<?= base_url('/') ?>" aria-label="Northstar Studio home">
            <span class="brand-mark">N</span><span>northstar<span class="brand-dot">.</span></span>
        </a>
        <nav class="main-nav" aria-label="Main navigation">
            <a class="<?= url_is('/') ? 'active' : '' ?>" href="<?= base_url('/') ?>">Home</a>
            <a class="<?= url_is('about') ? 'active' : '' ?>" href="<?= base_url('about') ?>">About</a>
            <a class="<?= url_is('projects') ? 'active' : '' ?>" href="<?= base_url('projects') ?>">Projects</a>
            <a class="<?= url_is('school') ? 'active' : '' ?>" href="<?= base_url('school') ?>">Our school</a>
        </nav>
        <a class="header-cta" href="<?= base_url('contact') ?>">Say hello <span>↗</span></a>
    </header>
    <main>
