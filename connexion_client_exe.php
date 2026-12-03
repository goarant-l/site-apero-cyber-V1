<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pseudo = $_POST['pseudo'] ?? '';
$mdp = $_POST['mdp']    ?? '';

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/gestion_secrets.php';
require "./info.BDD.php";

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php?page=connexion_client");
    exit();
}

//Assainissement et validation côté serveur
$pseudo = trim($pseudo);
$ipClient = $_SERVER['REMOTE_ADDR'] ?? 'IP inconnue';
// TODO: Ajouter une vérification de l adresse IP pour limiter les tentatives de connexion depuis la même IP (anti-brute force)

if ($pseudo === '' || $mdp === '') {
    error_log("[AUTH_CLIENT] [WARN] Champs manquants lors d'une tentative de connexion. - IP={$ipClient}");
    header("Location: index.php?page=connexion_client&erreur=" . urlencode("Veuillez saisir votre identifiant et votre mot de passe."));
    exit();
}


// if ($pseudo === '' || $mdp === '') {
//     $message = "Veuillez saisir votre identifiant et votre mot de passe.";
//     header("Location: index.php?page=connexion_client&erreur=" . urlencode($message));
//     exit();
// }

if (mb_strlen($pseudo) > 32) {
    $message = "Identifiant ou mot de passe incorrect.";
    header("Location: index.php?page=connexion_client&erreur=" . urlencode($message));
    exit();
}

try {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Requête préparée pour éviter les injections SQL
// Récupération du client uniquement par pseudo
    $requeteSQL = "SELECT pseudo, mdp, sel, nom, prenom FROM client WHERE pseudo = :pseudo";
    $stmt = $pdo->prepare($requeteSQL);
    $stmt->execute(['pseudo' => $pseudo]);
    $client = $stmt->fetch(PDO::FETCH_ASSOC);

//Vérification du mot de passe haché avec verifier_mdp()
if (
    $client === false || 
    empty($client['sel']) ||
    !verifier_mdp($mdp, $client['sel'], $client['mdp'], $pepper)) {
    $message = "Identifiant ou mot de passe incorrect.";
    header("location:index.php?page=connexion_client&erreur=" . urlencode($message));
    exit();
}
    session_regenerate_id(true);
    $_SESSION['client_user'] = $client['pseudo'];
    $_SESSION['client_nom'] = $client['nom'];
    $_SESSION['client_prenom'] = $client['prenom'];

    $message = "Ravi de vous revoir, " . $client['prenom'] . " !";
    header("location:index.php?page=accueil&info=" . urlencode($message));
    exit();

} catch (PDOException $e) {
    $message = "Erreur technique lors de la connexion.";
    header("Location: index.php?page=connexion_client&erreur=" . urlencode($message));
    exit();
}

?>