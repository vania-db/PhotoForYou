<?php
declare(strict_types=1);
require_once __DIR__ . '/config/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Méthode non autorisée.');
}
if (!verifyCsrfToken($_POST['csrf_token'] ?? null)) {
    http_response_code(403);
    exit('Requête refusée.');
}
unset($_SESSION['user']);
session_regenerate_id(true);
header('Location: index.php');
exit;
