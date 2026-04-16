<?php
/**
 * IDENTIGUARD — Main Router (index.php)
 * Routes to the appropriate page based on ?page= parameter
 */

// Default page
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Whitelist of allowed pages (security)
$allowedPages = ['home', 'technology', 'use-cases', 'contact'];

if (!in_array($page, $allowedPages)) {
    $page = 'home';
}

// Include header
require_once 'includes/header.php';

// Include the requested page
$pageFile = "pages/{$page}.php";
if (file_exists($pageFile)) {
    require_once $pageFile;
} else {
    require_once 'pages/home.php';
}

// Include footer
require_once 'includes/footer.php';
