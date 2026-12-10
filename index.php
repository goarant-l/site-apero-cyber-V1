<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$page = $_GET['page'] ?? 'accueil';
$fichier = $page . '.php';

if (($page) && file_exists($fichier)) {
    include('./header.php');
    include($fichier);
    include('./footer.php');
} else {
    include('404.php');
    exit();
}

?>