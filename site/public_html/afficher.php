<?php
require_once 'commun.php';

verifierConnexion();

/* connexion Oracle */
$conn = connecterOracle();

/* rôle et tables autorisées */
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
$primaryKeys = array();
$lignes = array();
$detailLigne = null;
$detailSections = array();
$messageErreur = "";

/* ---------- fonctions utilitaires ---------- */
function fetchAllRows($conn, $sql, $params = array()) {
    $stid = oci_parse($conn, $sql);

    if (!$stid) {
        $e = oci_error($conn);
        return array('ok' => false, 'error' => $e['message'] ?? 'Erreur inconnue', 'rows' => array());
    }

    foreach ($params as $name => $value) {
        oci_bind_by_name($stid, ':' . $name, $params[$name]);
    }

    $ok = oci_execute($stid);

    if (!$ok) {
        $e = oci_error($stid);
        oci_free_statement($stid);
        return array('ok' => false, 'error' => $e['message'] ?? 'Erreur inconnue', 'rows' => array());
    }

    $rows = array();
    while ($row = oci_fetch_assoc($stid)) {
        $rows[] = $row;
    }

    oci_free_statement($stid);

    return array('ok' => true, 'rows' => $rows, 'error' => '');
}

function fetchOneRow($conn, $sql, $params = array()) {
    $result = fetchAllRows($conn, $sql, $params);
    if (!$result['ok']) {
        return $result;
    }

    return array(
        'ok' => true,
        'row' => $result['rows'][0] ?? null,
        'error' => ''
    );
}

function buildSamePageDetailUrl($table, $row, $primaryKeys, $types) {
    $params = array(
        'table' => $table,
        'detail' => '1'
    );

    foreach ($primaryKeys as $pk) {
        $value = $row[$pk] ?? '';

        if (($types[$pk] ?? '') === 'DATE') {
            $timestamp = strtotime((string)$value);
            $value = $timestamp ? date('Y-m-d', $timestamp) : '';
        }

        $params[$pk] = $value;
    }

    return 'afficher.php?' . http_build_query($params);
}

function buildRelatedLink($column, $value) {
    if ($value === null || $value === '') {
        return '';
    }

    $column = strtoupper($column);

    $map = array(
        'ID_ANIMAL' => array('table' => 'ANIMAL', 'pk' => 'ID_ANIMAL'),
        'ID_ENCLOS' => array('table' => 'ENCLOS', 'pk' => 'ID_ENCLOS'),
        'ID_ZONE' => array('table' => 'ZONE', 'pk' => 'ID_ZONE'),
        'ID_SOIGNEUR' => array('table' => 'SOIGNEUR', 'pk' => 'ID_SOIGNEUR'),
        'ID_PERSONNEL' => array('table' => 'PERSONNEL', 'pk' => 'ID_PERSONNEL'),
        'ID_REPARATION' => array('table' => 'REPARATION', 'pk' => 'ID_REPARATION'),
        'ID_PRESTATAIRE' => array('table' => 'PRESTATAIRE', 'pk' => 'ID_PRESTATAIRE'),
        'ID_VETERINAIRE' => array('table' => 'VETERINAIRE', 'pk' => 'ID_VETERINAIRE'),
        'ID_VISITEUR' => array('table' => 'VISITEUR', 'pk' => 'ID_VISITEUR'),
        'ID_BOUTIQUE' => array('table' => 'BOUTIQUE', 'pk' => 'ID_BOUTIQUE'),
        'ID_NOURRITURE' => array('table' => 'NOURRITURE', 'pk' => 'ID_NOURRITURE'),
        'ID_SOIN' => array('table' => 'SOIN', 'pk' => 'ID_SOIN'),
        'NOM_LATIN' => array('table' => 'ESPECE', 'pk' => 'NOM_LATIN'),
        'ID_ANIMALPERE' => array('table' => 'ANIMAL', 'pk' => 'ID_ANIMAL'),
        'ID_ANIMALMERE' => array('table' => 'ANIMAL', 'pk' => 'ID_ANIMAL'),
        'ID_SOIGNEURREMPLACANT' => array('table' => 'SOIGNEUR', 'pk' => 'ID_SOIGNEUR')
    );

    if (!isset($map[$column])) {
        return '';
    }

    return 'afficher.php?' . http_build_query(array(
        'table' => $map[$column]['table'],
        'detail' => '1',
        $map[$column]['pk'] => $value
    ));
}

