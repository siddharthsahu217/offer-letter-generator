<?php
declare(strict_types=1);
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/db.php';
require __DIR__ . '/../config/auth.php';
requireLogin();


require __DIR__ . '/../config/mail.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    http_response_code(400);
    exit("Invalid candidate id.");
}

// Fetch candidate
$stmt = $pdo->prepare("SELECT * FROM candidates WHERE id = ?");
$stmt->execute([$id]);
$c = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$c) {
    http_response_code(404);
    exit("Candidate not found");
}

// Validation
if (($c['status'] ?? '') !== 'APPROVED') {
    exit("Offer can be generated only when status is APPROVED.");
}
if (empty($c['salary']) || empty($c['joining_date'])) {
    exit("Salary and Joining Date must be filled before generating offer.");
}

// Token for download link
$token = bin2hex(random_bytes(24));

/* ------------------------------------------------------------------
   TEMPLATE VARIABLES
------------------------------------------------------------------- */
// $today = date('d M Y');
// $doj   = date('d M Y', strtotime((string)$c['joining_date']));
// $refId = "NG/IT/" . date('Y') . "/" . ($c['emp_id'] ?? $c['id']);
// $rfid  = strtoupper(bin2hex(random_bytes(4)));
// $stipend = 0;

// $totalMonthly = (float)$c['salary'];
// $salary = [
//     'total'      => $totalMonthly,
//     'fixed'      => round($totalMonthly * 0.70),
//     'variable'   => round($totalMonthly * 0.15),
//     'attendance' => round($totalMonthly * 0.05),
//     'incentive'  => round($totalMonthly * 0.05),
//     'allowance'  => round($totalMonthly * 0.05),
// ];/* ------------------------------------------------------------------

$companyName = "NEMESIS GROUP - A Channel of Multiplier";
$companyEmail = "service@nemesisgroup.in";
$companyWebsite = "www.nemesisgroup.in";
$companyAddress = "S.NO 3RD TAJPUR ROAD BHAMIAN KALAN NEAR HUNDAL CHOWK, LUDHIANA, PUNJAB 141015";

$today = date('d M Y');
$doj = date('d M Y', strtotime((string)$c['joining_date']));

$refId = $c['emp_id'] ?? sprintf('%06d', $c['id']);
$rfid  = strtoupper(bin2hex(random_bytes(3)));

$designation = $c['designation'] ?? 'Android & Web Developer';
$department  = "Information Technology / Software Development";
$workMode    = "Work From Home";
$engagementType = "Full-Time (Performance Based)";
$workingHours = "09:30 AM – 07:00 PM (IST)";
$reportingTo  = "Project Manager / Technical Head";

/* Training */
$trainingDays = "35–37 Working Days";
$trainingStipend = 8500;

/* Salary Structure */
$totalMonthly = (float)$c['salary'];

$salary = [
    'total'      => $totalMonthly,
    'fixed'      => 3000,
    'variable'   => 3000,
    'attendance' => 2000,
    'incentive'  => 3000,
    'allowance'  => 4000,
];


// Render HTML template
ob_start();
include __DIR__ . '/../templates/offer_letter_template.php';
$html = ob_get_clean();

// Storage paths
$offerDir = __DIR__ . '/../storage/offers';
if (!is_dir($offerDir)) {
    mkdir($offerDir, 0775, true);
}

$filename = "OFFER_" . ($c['emp_id'] ?? $c['id']) . ".pdf";
$fullPath = $offerDir . "/" . $filename;

// Generate PDF with Dompdf
try {
    $options = new Options();
    $options->set('isRemoteEnabled', true);
    $options->set('defaultFont', 'DejaVu Sans');

    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    file_put_contents($fullPath, $dompdf->output());
} catch (Throwable $e) {
    echo "<h3>PDF ERROR</h3>";
    echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
    exit;
}

$relativePath = "storage/offers/" . $filename;

// Update DB
$upd = $pdo->prepare("
    UPDATE candidates
    SET offer_pdf_path = ?, offer_generated_at = NOW(), offer_download_token = ?
    WHERE id = ?
");
$upd->execute([$relativePath, $token, $id]);

// Email candidate
try {
    $mail = makeMailer();
    $mail->addAddress((string)$c['email'], (string)$c['name']);

    $mail->Subject = "Offer Letter - " . ($c['designation'] ?? '') . " (" . ($c['emp_id'] ?? $c['id']) . ")";

    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https" : "http";
    $host   = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $basePath = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? ''), '/\\');

    $downloadUrl = "{$scheme}://{$host}{$basePath}/offer_download.php?token={$token}";

    $mail->Body = "
        <p>Hi <b>" . h($c['name']) . "</b>,</p>
        <p>Congratulations! Please find your training offer letter attached.</p>
        <p><b>Salary:</b> " . h((string)$c['salary']) . "<br>
           <b>Joining Date:</b> " . h((string)$c['joining_date']) . "</p>
        <p>You can also download it here:
           <a href='" . h($downloadUrl) . "'>" . h($downloadUrl) . "</a></p>
        <p>Regards,<br>HR Team</p>
    ";

    $mail->addAttachment($fullPath, $filename);
    $mail->send();
} catch (Throwable $e) {
    echo "<h3>MAIL ERROR</h3>";
    echo "<pre>" . htmlspecialchars($e->getMessage()) . "</pre>";
    exit;
}

header("Location: candidate_view.php?id={$id}&mail=sent");
exit;
