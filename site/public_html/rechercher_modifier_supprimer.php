<?php
require_once 'commun.php';

verifierConnexion();

/* connexion Oracle */
$conn = connecterOracle();

$role = $_SESSION['role'] ?? '';
$tables = table_autoriser($role);

/* table choisie */
$table = strtoupper(trim($_POST['table'] ?? $_GET['table'] ?? ''));

/* sécurité */
if ($table !== '' && !in_array($table, $tables, true)) {
    die("Accès refusé");
}

$colonnes = array();
$types = array();
$lignes = array();
$primaryKeys = array();
$messageErreur = "";

/* récupérer colonnes */
if ($table !== '') {
    $sql = "SELECT COLUMN_NAME, DATA_TYPE
            FROM USER_TAB_COLUMNS
            WHERE TABLE_NAME = :t
            ORDER BY COLUMN_ID";

    $stid = oci_parse($conn, $sql);
    oci_bind_by_name($stid, ":t", $table);
    oci_execute($stid);

    while ($r = oci_fetch_assoc($stid)) {
        $colonnes[] = $r['COLUMN_NAME'];
        $types[$r['COLUMN_NAME']] = $r['DATA_TYPE'];
    }

    oci_free_statement($stid);
}

/* récupérer clés primaires */
if ($table !== '') {
    $sql = "SELECT cols.COLUMN_NAME
            FROM USER_CONSTRAINTS cons
            JOIN USER_CONS_COLUMNS cols
              ON cons.CONSTRAINT_NAME = cols.CONSTRAINT_NAME
            WHERE cons.CONSTRAINT_TYPE = 'P'
              AND cons.TABLE_NAME = :t";

    $stid = oci_parse($conn, $sql);
    oci_bind_by_name($stid, ":t", $table);
    oci_execute($stid);

    while ($r = oci_fetch_assoc($stid)) {
        $primaryKeys[] = $r['COLUMN_NAME'];
    }

    oci_free_statement($stid);
}

/* supprimer */
if (isset($_POST['delete']) && $table !== '') {

    if (empty($primaryKeys)) {
        $messageErreur = "Aucune clé primaire trouvée.";
    } else {
        $where = array();

        foreach ($primaryKeys as $pk) {
            $where[] = "$pk = :$pk";
        }

        $sql = "DELETE FROM $table WHERE " . implode(" AND ", $where);
        $stid = oci_parse($conn, $sql);

        foreach ($primaryKeys as $pk) {
            $val = $_POST[$pk] ?? '';
            oci_bind_by_name($stid, ":$pk", $val);
        }

        $r = oci_execute($stid, OCI_COMMIT_ON_SUCCESS);

        if ($r) {
            header("Location: rechercher_modifier_supprimer.php?table=" . urlencode($table));
            exit;
        } else {
            $e = oci_error($stid);
            $messageErreur = $e['message'] ?? 'Erreur inconnue';
        }

        oci_free_statement($stid);
    }
}

/* modifier */
if (isset($_POST['update']) && $table !== '') {

    if (empty($primaryKeys)) {
        $messageErreur = "Aucune clé primaire trouvée.";
    } else {
        $set = array();
        $where = array();
        $bindValues = array();

        foreach ($colonnes as $col) {
            if (in_array($col, $primaryKeys, true)) {
                $where[] = "$col = :w_$col";
            } else {
                if ($types[$col] === "DATE") {
                    $set[] = "$col = TO_DATE(:u_$col, 'YYYY-MM-DD')";
                } else {
                    $set[] = "$col = :u_$col";
                }
            }
        }

        $sql = "UPDATE $table SET " . implode(",", $set) . " WHERE " . implode(" AND ", $where);
        $stid = oci_parse($conn, $sql);

        foreach ($colonnes as $col) {
            if (in_array($col, $primaryKeys, true)) {
                $bindValues["w_$col"] = $_POST[$col] ?? '';
                oci_bind_by_name($stid, ":w_$col", $bindValues["w_$col"]);
            } else {
                $bindValues["u_$col"] = $_POST[$col] ?? '';

                if ($bindValues["u_$col"] === '') {
                    $bindValues["u_$col"] = null;
                }

                oci_bind_by_name($stid, ":u_$col", $bindValues["u_$col"]);
            }
        }

        $r = oci_execute($stid, OCI_COMMIT_ON_SUCCESS);

        if ($r) {
            header("Location: rechercher_modifier_supprimer.php?table=" . urlencode($table));
            exit;
        } else {
            $e = oci_error($stid);
            $messageErreur = $e['message'] ?? 'Erreur inconnue';
        }

        oci_free_statement($stid);
    }
}