function valeurAffichable($colonne, $valeur) {
    if (strtoupper($colonne) === 'MOT_DE_PASSE') {
        return '********';
    }

    return $valeur;
}

function colonneMasqueeLien($colonne) {
    return strtoupper($colonne) === 'MOT_DE_PASSE';
}

function getDetailSections($conn, $table, $detailLigne) {
    $sections = array();

    switch ($table) {
        case 'ANIMAL':
            $result = fetchAllRows(
                $conn,
                "SELECT E.NOM_USUEL,
                        Z.NOMZONE,
                        EN.ID_ENCLOS
                 FROM ANIMAL A
                 LEFT JOIN ESPECE E ON A.NOM_LATIN = E.NOM_LATIN
                 LEFT JOIN ENCLOS EN ON A.ID_ENCLOS = EN.ID_ENCLOS
                 LEFT JOIN ZONE Z ON EN.ID_ZONE = Z.ID_ZONE
                 WHERE A.ID_ANIMAL = :id",
                array('id' => $detailLigne['ID_ANIMAL'])
            );
            if ($result['ok']) {
                $sections[] = array(
                    'title' => 'Informations en plus',
                    'rows' => $result['rows']
                );
            }
            break;

        case 'ESPECE':
            $result = fetchAllRows(
                $conn,
                "SELECT A.ID_ANIMAL, A.NOMANIMAL
                 FROM ANIMAL A
                 WHERE A.NOM_LATIN = :nom
                 ORDER BY A.NOMANIMAL",
                array('nom' => $detailLigne['NOM_LATIN'])
            );
            if ($result['ok']) {
                $sections[] = array(
                    'title' => 'Quelques animaux de cette espèce',
                    'rows' => $result['rows']
                );
            }
            break;

        case 'ENCLOS':
            $result = fetchAllRows(
                $conn,
                "SELECT Z.NOMZONE
                 FROM ENCLOS E
                 LEFT JOIN ZONE Z ON E.ID_ZONE = Z.ID_ZONE
                 WHERE E.ID_ENCLOS = :id",
                array('id' => $detailLigne['ID_ENCLOS'])
            );
            if ($result['ok']) {
                $sections[] = array(
                    'title' => 'Zone',
                    'rows' => $result['rows']
                );
            }

            $result2 = fetchAllRows(
                $conn,
                "SELECT A.ID_ANIMAL, A.NOMANIMAL
                 FROM ANIMAL A
                 WHERE A.ID_ENCLOS = :id
                 ORDER BY A.NOMANIMAL",
                array('id' => $detailLigne['ID_ENCLOS'])
            );
            if ($result2['ok']) {
                $sections[] = array(
                    'title' => 'Animaux présents',
                    'rows' => $result2['rows']
                );
            }
            break;

        case 'ZONE':
            $result = fetchAllRows(
                $conn,
                "SELECT ID_ENCLOS
                 FROM ENCLOS
                 WHERE ID_ZONE = :id
                 ORDER BY ID_ENCLOS",
                array('id' => $detailLigne['ID_ZONE'])
            );
            if ($result['ok']) {
                $sections[] = array(
                    'title' => 'Enclos de la zone',
                    'rows' => $result['rows']
                );
            }
            break;

        case 'SOIN':
            $result = fetchAllRows(
                $conn,
                "SELECT A.ID_ANIMAL, A.NOMANIMAL
                 FROM SOIN S
                 JOIN ANIMAL A ON S.ID_ANIMAL = A.ID_ANIMAL
                 WHERE S.ID_SOIN = :id",
                array('id' => $detailLigne['ID_SOIN'])
            );
            if ($result['ok']) {
                $sections[] = array(
                    'title' => 'Animal concerné',
                    'rows' => $result['rows']
                );
            }
            break;

        case 'VETERINAIRE':
            $result = fetchAllRows(
                $conn,
                "SELECT R.ID_SOIN, A.NOMANIMAL
                 FROM REALISE1 R
                 JOIN ANIMAL A ON R.ID_ANIMAL = A.ID_ANIMAL
                 WHERE R.ID_VETERINAIRE = :id",
                array('id' => $detailLigne['ID_VETERINAIRE'])
            );
            if ($result['ok']) {
                $sections[] = array(
                    'title' => 'Soins réalisés',
                    'rows' => $result['rows']
                );
            }
            break;

        case 'PERSONNEL':
            $result = fetchAllRows(
                $conn,
                "SELECT Z.NOMZONE
                 FROM AFFECTE A
                 JOIN ZONE Z ON A.ID_ZONE = Z.ID_ZONE
                 WHERE A.ID_PERSONNEL = :id",
                array('id' => $detailLigne['ID_PERSONNEL'])
            );
            if ($result['ok']) {
                $sections[] = array(
                    'title' => 'Zone affectée',
                    'rows' => $result['rows']
                );
            }
            break;

        case 'SOIGNEUR':
            $result = fetchAllRows(
                $conn,
                "SELECT E.NOM_USUEL
                 FROM SPECIALISE S
                 JOIN ESPECE E ON S.NOM_LATIN = E.NOM_LATIN
                 WHERE S.ID_SOIGNEUR = :id",
                array('id' => $detailLigne['ID_SOIGNEUR'])
            );
            if ($result['ok']) {
                $sections[] = array(
                    'title' => 'Espèces gérées',
                    'rows' => $result['rows']
                );
            }
            break;

        case 'NOURRITURE':
            $result = fetchAllRows(
                $conn,
                "SELECT A.ID_ANIMAL, A.NOMANIMAL
                 FROM NOURRITURE N
                 JOIN ANIMAL A ON N.ID_ANIMAL = A.ID_ANIMAL
                 WHERE N.ID_NOURRITURE = :id",
                array('id' => $detailLigne['ID_NOURRITURE'])
            );
            if ($result['ok']) {
                $sections[] = array(
                    'title' => 'Animal concerné',
                    'rows' => $result['rows']
                );
            }
            break;

        case 'REPARATION':
            $result = fetchAllRows(
                $conn,
                "SELECT EN.ID_ENCLOS
                 FROM EST_FAITE EF
                 JOIN ENCLOS EN ON EF.ID_ENCLOS = EN.ID_ENCLOS
                 WHERE EF.ID_REPARATION = :id",
                array('id' => $detailLigne['ID_REPARATION'])
            );
            if ($result['ok']) {
                $sections[] = array(
                    'title' => 'Enclos concerné',
                    'rows' => $result['rows']
                );
            }
            break;

        case 'PRESTATAIRE':
            $result = fetchAllRows(
                $conn,
                "SELECT R.ID_REPARATION, R.NATUREREP
                 FROM FAIT_APPEL F
                 JOIN REPARATION R ON F.ID_REPARATION = R.ID_REPARATION
                 WHERE F.ID_PRESTATAIRE = :id",
                array('id' => $detailLigne['ID_PRESTATAIRE'])
            );
            if ($result['ok']) {
                $sections[] = array(
                    'title' => 'Réparations liées',
                    'rows' => $result['rows']
                );
            }
            break;

        case 'BOUTIQUE':
            $result = fetchAllRows(
                $conn,
                "SELECT Z.NOMZONE
                 FROM BOUTIQUE B
                 LEFT JOIN ZONE Z ON B.ID_ZONE = Z.ID_ZONE
                 WHERE B.ID_BOUTIQUE = :id",
                array('id' => $detailLigne['ID_BOUTIQUE'])
            );
            if ($result['ok']) {
                $sections[] = array(
                    'title' => 'Zone de la boutique',
                    'rows' => $result['rows']
                );
            }
            break;

        case 'VISITEUR':
            $result = fetchAllRows(
                $conn,
                "SELECT A.ID_ANIMAL, A.NOMANIMAL
                 FROM PARRAINE P
                 JOIN ANIMAL A ON P.ID_ANIMAL = A.ID_ANIMAL
                 WHERE P.ID_VISITEUR = :id",
                array('id' => $detailLigne['ID_VISITEUR'])
            );
            if ($result['ok']) {
                $sections[] = array(
                    'title' => 'Animaux parrainés',
                    'rows' => $result['rows']
                );
            }
            break;
    }

    return $sections;
}

