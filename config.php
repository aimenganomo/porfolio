<?php
/**
 * config.php — Configuration centrale du site AimeNganomo Services
 * -----------------------------------------------------------------
 * ⚠️ À COMPLÉTER avant mise en ligne sur InfinityFree :
 *   1. Crée une base MySQL depuis le panneau InfinityFree (Zone Manager > MySQL Databases)
 *   2. Reporte ici les identifiants exacts fournis (ils commencent en général par "if0_xxxxx")
 *   3. Importe install.sql dans cette base via phpMyAdmin
 *   4. Renseigne un email et, si possible, un compte SMTP (voir plus bas) pour que les
 *      notifications par email fonctionnent de façon fiable (le mail() natif d'InfinityFree
 *      est souvent classé en spam ou bloqué).
 */

// --- Connexion base de données ---
define('DB_HOST', 'sql302.infinityfree.com');   // fourni par InfinityFree
define('DB_NAME', 'if0_42278443_if0_42278443_aimenganomo');   // fourni par InfinityFree
define('DB_USER', 'if0_42278443');               // fourni par InfinityFree
define('DB_PASS', 's7oyME1Y6JCso');               // fourni par InfinityFree

// --- Email de notification (reçoit les messages de contact + déclarations de paiement) ---
define('NOTIFY_EMAIL', 'marcnganomo@gmail.com');

// --- SMTP (recommandé — sinon le site retombera sur mail() natif, moins fiable) ---
// Exemple avec une adresse Gmail + mot de passe d'application (jamais ton mot de passe principal) :
define('SMTP_ENABLED', true);      // passe à true une fois les identifiants renseignés
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USER', '');
define('SMTP_PASS', '');

// --- Mobile Money (liens marchands / numéros de collecte) ---
define('ORANGE_MONEY_NUMBER', '+237 697 247 348');   // ton numéro marchand Orange Money
define('MTN_MOMO_NUMBER', '+237 675 015 908');       // ton numéro marchand MTN MoMo
define('PAYEE_NAME', 'NGANOMO Marc Emmanuel Aime');

// --- Sécurité session admin ---
ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function get_db(): mysqli {
    static $conn = null;
    if ($conn === null) {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        try {
            $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
            $conn->set_charset('utf8mb4');
        } catch (mysqli_sql_exception $e) {
            http_response_code(500);
            die('Connexion à la base de données impossible. Vérifie config.php.');
        }
    }
    return $conn;
}

/** Échappe une chaîne pour affichage HTML sûr (anti-XSS). */
function h(?string $s): string {
    return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8');
}

/** Génère une référence de paiement courte et unique. */
function generate_reference(): string {
    return 'ANS-' . strtoupper(substr(bin2hex(random_bytes(4)), 0, 8));
}
