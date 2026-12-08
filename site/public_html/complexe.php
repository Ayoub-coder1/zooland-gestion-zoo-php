<?php
require_once 'commun.php';

verifierConnexion();
$conn = connecterOracle();

$role = $_SESSION['role'] ?? '';
$messageErreur = '';
$requeteChoisie = $_GET['requete'] ?? '';

$requetes = array(

    'employes_par_boutique' => array(
        'titre' => "Nombre d'employés par boutique",
        'description' => "Affiche combien d'employés travaillent dans chaque boutique.",
        'roles' => array('Directeur de zoo', 'Responsable boutique', 'Employe de boutique'),
        'sql' => "SELECT B.Nom_boutique, COUNT(E.Id_personnel) AS Nombre_Employes
                  FROM Boutique B
                  JOIN Est_employe E ON B.Id_boutique = E.Id_boutique
                  GROUP BY B.Nom_boutique
                  ORDER BY B.Nom_boutique"
    ),

    'ca_par_boutique' => array(
        'titre' => "Chiffre d'affaires par boutique",
        'description' => "Affiche le chiffre d'affaires total de chaque boutique.",
        'roles' => array('Directeur de zoo', 'Responsable boutique', 'Employe de boutique'),
        'sql' => "SELECT B.Nom_boutique, SUM(C.Montant_CA) AS Chiffre_Affaires
                  FROM Boutique B
                  JOIN Chiffre_d_affaire C ON C.Id_boutique = B.Id_boutique
                  GROUP BY B.Nom_boutique
                  ORDER BY B.Nom_boutique"
    ),

    'reparations_sans_prestataire' => array(
        'titre' => "Réparations sans prestataire",
        'description' => "Affiche les réparations qui ne sont faites par aucun prestataire.",
        'roles' => array('Directeur de zoo', 'Reparateur'),
        'sql' => "SELECT R.Id_reparation, R.NatureRep
                  FROM Reparation R
                  WHERE NOT EXISTS (
                      SELECT 1
                      FROM Fait_appel F
                      WHERE F.Id_reparation = R.Id_reparation
                  )
                  ORDER BY R.Id_reparation"
    ),

    'soigneurs_toutes_especes' => array(
        'titre' => "Soigneurs spécialisés dans toutes les espèces",
        'description' => "Affiche les soigneurs spécialisés dans toutes les espèces du zoo.",
        'roles' => array('Directeur de zoo', 'Soigneur'),
        'sql' => "SELECT S.Id_Soigneur
                  FROM Soigneur S
                  WHERE NOT EXISTS (
                      SELECT E.Nom_latin
                      FROM Espece E
                      WHERE NOT EXISTS (
                          SELECT 1
                          FROM Specialise SP
                          WHERE SP.Id_Soigneur = S.Id_Soigneur
                            AND SP.Nom_latin = E.Nom_latin
                      )
                  )
                  ORDER BY S.Id_Soigneur"
    ),

    'soigneurs_remplacant' => array(
        'titre' => "Soigneurs et leur remplaçant",
        'description' => "Affiche tous les soigneurs avec leur remplaçant lorsqu'il existe.",
        'roles' => array('Directeur de zoo', 'Soigneur'),
        'sql' => "SELECT S.Id_soigneur,
                         NVL(R.Id_soigneur, 'Pas de remplaçant') AS Remplacant
                  FROM Soigneur S
                  LEFT JOIN Soigneur R ON S.Id_soigneurRemplacant = R.Id_soigneur
                  ORDER BY S.Id_soigneur"
    ),

    'ca_mensuel' => array(
        'titre' => "Chiffre d'affaires mensuel",
        'description' => "Affiche le chiffre d'affaires total par mois.",
        'roles' => array('Directeur de zoo', 'Responsable boutique', 'Employe de boutique'),
        'sql' => "SELECT TO_CHAR(Date_CA, 'MM/YYYY') AS Mois,
                         SUM(Montant_CA) AS Chiffre_Mensuel
                  FROM Chiffre_d_affaire
                  GROUP BY TO_CHAR(Date_CA, 'MM/YYYY')
                  ORDER BY Mois"
    ),

    'ca_annuel' => array(
        'titre' => "Chiffre d'affaires annuel",
        'description' => "Affiche le chiffre d'affaires total par année.",
        'roles' => array('Directeur de zoo', 'Responsable boutique', 'Employe de boutique'),
        'sql' => "SELECT TO_CHAR(Date_CA, 'YYYY') AS Annee,
                         SUM(Montant_CA) AS Chiffre_Annuel
                  FROM Chiffre_d_affaire
                  GROUP BY TO_CHAR(Date_CA, 'YYYY')
                  ORDER BY Annee"
    ),

    'veterinaires_soins_animaux' => array(
        'titre' => "Vétérinaires ayant effectué des soins sur un animal",
        'description' => "Affiche les vétérinaires ayant réalisé des soins sur des animaux.",
        'roles' => array('Directeur de zoo', 'Soigneur'),
        'sql' => "SELECT DISTINCT V.Id_veterinaire,
                                  V.NomVet,
                                  V.PrenomVet,
                                  A.Id_animal,
                                  A.nomAnimal
                  FROM Veterinaire V
                  JOIN Realise1 R ON V.Id_veterinaire = R.Id_veterinaire
                  JOIN Animal A ON R.Id_animal = A.Id_animal
                  ORDER BY V.Id_veterinaire, A.Id_animal"
    ),

    'especes_non_cohabitables' => array(
        'titre' => "Espèces qui ne supportent aucune autre espèce",
        'description' => "Affiche les espèces qui ne cohabitent avec aucune autre espèce.",
        'roles' => array('Directeur de zoo', 'Soigneur'),
        'sql' => "SELECT E.Nom_latin
                  FROM Espece E
                  WHERE NOT EXISTS (
                      SELECT 1
                      FROM Cohabiter C
                      WHERE C.Nom_latin1 = E.Nom_latin
                  )
                  ORDER BY E.Nom_latin"
    )
);