/* ---------- récupérer colonnes ---------- */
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

/* ---------- récupérer clés primaires ---------- */
if ($table !== '') {
    $sql = "SELECT cols.COLUMN_NAME
            FROM USER_CONSTRAINTS cons
            JOIN USER_CONS_COLUMNS cols
              ON cons.CONSTRAINT_NAME = cols.CONSTRAINT_NAME
            WHERE cons.CONSTRAINT_TYPE = 'P'
              AND cons.TABLE_NAME = :t
            ORDER BY cols.POSITION";

    $stid = oci_parse($conn, $sql);
    oci_bind_by_name($stid, ":t", $table);
    oci_execute($stid);

    while ($r = oci_fetch_assoc($stid)) {
        $primaryKeys[] = $r['COLUMN_NAME'];
    }

    oci_free_statement($stid);
}

/* ---------- détail simple ---------- */
if ($table !== '' && isset($_GET['detail']) && $_GET['detail'] === '1' && !empty($primaryKeys)) {
    $where = array();
    $binds = array();
    $detailPossible = true;

    foreach ($primaryKeys as $pk) {
        if (!isset($_GET[$pk]) || $_GET[$pk] === '') {
            $detailPossible = false;
            break;
        }

        if (($types[$pk] ?? '') === 'DATE') {
            $where[] = "TO_CHAR($pk, 'YYYY-MM-DD') = :$pk";
        } else {
            $where[] = "$pk = :$pk";
        }

        $binds[$pk] = $_GET[$pk];
    }

    if ($detailPossible) {
        $sql = "SELECT * FROM $table WHERE " . implode(" AND ", $where);
        $result = fetchOneRow($conn, $sql, $binds);

        if ($result['ok']) {
            $detailLigne = $result['row'];

            if ($detailLigne) {
                $detailSections = getDetailSections($conn, $table, $detailLigne);
            } else {
                $messageErreur = "Aucune ligne trouvée pour ce détail.";
            }
        } else {
            $messageErreur = $result['error'];
        }
    }
}