/* recherche */
if (isset($_POST['search_btn']) && $table !== '') {
    $conditions = array();
    $params = array();

    foreach ($colonnes as $col) {
        if (!empty($_POST[$col])) {
            if ($types[$col] === "DATE") {
                $conditions[] = "TO_CHAR($col, 'YYYY-MM-DD') = :$col";
                $params[$col] = $_POST[$col];
            } else {
                $conditions[] = "$col LIKE :$col";
                $params[$col] = "%" . $_POST[$col] . "%";
            }
        }
    }

    if (empty($conditions)) {
        $messageErreur = "Entrée incorrecte : remplissez au moins un champ.";
    } else {
        $sql = "SELECT * FROM $table WHERE " . implode(" AND ", $conditions);

        $stid = oci_parse($conn, $sql);

        foreach ($params as $col => $val) {
            oci_bind_by_name($stid, ":$col", $params[$col]);
        }

        $r = oci_execute($stid);

        if ($r) {
            while ($row = oci_fetch_assoc($stid)) {
                $lignes[] = $row;
            }
        } else {
            $e = oci_error($stid);
            $messageErreur = $e['message'] ?? 'Erreur inconnue';
        }

        oci_free_statement($stid);
    }
}

oci_close($conn);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Recherche</title>
<link rel="stylesheet" href="css/rechercher_modifier_supprimer.css">
</head>

<body>
    <div class="container">
        <a href="dashboard.php" class="back-btn">← Menu</a>
        <h2 style="text-align:center;">Recherche dans une table</h2>

        <form method="post">
            <select name="table" onchange="this.form.submit()">
            <option value="">Choisir une table</option>

                <?php foreach($tables as $t){ ?>
                    <option value="<?= h($t) ?>" <?= ($t === $table ? "selected" : "") ?>>
                        <?= h($t) ?>
                    </option>
                <?php } ?>

            </select>

        <?php if ($table !== '') { ?>
            <h3>Valeurs des attributs</h3>
            <?php foreach($colonnes as $col){ ?>
                <?php if($types[$col] === "DATE"){ ?>
                    <input type="date" name="<?= h($col) ?>">
                <?php } elseif($types[$col] === "FLOAT" || $types[$col] === "NUMBER"){ ?>
                    <input type="number" step="any" name="<?= h($col) ?>" placeholder="<?= h($col) ?>">
                <?php } else { ?>
                    <input type="text" name="<?= h($col) ?>" placeholder="<?= h($col) ?>">
                <?php } ?>
            <?php } ?>
                <button type="submit" name="search_btn">Rechercher</button>
        <?php } ?>
        </form>

        <?php if($messageErreur){ ?>
            <p class="error"><?= h($messageErreur) ?></p>
        <?php } ?>

        <?php if($lignes){ ?>
        <div class="table-container">
            <table>
                <tr>
                    <?php foreach($colonnes as $c){ ?>
                        <th><?= h($c) ?></th>
                    <?php } ?>
                    <th>Actions</th>
                </tr>

            <?php foreach($lignes as $row){ ?>
                <tr>
                <form method="post">
                <input type="hidden" name="table" value="<?= h($table) ?>">
                <?php foreach($colonnes as $c){ ?>
                    <td>
                        <?php if($types[$c] === "DATE"){ ?>
                            <input type="date" name="<?= h($c) ?>" value="<?= h(formatDateHtml($row[$c] ?? '')) ?>">
                        <?php } elseif($types[$c] === "FLOAT" || $types[$c] === "NUMBER"){ ?>
                            <input type="number" step="any" name="<?= h($c) ?>" value="<?= h($row[$c] ?? '') ?>">
                        <?php } else { ?>
                            <input type="text" name="<?= h($c) ?>" value="<?= h($row[$c] ?? '') ?>">
                        <?php } ?>
                    </td>
                <?php } ?>
                <td>
                    <button type="submit" name="update" class="update-btn">Modifier</button>
                    <button type="submit" name="delete" class="delete-btn" onclick="return confirm('Supprimer cette ligne ?')">Supprimer</button>
                </td>
                </form>
                </tr>
            <?php } ?>
            </table>
            </div>
        <?php } ?>
    </div>
</body>
</html>
?>
