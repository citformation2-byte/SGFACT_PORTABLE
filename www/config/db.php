<?php

/*
========================================
SGFACT
Connexion SQLite Portable
Base : facture.db
========================================
*/

try {

    $pdo = new PDO("sqlite:../database/facture.db");

    // Gestion des erreurs PDO
    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

    // Mode fetch automatique
    $pdo->setAttribute(
        PDO::ATTR_DEFAULT_FETCH_MODE,
        PDO::FETCH_ASSOC
    );

} catch (PDOException $e) {

    die("
        <h2 style='color:red'>
            Erreur de connexion SQLite :
        </h2>
        <p>" . $e->getMessage() . "</p>
    ");
}

?>

