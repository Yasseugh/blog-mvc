<?php
// Renvoie la liste de tous les billets, triés par identifiant décroissant
function getBillets() {
    // Connexion à la base
    $bdd = new PDO(
        'mysql:host=localhost;dbname=monblog;charset=utf8',
        'root',
        ''
    );

    // Récupération des billets
    $sql = 'SELECT BIL_ID AS id,
                   BIL_DATE AS date,
                   BIL_TITRE AS titre,
                   BIL_CONTENU AS contenu
            FROM T_BILLET
            ORDER BY BIL_ID DESC';

    $billets = $bdd->query($sql);

    return $billets;
}
