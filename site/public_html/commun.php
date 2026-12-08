<?php
require_once 'myparam.inc.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('h')) {
    function h($valeur): string {
        return htmlspecialchars((string)($valeur ?? ''), ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('tablesAutorisees')) {
    function tablesAutorisees($role): ?array {
        switch ($role) {
            case 'Directeur de zoo':
                return array_values(listeTablesZoo()); // accès total

            case 'Soigneur':
                return array('ANIMAL', 'NOURRITURE', 'PREPARE', 'SOIGNEUR', 'SPECIALISE');

            case 'Responsable boutique':
            case 'Employe de boutique':
                return array('BOUTIQUE', 'CHIFFRE_D_AFFAIRE', 'EST_EMPLOYE');

            case 'Reparateur':
                return array('REPARATION', 'EFFECTUE', 'FAIT_APPEL', 'EST_FAITE');

            default:
                return array(); // aucun accès
        }
    }
}

if (!function_exists('listeTablesZoo')) {
    function listeTablesZoo(): array {
        return array(
            'EST_EMPLOYE', 'CHIFFRE_D_AFFAIRE', 'BOUTIQUE', 'AFFECTE', 'ENTRETIENT', 'POSSEDE',
            'PARTICULARITE', 'EST_FAITE', 'EFFECTUE', 'FAIT_APPEL', 'PREPARE', 'NOURRITURE',
            'SPECIALISE', 'MANAGE', 'PARRAINE', 'SOIGNEUR', 'PERSONNEL', 'PRESTATAIRE',
            'REPARATION', 'DONNE', 'PRESTATION', 'VISITEUR', 'CONTRIBUTION', 'REALISE1',
            'VETERINAIRE', 'SOIN', 'ANIMAL', 'ENCLOS', 'ZONE', 'COHABITER', 'ESPECE'
        );
    }
}

if (!function_exists('table_autoriser')) {
    function table_autoriser($role): array {
        $autorisees = tablesAutorisees($role);

        if ($autorisees === null) {
            return listeTablesZoo();
        }

        return array_values(array_intersect(listeTablesZoo(), $autorisees));
    }
}

if (!function_exists('verifierConnexion')) {
    function verifierConnexion(string $redirect = 'index.php'): void {
        if (!isset($_SESSION['user_id'])) {
            header("Location: $redirect");
            exit;
        }
    }
}

if (!function_exists('connecterOracle')) {
    function connecterOracle(string $charset = 'AL32UTF8') {
        $connexion = oci_connect(MYUSER, MYPASS, MYHOST, $charset);

        if (!$connexion) {
            $erreur = oci_error();
            die('Erreur connexion Oracle : ' . h($erreur['message'] ?? 'Erreur inconnue'));
        }

        return $connexion;
    }
}

if (!function_exists('formatDateHtml')) {
    function formatDateHtml($date): string {
        if (empty($date)) {
            return '';
        }

        $timestamp = strtotime($date);

        if ($timestamp === false) {
            return '';
        }

        return date('Y-m-d', $timestamp);
    }
}

if (!function_exists('est_hasher')) {
    function est_hasher($motDePasse): bool {
        if (!is_string($motDePasse) || $motDePasse === '') {
            return false;
        }

        $info = password_get_info($motDePasse);
        return isset($info['algo']) && $info['algo'] !== 0;
    }
}

if (!function_exists('hasher_mdp')) {
    function hasher_mdp($conn): void {
        $sqlSelect = "SELECT ID_PERSONNEL, MOT_DE_PASSE FROM PERSONNEL";
        $stidSelect = oci_parse($conn, $sqlSelect);

        if (!$stidSelect) {
            $e = oci_error($conn);
            die('Erreur préparation SELECT : ' . h($e['message'] ?? 'Erreur inconnue'));
        }

        $ok = oci_execute($stidSelect, OCI_NO_AUTO_COMMIT);

        if (!$ok) {
            $e = oci_error($stidSelect);
            oci_free_statement($stidSelect);
            die('Erreur exécution SELECT : ' . h($e['message'] ?? 'Erreur inconnue'));
        }

        while ($row = oci_fetch_assoc($stidSelect)) {
            $idPersonnel = $row['ID_PERSONNEL'];
            $motDePasse = $row['MOT_DE_PASSE'];

            if (!est_hasher($motDePasse)) {
                $nouveauHash = password_hash($motDePasse, PASSWORD_DEFAULT);

                $sqlUpdate = "UPDATE PERSONNEL
                              SET MOT_DE_PASSE = :mdp
                              WHERE ID_PERSONNEL = :id";

                $stidUpdate = oci_parse($conn, $sqlUpdate);

                if (!$stidUpdate) {
                    $e = oci_error($conn);
                    oci_free_statement($stidSelect);
                    die('Erreur préparation UPDATE : ' . h($e['message'] ?? 'Erreur inconnue'));
                }

                oci_bind_by_name($stidUpdate, ':mdp', $nouveauHash);
                oci_bind_by_name($stidUpdate, ':id', $idPersonnel);

                $okUpdate = oci_execute($stidUpdate, OCI_NO_AUTO_COMMIT);

                if (!$okUpdate) {
                    $e = oci_error($stidUpdate);
                    oci_free_statement($stidUpdate);
                    oci_free_statement($stidSelect);
                    oci_rollback($conn);
                    die('Erreur exécution UPDATE : ' . h($e['message'] ?? 'Erreur inconnue'));
                }

                oci_free_statement($stidUpdate);
            }
        }

        oci_free_statement($stidSelect);

        if (!oci_commit($conn)) {
            $e = oci_error($conn);
            oci_rollback($conn);
            die('Erreur commit : ' . h($e['message'] ?? 'Erreur inconnue'));
        }
    }
}
?>
