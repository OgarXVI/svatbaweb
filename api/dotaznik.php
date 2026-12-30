<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

function respond(int $status, array $body): void
{
    http_response_code($status);
    echo json_encode($body, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    respond(405, ['ok' => false, 'error' => 'Metoda není povolena.']);
}

// Honeypot: bots fill the hidden field; pretend success.
if (trim((string)($_POST['web'] ?? '')) !== '') {
    respond(200, ['ok' => true]);
}

$jmeno = trim((string)($_POST['jmeno'] ?? ''));
$prijmeni = trim((string)($_POST['prijmeni'] ?? ''));
$alergeny = trim((string)($_POST['alergeny'] ?? ''));
$ubytovani = isset($_POST['ubytovani']);
$patek = isset($_POST['patek']);

if ($jmeno === '' || $prijmeni === '') {
    respond(422, ['ok' => false, 'error' => 'Vyplňte prosím jméno a příjmení.']);
}
if (mb_strlen($jmeno) > 100 || mb_strlen($prijmeni) > 100 || mb_strlen($alergeny) > 1000) {
    respond(422, ['ok' => false, 'error' => 'Některý údaj je příliš dlouhý.']);
}

$configFile = __DIR__ . '/config.php';
if (!is_file($configFile)) {
    error_log('dotaznik.php: missing config.php');
    respond(500, ['ok' => false, 'error' => 'Služba není momentálně dostupná.']);
}
$config = require $configFile;

// Same definition as in schema.sql; created on first use if it does not exist yet.
const CREATE_TABLE_SQL = <<<'SQL'
CREATE TABLE IF NOT EXISTS dotazniky (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
  jmeno VARCHAR(100) NOT NULL,
  prijmeni VARCHAR(100) NOT NULL,
  alergeny VARCHAR(1000) NULL,
  ubytovani TINYINT(1) NOT NULL DEFAULT 0,
  patek TINYINT(1) NOT NULL DEFAULT 0,
  vytvoreno TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_czech_ci
SQL;

try {
    $pdo = new PDO(
        sprintf('mysql:host=%s;dbname=%s;charset=utf8mb4', $config['host'], $config['dbname']),
        $config['user'],
        $config['password'],
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]
    );
    $pdo->exec(CREATE_TABLE_SQL);
    $stmt = $pdo->prepare(
        'INSERT INTO dotazniky (jmeno, prijmeni, alergeny, ubytovani, patek)
         VALUES (:jmeno, :prijmeni, :alergeny, :ubytovani, :patek)'
    );
    $stmt->execute([
        ':jmeno' => $jmeno,
        ':prijmeni' => $prijmeni,
        ':alergeny' => $alergeny !== '' ? $alergeny : null,
        ':ubytovani' => $ubytovani ? 1 : 0,
        ':patek' => $patek ? 1 : 0,
    ]);
} catch (PDOException $e) {
    error_log('dotaznik.php: ' . $e->getMessage());
    respond(500, ['ok' => false, 'error' => 'Uložení se nezdařilo. Zkuste to prosím později.']);
}

respond(200, ['ok' => true]);
