<?php

// 1) On charge le modèle
require 'Modele.php';

// 2) On récupère les données
$billets = getBillets();

// 3) On charge la vue qui va afficher ces données
require 'vueAccueil.php';
