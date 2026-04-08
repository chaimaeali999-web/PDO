<?php

require_once 'connexion.php';

function obtenirRecettes($pdo) {
    
  
       
        $stmt = $pdo->query("SELECT * FROM recipes");
  
    
        
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}