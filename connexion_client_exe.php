<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pseudo = $_POST['pseudo'] ?? '';
$mdp = $_POST['mdp']    ?? '';

require_once __DIR__ . '/vendor/autoload.php';
require_once __DIR__ . '/gestion_secrets.php';
require "./info.BDD.php";

$ipClient = $_SERVER['REMOTE_ADDR'] ?? 'IP inconnue';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php?page=connexion_client");
    exit();
}

//Assainissement et validation côté serveur
$pseudo = trim($pseudo);

if ($pseudo === '' || $mdp === '') {
    error_log("[AUTH_CLIENT] [WARN] Echec de la connexion (champs manquants). - IP={$ipClient}");
    $message = "Veuillez saisir votre identifiant et votre mot de passe.";
    header("Location: index.php?page=connexion_client&erreur=" . urlencode($message));
    exit();
}

if (mb_strlen($pseudo) > 32) {
    error_log("[AUTH_CLIENT] [WARN] Echec de la connexion (pseudo trop long). - IP={$ipClient}");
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
    error_log("[AUTH_CLIENT] [AUTH] Echec de la connexion client pseudo=" . $pseudo . " ip=" . $ipClient);
    $message = "Identifiant ou mot de passe incorrect.";
    header("location:index.php?page=connexion_client&erreur=" . urlencode($message));
    exit();
}
    session_regenerate_id(true);
    $_SESSION['client_user'] = $client['pseudo'];
    $_SESSION['client_nom'] = $client['nom'];
    $_SESSION['client_prenom'] = $client['prenom'];

    error_log("[AUTH_CLIENT] [AUTH] Connexion réussie pour le client pseudo=" . $pseudo . " ip=" . $ipClient);

    $message = "Ravi de vous revoir, " . $client['prenom'] . " !";
    header("location:index.php?page=accueil&info=" . urlencode($message));
    exit();

} catch (PDOException $e) {
    error_log("[AUTH_CLIENT] [AUTH] Erreur SQL BDD lors de la connexion client pseudo=" . $pseudo . " ip=" . $ipClient . " err=" . $e->getMessage());
    $message = "Erreur technique lors de la connexion.";
    header("Location: index.php?page=connexion_client&erreur=" . urlencode($message));
    exit();
}

?>