/* ---------- recherche ---------- */
if ($table !== '' && !$detailLigne) {
    $conditions = array();
    $params = array();

    if (isset($_POST['search_btn'])) {
        foreach ($colonnes as $col) {
            if (!isset($_POST[$col]) || $_POST[$col] === '') {
                continue;
            }

            $valeur = trim($_POST[$col]);

            if ($valeur === '') {
                continue;
            }

            if (($types[$col] ?? '') === "DATE") {
                $conditions[] = "TO_CHAR($col, 'YYYY-MM-DD') = :$col";
                $params[$col] = $valeur;
            } elseif (($types[$col] ?? '') === "FLOAT" || ($types[$col] ?? '') === "NUMBER") {
                $conditions[] = "$col = :$col";
                $params[$col] = str_replace(',', '.', $valeur);
            } else {
                $conditions[] = "LOWER($col) LIKE LOWER(:$col)";
                $params[$col] = "%" . $valeur . "%";
            }
        }

        if (empty($conditions)) {
            $messageErreur = "Entrée incorrecte : remplissez au moins un champ pour rechercher.";
        } else {
            $sql = "SELECT * FROM $table WHERE " . implode(" AND ", $conditions);
            $result = fetchAllRows($conn, $sql, $params);

            if ($result['ok']) {
                $lignes = $result['rows'];
            } else {
                $messageErreur = $result['error'];
            }
        }
    } else {
        $sql = "SELECT * FROM $table";
        $result = fetchAllRows($conn, $sql);

        if ($result['ok']) {
            $lignes = $result['rows'];
        } else {
            $messageErreur = $result['error'];
        }
    }
}

oci_close($conn);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Afficher / Rechercher</title>
<link rel="stylesheet" href="css/afficher.css">
<style>
.search-form {
    display: block;
    margin-bottom: 24px;
}

.search-top {
    display: flex;
    justify-content: center;
    margin-bottom: 18px;
}

.search-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 14px;
    margin-bottom: 18px;
}

.search-grid input,
.search-grid select {
    width: 100%;
    padding: 13px 14px;
    border-radius: 14px;
    border: 1px solid rgba(15,118,110,0.18);
    background: rgba(255,255,255,0.96);
    font-size: 15px;
    outline: none;
    box-shadow: 0 8px 20px rgba(15,118,110,0.06);
    transition: 0.2s ease;
}

.search-grid input:focus,
.search-grid select:focus {
    border-color: #14b8a6;
    box-shadow: 0 0 0 4px rgba(20,184,166,0.12);
}

