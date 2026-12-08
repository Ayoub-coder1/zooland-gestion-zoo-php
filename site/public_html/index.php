<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once 'commun.php';

$erreur = "";

/* connexion Oracle */
$conn = connecterOracle();

/* traitement formulaire */
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = trim($_POST['id_personnel'] ?? '');
    $mdp = $_POST['mdp'] ?? '';

    if ($id === '' || $mdp === '') {
        $erreur = "Veuillez remplir tous les champs.";
    } else {

        $sql = "SELECT ID_PERSONNEL, MOT_DE_PASSE
                FROM PERSONNEL
                WHERE ID_PERSONNEL = :id";

        $stid = oci_parse($conn, $sql);

        if (!$stid) {
            $e = oci_error($conn);
            die("Erreur préparation requête : " . h($e['message'] ?? 'Erreur inconnue'));
        }

        oci_bind_by_name($stid, ":id", $id);

        $ok = oci_execute($stid);

        if (!$ok) {
            $e = oci_error($stid);
            oci_free_statement($stid);
            die("Erreur exécution requête : " . h($e['message'] ?? 'Erreur inconnue'));
        }

        $user = oci_fetch_assoc($stid);
        oci_free_statement($stid);

        if ($user) {
            $mdpBdd = $user['MOT_DE_PASSE'];
            $connexionReussie = false;

            if (est_hasher($mdpBdd)) {
                if (password_verify($mdp, $mdpBdd)) {
                    $connexionReussie = true;
                }
            } else {
                if ($mdp === $mdpBdd) {
                    $connexionReussie = true;
                }
            }

            if ($connexionReussie) {
                $sqlRole = "SELECT ROLE FROM PERSONNEL WHERE ID_PERSONNEL = :id";
                $stidRole = oci_parse($conn, $sqlRole);
                oci_bind_by_name($stidRole, ":id", $id);
                oci_execute($stidRole);

                $roleData = oci_fetch_assoc($stidRole);
                $_SESSION['role'] = $roleData['ROLE'] ?? '';

                oci_free_statement($stidRole);

                $_SESSION['user_id'] = $id;

                hasher_mdp($conn);

                header("Location: dashboard.php");
                exit;
            } else {
                $erreur = "Mot de passe incorrect";
            }

        } else {
            $erreur = "Utilisateur introuvable";
        }
    }
}

oci_close($conn);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Connexion</title>
<link rel="stylesheet" href="css/index.css">
</head>

<body>

<div class="box">
    <h2>Connexion</h2>

    <p class="erreur"><?= h($erreur) ?></p>

    <form method="post">
        <input type="text" name="id_personnel" placeholder="ID personnel" required>
        <input type="password" name="mdp" placeholder="Mot de passe" required>
        <button type="submit">Se connecter</button>
    </form>
</div>

</body>
</html>
?>
