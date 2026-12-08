<?php
require_once 'commun.php';

verifierConnexion();

/* récupérer rôle */
$role = $_SESSION['role'] ?? '';
$listeTables = table_autoriser($role);

/* connexion Oracle */
$connexion = connecterOracle();

$tableChoisie = strtoupper(trim($_POST['table'] ?? ''));

/* sécurité accès */
if ($tableChoisie !== '' && !in_array($tableChoisie, $listeTables, true)) {
    die("Accès refusé");
}

/* récupération colonnes */
$listeColonnes = array();
$typeColonnes = array();
$message = "";
$donneesFormulaire = $_POST;

if ($tableChoisie !== '') {

    $requete = "SELECT COLUMN_NAME, DATA_TYPE, NULLABLE
                FROM USER_TAB_COLUMNS
                WHERE TABLE_NAME = :t
                ORDER BY COLUMN_ID";

    $statement = oci_parse($connexion, $requete);
    oci_bind_by_name($statement, ":t", $tableChoisie);
    oci_execute($statement);

    while ($ligne = oci_fetch_assoc($statement)) {
        $colonne = $ligne['COLUMN_NAME'];
        $listeColonnes[] = $colonne;
        $typeColonnes[$colonne] = array(
            'DATA_TYPE' => $ligne['DATA_TYPE'],
            'NULLABLE' => $ligne['NULLABLE']
        );
    }

    oci_free_statement($statement);
}

/* insertion */
if (isset($_POST['insert']) && $tableChoisie !== '' && !empty($listeColonnes)) {

    $colonnesSQL = array();
    $valeursSQL = array();
    $valeursBind = array();
    $erreurTrouvee = false;

    foreach ($listeColonnes as $colonne) {

        $type = $typeColonnes[$colonne]['DATA_TYPE'];
        $valeur = isset($_POST[$colonne]) ? trim($_POST[$colonne]) : null;

        if ($valeur === '') {
            $valeur = null;
        }

        $colonnesSQL[] = $colonne;

        if ($type === 'DATE') {
            $valeursSQL[] = "TO_DATE(:$colonne,'YYYY-MM-DD')";
        } else {
            $valeursSQL[] = ":$colonne";
        }

        if (($type === 'FLOAT' || $type === 'NUMBER') && $valeur !== null) {
            $valeur = str_replace(',', '.', $valeur);

            if (!is_numeric($valeur)) {
                $message = "Erreur : la colonne $colonne doit contenir un nombre.";
                $erreurTrouvee = true;
                break;
            }

            $valeur = (float)$valeur;
        }

        $valeursBind[$colonne] = $valeur;
    }

    if (!$erreurTrouvee) {

        $requete = "INSERT INTO $tableChoisie (" . implode(",", $colonnesSQL) . ")
                    VALUES (" . implode(",", $valeursSQL) . ")";

        $statement = oci_parse($connexion, $requete);

        foreach ($valeursBind as $colonne => &$valeur) {
            if (is_null($valeur)) {
                oci_bind_by_name($statement, ":$colonne", $valeur, -1);
            } else {
                oci_bind_by_name($statement, ":$colonne", $valeur);
            }
        }

        unset($valeur);

        $resultat = @oci_execute($statement, OCI_COMMIT_ON_SUCCESS);

        if ($resultat) {
            $message = "Insertion réussie.";

            foreach ($listeColonnes as $colonne) {
                $donneesFormulaire[$colonne] = '';
            }

        } else {
            $erreur = oci_error($statement);

            switch ($erreur['code'] ?? 0) {
                case 1:
                    $message = "Erreur : clé déjà existante.";
                    break;
                case 1400:
                    $message = "Erreur : champ obligatoire non rempli.";
                    break;
                case 1722:
                    $message = "Erreur : nombre invalide.";
                    break;
                case 2291:
                    $message = "Erreur : clé étrangère inexistante.";
                    break;
                case 2292:
                    $message = "Erreur : contrainte d'intégrité.";
                    break;
                case 1843:
                case 1861:
                    $message = "Erreur : format de date incorrect.";
                    break;
                default:
                    $message = "Erreur Oracle : " . ($erreur['message'] ?? '');
                    break;
            }
        }

        oci_free_statement($statement);
    }
}

oci_close($connexion);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Ajouter une ligne</title>
<link rel="stylesheet" href="css/ajouter.css">
</head>

<body>
<div class="container">

<a href="dashboard.php" class="back-btn">← Menu</a>

<h1>Ajouter une ligne</h1>

<form method="post">

<select name="table" onchange="this.form.submit()" required>
<option value="">Choisir une table</option>

<?php foreach ($listeTables as $t) { ?>
<option value="<?= h($t) ?>" <?= ($t === $tableChoisie ? "selected" : "") ?>>
<?= h($t) ?>
</option>
<?php } ?>

</select>

<?php if ($tableChoisie !== '') { ?>

<?php foreach ($listeColonnes as $colonne) { ?>

<label><?= h($colonne) ?> (<?= h($typeColonnes[$colonne]['DATA_TYPE']) ?>)</label>

<?php if ($typeColonnes[$colonne]['DATA_TYPE'] === 'DATE') { ?>
<input type="date" name="<?= h($colonne) ?>" value="<?= h($donneesFormulaire[$colonne] ?? '') ?>">

<?php } elseif ($typeColonnes[$colonne]['DATA_TYPE'] === 'FLOAT' || $typeColonnes[$colonne]['DATA_TYPE'] === 'NUMBER') { ?>
<input type="number" step="any" name="<?= h($colonne) ?>" value="<?= h($donneesFormulaire[$colonne] ?? '') ?>">

<?php } else { ?>
<input type="text" name="<?= h($colonne) ?>" value="<?= h($donneesFormulaire[$colonne] ?? '') ?>">
<?php } ?>

<?php } ?>

<button type="submit" name="insert">Ajouter</button>

<?php } ?>

</form>

<?php if ($message) { ?>
<div class="message"><?= h($message) ?></div>
<?php } ?>

</div>
</body>
</html>
?>
