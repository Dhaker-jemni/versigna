<?php
/**
 * IDENTIGUARD — Header (Navigation)
 */

// Determine current page for active link
$currentPage = isset($_GET['page']) ? $_GET['page'] : 'home';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="IdentiGuard — Plateforme de certification d'identité numérique en temps réel. Protégez votre entreprise contre les deepfakes et l'usurpation d'identité par IA.">
    <meta name="keywords" content="anti-deepfake, protection identité, biométrie, cryptographie, sécurité numérique">
    <meta name="author" content="IdentiGuard">
    <title>IdentiGuard — Protection de l'Identité Numérique Anti-Deepfake</title>

    <!-- Favicon (shield emoji fallback) -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>🛡️</text></svg>">

    <!-- Font Awesome (icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<!-- ===== NAVBAR ===== -->
<nav class="navbar" id="navbar">
    <div class="container">
        <a href="index.php" class="navbar-brand">
            <div class="logo-icon"><i class="fas fa-shield-halved"></i></div>
            <div class="brand-text">Identi<span>Guard</span></div>
        </a>

        <div class="nav-links" id="navLinks">
            <a href="index.php?page=home" class="<?= $currentPage === 'home' ? 'active' : '' ?>">Accueil</a>
            <a href="index.php?page=technology" class="<?= $currentPage === 'technology' ? 'active' : '' ?>">Technologie</a>
            <a href="index.php?page=use-cases" class="<?= $currentPage === 'use-cases' ? 'active' : '' ?>">Cas d'Usage</a>
            <a href="index.php?page=contact" class="<?= $currentPage === 'contact' ? 'active' : '' ?>">Contact</a>
            <a href="index.php?page=contact" class="btn btn-primary nav-cta"><i class="fas fa-rocket"></i> Démo Gratuite</a>
        </div>

        <button class="nav-toggle" id="navToggle" aria-label="Menu de navigation">
            <span></span><span></span><span></span>
        </button>
    </div>
</nav>