.form-actions {
    display: flex;
    justify-content: center;
    gap: 12px;
    flex-wrap: wrap;
}

.form-actions button,
.form-actions a {
    padding: 12px 18px;
    border-radius: 14px;
    border: none;
    text-decoration: none;
    font-weight: 700;
    cursor: pointer;
    transition: 0.2s ease;
}

.form-actions button {
    background: linear-gradient(135deg, #0f766e, #14b8a6);
    color: white;
}

.form-actions button:hover,
.form-actions a:hover {
    transform: translateY(-1px);
}

.reset-btn {
    background: rgba(255,255,255,0.95);
    color: #0f172a;
    border: 1px solid rgba(15,118,110,0.18) !important;
}

.detail-card {
    margin: 0 0 24px;
    padding: 20px;
    border-radius: 20px;
    background: rgba(255,255,255,0.97);
    border: 1px solid rgba(15,118,110,0.12);
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.06);
}

.detail-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.detail-back {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 10px 14px;
    border-radius: 12px;
    text-decoration: none;
    font-size: 14px;
    font-weight: 700;
    color: white;
    background: linear-gradient(135deg, #0f766e, #14b8a6);
}

.detail-main-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
    gap: 14px;
    margin-top: 18px;
}

.detail-item {
    padding: 14px;
    border-radius: 16px;
    background: #f8fafc;
    border: 1px solid #e5e7eb;
    min-width: 0;
    word-break: break-word;
    overflow-wrap: anywhere;
}

.detail-item strong {
    display: block;
    margin-bottom: 6px;
    color: #0f766e;
}

.section-card {
    margin-top: 22px;
    padding: 18px;
    border-radius: 18px;
    background: rgba(255,255,255,0.98);
    border: 1px solid rgba(15,118,110,0.12);
    box-shadow: inset 0 1px 0 rgba(255,255,255,0.8), 0 10px 24px rgba(15, 23, 42, 0.05);
}

.section-card h3 {
    margin: 0 0 14px;
    color: #0f766e;
    text-align: center;
}

.error-message {
    text-align: center;
    font-weight: 700;
    color: #dc2626;
    margin: 16px 0;
}

.result-link {
    color: #0f766e;
    font-weight: 700;
    text-decoration: none;
}

.result-link:hover {
    text-decoration: underline;
}

.action-col {
    white-space: nowrap;
}

td,
th {
    word-break: break-word;
    overflow-wrap: anywhere;
}

@media (max-width: 768px) {
    .detail-top {
        flex-direction: column;
        align-items: stretch;
    }

    .detail-back {
        width: 100%;
    }
}
</style>
</head>

<body>
<div class="container">

<a href="dashboard.php" class="back-btn">← Menu</a>

<h1>Afficher et rechercher</h1>

<form method="post" class="search-form">
    <div class="search-top">
        <select name="table" required onchange="this.form.submit()">
            <option value="">Sélectionner une table</option>
            <?php foreach ($tables as $t) { ?>
                <option value="<?= h($t) ?>" <?= ($t === $table ? 'selected' : '') ?>>
                    <?= h($t) ?>
                </option>
            <?php } ?>
        </select>
    </div>

    <?php if ($table !== '') { ?>
        <div class="search-grid">
            <?php foreach ($colonnes as $col) { ?>
                <?php if (($types[$col] ?? '') === 'DATE') { ?>
                    <input type="date" name="<?= h($col) ?>" value="<?= h($_POST[$col] ?? '') ?>">
                <?php } elseif (($types[$col] ?? '') === 'FLOAT' || ($types[$col] ?? '') === 'NUMBER') { ?>
                    <input type="number" step="any" name="<?= h($col) ?>" placeholder="<?= h($col) ?>" value="<?= h($_POST[$col] ?? '') ?>">
                <?php } else { ?>
                    <input type="text" name="<?= h($col) ?>" placeholder="<?= h($col) ?>" value="<?= h($_POST[$col] ?? '') ?>">
                <?php } ?>
            <?php } ?>
        </div>

        <div class="form-actions">
            <button type="submit" name="search_btn">Rechercher</button>
            <a class="reset-btn" href="afficher.php?table=<?= urlencode($table) ?>">Réinitialiser</a>
        </div>
    <?php } ?>
</form>