$requetesDisponibles = array();
foreach ($requetes as $cle => $infos) {
    if (in_array($role, $infos['roles'], true)) {
        $requetesDisponibles[$cle] = $infos;
    }
}

$resultatsParRequete = array();

if ($requeteChoisie !== '') {
    if (!isset($requetesDisponibles[$requeteChoisie])) {
        $messageErreur = "Accès refusé à cette requête.";
    } else {
        $sql = $requetesDisponibles[$requeteChoisie]['sql'];
        $stid = oci_parse($conn, $sql);

        if (!$stid) {
            $e = oci_error($conn);
            $messageErreur = "Erreur préparation requête : " . ($e['message'] ?? 'Erreur inconnue');
        } else {
            $ok = oci_execute($stid);

            if (!$ok) {
                $e = oci_error($stid);
                $messageErreur = "Erreur exécution requête : " . ($e['message'] ?? 'Erreur inconnue');
            } else {
                $resultatsParRequete[$requeteChoisie] = array(
                    'colonnes' => array(),
                    'lignes' => array()
                );

                while ($row = oci_fetch_assoc($stid)) {
                    if (empty($resultatsParRequete[$requeteChoisie]['colonnes'])) {
                        $resultatsParRequete[$requeteChoisie]['colonnes'] = array_keys($row);
                    }
                    $resultatsParRequete[$requeteChoisie]['lignes'][] = $row;
                }
            }

            oci_free_statement($stid);
        }
    }
}

oci_close($conn);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Requêtes complexes</title>
<link rel="stylesheet" href="css/complexe.css">
</head>
<body>

<div class="container">
    <a href="dashboard.php" class="back-btn">← Menu</a>

    <h1>Plus d'informations</h1>

    <?php if ($messageErreur !== '') { ?>
        <div class="alert error"><?= h($messageErreur) ?></div>
    <?php } ?>

    <?php if (empty($requetesDisponibles)) { ?>
        <div class="alert error">Aucune information disponible.</div>
    <?php } else { ?>
        <div class="query-list">
            <?php foreach ($requetesDisponibles as $cle => $infos) { ?>
                <section class="query-card <?= $requeteChoisie === $cle ? 'active-card' : '' ?>">
                    <div class="query-head">
                        <div class="query-title-block">
                          
                            <h2><?= h($infos['titre']) ?></h2>
                            <p><?= h($infos['description']) ?></p>
                        </div>
                    </div>

                    <div class="query-actions">
                        <form method="get" class="inline-form">
                            <input type="hidden" name="requete" value="<?= h($cle) ?>">
                            <button type="submit" class="query-btn">Afficher</button>
                        </form>

                        <?php if ($requeteChoisie === $cle) { ?>
                            <form method="get" class="inline-form">
                                <button type="submit" class="close-btn">Fermer</button>
                            </form>
                        <?php } ?>
                    </div>

                    <?php if ($requeteChoisie === $cle) { ?>
                        <div class="result-block">
                            <div class="result-header">
                                <div>
                                    <h3>Résultat</h3>
                                    <span class="result-meta">
                                        <?= isset($resultatsParRequete[$cle]['lignes']) ? count($resultatsParRequete[$cle]['lignes']) : 0 ?> ligne(s)
                                    </span>
                                </div>
                            </div>

                            <?php if (!empty($resultatsParRequete[$cle]['lignes']) && !empty($resultatsParRequete[$cle]['colonnes'])) { ?>
                                <div class="table-shell">
                                    <div class="table-container">
                                        <table>
                                            <tr>
                                                <?php foreach ($resultatsParRequete[$cle]['colonnes'] as $colonne) { ?>
                                                    <th><?= h($colonne) ?></th>
                                                <?php } ?>
                                            </tr>

                                            <?php foreach ($resultatsParRequete[$cle]['lignes'] as $ligne) { ?>
                                                <tr>
                                                    <?php foreach ($resultatsParRequete[$cle]['colonnes'] as $colonne) { ?>
                                                        <td><?= h($ligne[$colonne] ?? '') ?></td>
                                                    <?php } ?>
                                                </tr>
                                            <?php } ?>
                                        </table>
                                    </div>
                                </div>
                            <?php } elseif ($messageErreur === '') { ?>
                                <div class="empty-card">Aucun résultat pour cette recherche.</div>
                            <?php } ?>
                        </div>
                    <?php } ?>
                </section>
            <?php } ?>
        </div>
    <?php } ?>
</div>

</body>
</html>
