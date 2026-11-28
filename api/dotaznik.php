<?php
declare(strict_types=1);


header('Content-Type: application/json; charset=utf-8');

const MAIL_TO = 'jaroslapo6@seznam.cz';
const MAIL_FROM = 'jdsquared@jdsquared.cz';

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

$body = implode("\r\n", [
    'Jméno: ' . $jmeno,
    'Příjmení: ' . $prijmeni,
    'Alergeny: ' . ($alergeny !== '' ? $alergeny : '—'),
    'Zájem o ubytování: ' . ($ubytovani ? 'ano' : 'ne'),
    'Ochoten/ochotna přijet už v pátek: ' . ($patek ? 'ano' : 'ne'),
]) . "\r\n";

$subject = '=?UTF-8?B?' . base64_encode('Dotazník: ' . $jmeno . ' ' . $prijmeni) . '?=';
$headers = implode("\r\n", [
    'From: Svatební web <' . MAIL_FROM . '>',
    'Reply-To: ' . MAIL_FROM,
    'MIME-Version: 1.0',
    'Content-Type: text/plain; charset=UTF-8',
    'Content-Transfer-Encoding: 8bit',
]);

// -f sets the envelope sender; Wedos only delivers when it is a mailbox on the hosted domain.
if (!mail(MAIL_TO, $subject, $body, $headers, '-f' . MAIL_FROM)) {
    error_log('dotaznik.php: mail() failed');
    respond(500, ['ok' => false, 'error' => 'Odeslání se nezdařilo. Zkuste to prosím později.']);
}

respond(200, ['ok' => true]);