<?php if ($messageErreur !== '') { ?>
    <p class="error-message"><?= h($messageErreur) ?></p>
<?php } ?>

<?php if ($detailLigne && $table !== '') { ?>
    <div class="detail-card">
        <div class="detail-top">
            <h2>Détail : <?= h($table) ?></h2>
            <a class="detail-back" href="afficher.php?table=<?= urlencode($table) ?>">← Retour à la liste</a>
        </div>

        <div class="detail-main-grid">
            <?php foreach ($colonnes as $col) { ?>
                <div class="detail-item">
                    <strong><?= h($col) ?></strong>
                    <?php
                    $valeur = valeurAffichable($col, $detailLigne[$col] ?? '');
                    $link = buildRelatedLink($col, $detailLigne[$col] ?? '');

                    if (!colonneMasqueeLien($col) && $link !== '' && ($detailLigne[$col] ?? '') !== '') {
                        echo '<a class="result-link" href="' . h($link) . '">' . h($valeur) . '</a>';
                    } else {
                        echo h($valeur);
                    }
                    ?>
                </div>
            <?php } ?>
        </div>

        <?php foreach ($detailSections as $section) { ?>
            <div class="section-card">
                <h3><?= h($section['title']) ?></h3>

                <?php if (!empty($section['rows'])) { ?>
                    <div class="table-container">
                        <table>
                            <tr>
                                <?php foreach (array_keys($section['rows'][0]) as $col) { ?>
                                    <th><?= h($col) ?></th>
                                <?php } ?>
                            </tr>

                            <?php foreach ($section['rows'] as $row) { ?>
                                <tr>
                                    <?php foreach ($row as $colName => $value) { ?>
                                        <td>
                                            <?php
                                            $valeur = valeurAffichable($colName, $value);
                                            $relatedLink = buildRelatedLink($colName, $value);

                                            if (!colonneMasqueeLien($colName) && $relatedLink !== '' && $value !== null && $value !== '') {
                                                echo '<a class="result-link" href="' . h($relatedLink) . '">' . h($valeur) . '</a>';
                                            } else {
                                                echo h($valeur);
                                            }
                                            ?>
                                        </td>
                                    <?php } ?>
                                </tr>
                            <?php } ?>
                        </table>
                    </div>
                <?php } else { ?>
                    <p>Aucune information supplémentaire.</p>
                <?php } ?>
            </div>
        <?php } ?>
    </div>
<?php } ?>

<?php if ($table !== '' && $colonnes && !$detailLigne) { ?>
    <h2>Table : <?= h($table) ?></h2>

    <?php if ($lignes) { ?>
        <div class="table-container">
            <table>
                <tr>
                    <?php foreach ($colonnes as $col) { ?>
                        <th><?= h($col) ?></th>
                    <?php } ?>
                    <?php if (!empty($primaryKeys)) { ?>
                        <th class="action-col">Détail</th>
                    <?php } ?>
                </tr>

                <?php foreach ($lignes as $row) { ?>
                    <tr>
                        <?php foreach ($colonnes as $col) { ?>
                            <td>
                                <?php
                                $cellLink = '';
                                $valeur = valeurAffichable($col, $row[$col] ?? '');

                                if (!empty($primaryKeys) && in_array($col, $primaryKeys, true)) {
                                    $cellLink = buildSamePageDetailUrl($table, $row, $primaryKeys, $types);
                                } else {
                                    $cellLink = buildRelatedLink($col, $row[$col] ?? '');
                                }

                                if (!colonneMasqueeLien($col) && $cellLink !== '' && ($row[$col] ?? '') !== '') {
                                    echo '<a class="result-link" href="' . h($cellLink) . '">' . h($valeur) . '</a>';
                                } else {
                                    echo h($valeur);
                                }
                                ?>
                            </td>
                        <?php } ?>

                        <?php if (!empty($primaryKeys)) { ?>
                            <td class="action-col">
                                <a class="result-link" href="<?= h(buildSamePageDetailUrl($table, $row, $primaryKeys, $types)) ?>">
                                    Voir détail
                                </a>
                            </td>
                        <?php } ?>
                    </tr>
                <?php } ?>
            </table>
        </div>
    <?php } elseif ($messageErreur === "") { ?>
        <p>Aucun résultat trouvé.</p>
    <?php } ?>
<?php } ?>

</div>
</body>
</html>
