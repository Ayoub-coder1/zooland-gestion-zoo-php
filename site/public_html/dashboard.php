<?php
require_once 'commun.php';

verifierConnexion();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Dashboard Zoo</title>
<link rel="stylesheet" href="css/dashboard.css">
</head>

<body>

<div class="container">

<h1>Menu</h1>

<div class="top-buttons">
    <a href="afficher.php" class="button">Afficher</a>
    <a href="ajouter.php" class="button">Ajouter</a>
    <a href="rechercher_modifier_supprimer.php" class="button">Rechercher / Modifier / Supprimer</a>
    <a href="complexe.php" class="button">Plus d'informations</a>
</div>

<div class="bottom-buttons">
    <a href="mdp.php" class="button">Modifier le mot de passe</a>
    <a href="logout.php" class="button logout">Déconnexion</a>
</div>

</div>

</body>
</html>
