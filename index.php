<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$pages_autorisees = [
   'accueil',
   'apropos',
   'contact',
   'connexion',            
   'connexion_exe',        
   'admin',                
   'deconnexion',        
   'connexion_choix',     
   'connexion_client',    
   'connexion_client_exe', 
   'inscription_client',   
   'inscription_client_exe',
   'detail_produit',      
   'ajout_panier_exe',
   'detail_produit',
   'ajout_panier',
   'details_panier',
   'historique_commande',
   'supprimer_panier_exe',
   'valider_commande_exe',
   'mentions_legales'    
];

$page = $_GET['page'] ?? 'accueil';
$fichier = $page . '.php';

if (in_array($page, $pages_autorisees) && file_exists($fichier)) {
    include('./header.php');
    include($fichier);
    include('./footer.php');
} else {
    include('404.php');
    exit();
}

?>