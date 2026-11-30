<?php 
// Chargement de l'autoload de Composer
require_once __DIR__ . '/vendor/autoload.php';

// Chargement du fichier .env
$dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Chargement des variables d'environnement
$hashKey = $_ENV['HASH_KEY'] ?? $_SERVER['HASH_KEY'] ?? (getenv('HASH_KEY') ?: '');
$encryptionKey = $_ENV['ENCRYPTION_KEY'] ?? $_SERVER['ENCRYPTION_KEY'] ?? (getenv('ENCRYPTION_KEY') ?: '');
$pepper = $_ENV['PEPPER'] ?? $_SERVER['PEPPER'] ?? (getenv('PEPPER') ?: '');

function verifier($mdp, $salt, $hash, $pepper) {
    $prepared = hash_hmac('sha256', $salt . $mdp, $pepper);
    return password_verify($prepared, $hash);
}

function hasher_mdp (string $mdp, string $pepper): string {
    $salt = bin2hex(random_bytes(16));
    $prepared = hash_hmac('sha256', $salt . $mdp, $pepper);
    $hash = password_hash($prepared, PASSWORD_ARGON2ID );

    return [
        'sel' => $salt,
        'hash' => $hash,
    ];
	// return password_hash($mdp, PASSWORD_DEFAULT);
}

function verifier_mdp (string $mdp, string $salt, string $hash, string $pepper): bool {
    $prepared = hash_hmac('sha256', $salt . $mdp, $pepper);
	return password_verify($prepared, $hash);
}

function chiffrer_donnee (string $donnee, string $cle_chiffrement): string {
    $methode = 'AES-256-CBC';
    $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length($methode));
    $donnee_chiffree = openssl_encrypt($donnee, $methode, $cle_chiffrement, 0, $iv);
    return base64_encode($iv . $donnee_chiffree);
}

function dechiffrer_donnee (string $donnee_chiffree, string $cle_chiffrement): string {
    $methode = 'AES-256-CBC';
    $donnee_chiffree = base64_decode($donnee_chiffree);
    $iv_length = openssl_cipher_iv_length($methode);
    $iv = substr($donnee_chiffree, 0, $iv_length);
    $donnee_chiffree = substr($donnee_chiffree, $iv_length);
    return openssl_decrypt($donnee_chiffree, $methode, $cle_chiffrement, 0, $iv);
}

?>