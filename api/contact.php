<?php
declare(strict_types=1);

/**
 * TravelKit SR — Contact form POST handler.
 * Flow: honeypot → CSRF → rate-limit → GDPR → validation → log CSV → SMTP → redirect.
 */

require_once dirname(__DIR__) . '/includes/config.php';

// Reject non-POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . tksr_url('contact.php'));
    exit;
}

// --- 1. Honeypot: silently ok bots so they don't retry ---------------
if (!empty(trim((string)($_POST['website'] ?? '')))) {
    header('Location: ' . tksr_url('contact.php?status=success'));
    exit;
}

// --- 2. CSRF --------------------------------------------------------
if (!tksr_csrf_check($_POST['csrf'] ?? null)) {
    header('Location: ' . tksr_url('contact.php?status=error&code=csrf'));
    exit;
}

// --- 3. Rate-limit: max 3 submissions per session ------------------
$_SESSION['contact_count'] = ($_SESSION['contact_count'] ?? 0) + 1;
if ($_SESSION['contact_count'] > 3) {
    header('Location: ' . tksr_url('contact.php?status=error&code=ratelimit'));
    exit;
}

// --- 4. GDPR consent -----------------------------------------------
if (empty($_POST['gdpr'])) {
    header('Location: ' . tksr_url('contact.php?status=error&code=gdpr'));
    exit;
}

// --- 5. Sanitize + validate ----------------------------------------
$name        = tksr_clean_input((string)($_POST['name']        ?? ''));
$emailRaw    = trim((string)($_POST['email']       ?? ''));
$email       = filter_var($emailRaw, FILTER_VALIDATE_EMAIL) ?: '';
$phone       = tksr_clean_input((string)($_POST['phone']       ?? ''));
$travelDate  = tksr_clean_input((string)($_POST['travel_date'] ?? ''));
$message     = tksr_clean_input((string)($_POST['message']     ?? ''));

$errors = [];
if (mb_strlen($name)    < 2)   $errors[] = 'name';
if ($email === '')             $errors[] = 'email';
if (mb_strlen($message) < 10)  $errors[] = 'message';

if (!empty($errors)) {
    $qs = 'status=error&code=validation&fields=' . urlencode(implode(',', $errors));
    header('Location: ' . tksr_url('contact.php?' . $qs));
    exit;
}

// --- 6. Log to CSV (audit trail — SMTP is best-effort below) --------
$leadDir = dirname(__DIR__) . '/data/leads';
if (!is_dir($leadDir)) { @mkdir($leadDir, 0755, true); }

$file = $leadDir . '/' . date('Y-m') . '.csv';
$new  = !file_exists($file);

$fp = @fopen($file, 'a');
if ($fp) {
    if ($new) {
        fputcsv($fp, ['timestamp','name','email','phone','travel_date','message','ip','user_agent']);
    }
    fputcsv($fp, [
        date('c'),
        $name, $email, $phone, $travelDate,
        mb_substr($message, 0, 5000),
        $_SERVER['REMOTE_ADDR']     ?? '',
        $_SERVER['HTTP_USER_AGENT'] ?? '',
    ]);
    fclose($fp);
}

// --- 7. Best-effort e-mail -----------------------------------------
$subject = 'Nieuwe contactaanvraag — ' . $name;
$body    = "Naam:        $name\n"
         . "E-mail:      $email\n"
         . "Telefoon:    $phone\n"
         . "Reisdatum:   $travelDate\n\n"
         . "Bericht:\n$message\n\n"
         . "---\n"
         . "IP:  " . ($_SERVER['REMOTE_ADDR'] ?? '') . "\n"
         . "UA:  " . ($_SERVER['HTTP_USER_AGENT'] ?? '') . "\n"
         . "Tijd: " . date('c') . "\n";

$headers = [
    'From: ' . TKSR_EMAIL,
    'Reply-To: ' . $email,
    'Content-Type: text/plain; charset=UTF-8',
    'X-Mailer: TravelKit SR web',
];
@mail(TKSR_EMAIL, $subject, $body, implode("\r\n", $headers));

// --- 8. Refresh CSRF token after successful submit -----------------
unset($_SESSION['csrf']);

// --- 9. Success redirect --------------------------------------------
header('Location: ' . tksr_url('contact.php?status=success#contactformulier'));
exit;
