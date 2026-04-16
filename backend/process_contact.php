<?php
/**
 * IDENTIGUARD — Contact Form Processing (Backend)
 * Traitement sécurisé du formulaire de contact
 */

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php?page=contact');
    exit;
}

// ==== 1. Récupérer et nettoyer les données ====
$nom        = trim(htmlspecialchars($_POST['nom'] ?? '', ENT_QUOTES, 'UTF-8'));
$entreprise = trim(htmlspecialchars($_POST['entreprise'] ?? '', ENT_QUOTES, 'UTF-8'));
$email      = trim(filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL));
$telephone  = trim(htmlspecialchars($_POST['telephone'] ?? '', ENT_QUOTES, 'UTF-8'));
$secteur    = trim(htmlspecialchars($_POST['secteur'] ?? '', ENT_QUOTES, 'UTF-8'));
$message    = trim(htmlspecialchars($_POST['message'] ?? '', ENT_QUOTES, 'UTF-8'));

// ==== 2. Validation ====
$errors = [];

if (empty($nom)) {
    $errors[] = 'Le nom est requis.';
}
if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Un email valide est requis.';
}
if (empty($message)) {
    $errors[] = 'Le message est requis.';
}

// If validation fails, redirect back with error
if (!empty($errors)) {
    $errorMsg = urlencode(implode(' ', $errors));
    header("Location: ../index.php?page=contact&status=error&msg={$errorMsg}");
    exit;
}

// ==== 3. Save to database (if available) ====
$saved = false;

try {
    require_once __DIR__ . '/../includes/db_connect.php';

    if (isset($pdo) && $pdo !== null) {
        $stmt = $pdo->prepare("
            INSERT INTO contact_requests (nom, entreprise, email, telephone, secteur, message)
            VALUES (:nom, :entreprise, :email, :telephone, :secteur, :message)
        ");
        $stmt->execute([
            ':nom'        => $nom,
            ':entreprise' => $entreprise,
            ':email'      => $email,
            ':telephone'  => $telephone,
            ':secteur'    => $secteur,
            ':message'    => $message,
        ]);
        $saved = true;
    }
} catch (Exception $e) {
    error_log("Erreur DB (contact) : " . $e->getMessage());
}

// ==== 4. Fallback: save to file if DB not available ====
if (!$saved) {
    $logDir  = __DIR__ . '/../data';
    if (!is_dir($logDir)) {
        mkdir($logDir, 0755, true);
    }
    $logFile = $logDir . '/contact_requests.json';

    $entry = [
        'date'       => date('Y-m-d H:i:s'),
        'nom'        => $nom,
        'entreprise' => $entreprise,
        'email'      => $email,
        'telephone'  => $telephone,
        'secteur'    => $secteur,
        'message'    => $message,
    ];

    $existing = [];
    if (file_exists($logFile)) {
        $existing = json_decode(file_get_contents($logFile), true) ?: [];
    }
    $existing[] = $entry;
    file_put_contents($logFile, json_encode($existing, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}

// ==== 5. Redirect with success ====
header("Location: ../index.php?page=contact&status=success");
exit;
