<?php
require_once 'commun.php';

verifierConnexion();

/* connexion Oracle */
$conn = connecterOracle();

$message = "";

/* traitement du formulaire */
if (isset($_POST['nouveau_mdp'])) {
    $nouveau_mdp = $_POST['nouveau_mdp'];

    $nouveau_hash = password_hash($nouveau_mdp, PASSWORD_DEFAULT);

    $sql = "UPDATE Personnel SET Mot_de_passe = :mdp WHERE Id_personnel = :id";

    $stid = oci_parse($conn, $sql);

    if (!$stid) {
        $e = oci_error($conn);
        die(h($e['message'] ?? 'Erreur inconnue'));
    }

    oci_bind_by_name($stid, ":mdp", $nouveau_hash);
    oci_bind_by_name($stid, ":id", $_SESSION['user_id']);

    $r = oci_execute($stid, OCI_COMMIT_ON_SUCCESS);

    if ($r) {
        $message = "Mot de passe mis à jour avec succes !";
    } else {
        $message = "Erreur lors de la mise à jour du mot de passe.";
    }

    oci_free_statement($stid);
}

oci_close($conn);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Modifier mot de passe</title>

<link rel="stylesheet" href="css/mdp.css">
</head>

<body>
<div class="container">
    <h2>Modifier votre mot de passe</h2>

    <?php if ($message != "") { ?>
        <p class="message <?= strpos($message, 'Erreur') === 0 ? 'error' : '' ?>">
            <?= h($message) ?>
        </p>
    <?php } ?>

    <form method="POST">
        <input type="password" name="nouveau_mdp" placeholder="Nouveau mot de passe" required>
        <button type="submit">Modifier mon mot de passe</button>
    </form>

    <a href="dashboard.php">Retour à l'accueil</a>
</div>
</body>
</html>
?>
