<?php


session_start();

require __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;


define('SMTP_HOST',     'smtp.gmail.com');     
define('SMTP_PORT',     587);                  
define('SMTP_USERNAME', 'raees7209894209@gmail.com'); 
define('SMTP_PASSWORD', 'keot ysdz qyjs zizr');
define('SMTP_SECURE',   PHPMailer::ENCRYPTION_STARTTLS); 

// ── Sender 
define('HR_EMAIL', 'raees7209894209@gmail.com');
define('HR_NAME',  'HR Team');
define('COMPANY',  'Your Company Name'); 

// ── Email Templates 
$templates = [
  'selected' => [
    'subject' => 'Congratulations! Job Offer — {position}',
    'body'    =>
"Dear {name},

We are pleased to inform you that you have been selected for the position of {position}.

Our team was truly impressed by your qualifications and we believe you will be a great addition to our organization.

Please reply to this email to confirm your acceptance, and our team will follow up with onboarding details shortly.

We look forward to welcoming you aboard!

Best regards,
" . HR_NAME . "
" . COMPANY,
  ],
  'rejected' => [
    'subject' => 'Application Update — {position}',
    'body'    =>
"Dear {name},

Thank you sincerely for taking the time to apply for the position of {position} and for your interest in joining our team at " . COMPANY . ".

After careful consideration, we regret to inform you that we have decided to move forward with other candidates whose experience more closely aligns with our current needs.

We encourage you to apply for future openings that match your skills and experience. We will keep your application on file for future consideration.

We wish you the very best in your job search.

Best regards,
" . HR_NAME . "
" . COMPANY,
  ],
];

// ── Helpers
function sanitize(string $val): string {
  return trim(strip_tags($val));
}

function flash(string $type, string $msg): void {
  $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function redirect(string $url): never {
  header("Location: $url");
  exit;
}

function fillTemplate(string $tpl, array $vars): string {
  foreach ($vars as $k => $v) {
    $tpl = str_replace("{{$k}}", $v, $tpl);
  }
  return $tpl;
}

// ── Guard: POST only 
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  redirect('index.php');
}

// ── Collect & Validate 
$candidateName  = sanitize($_POST['candidate_name']  ?? '');
$candidateEmail = sanitize($_POST['candidate_email'] ?? '');
$position       = sanitize($_POST['position']        ?? '');
$status         = sanitize($_POST['status']          ?? '');

$errors = [];

if ($candidateName === '') {
  $errors[] = 'Candidate name is required.';
}
if ($position === '') {
  $errors[] = 'Position is required.';
}
if ($candidateEmail === '' || !filter_var($candidateEmail, FILTER_VALIDATE_EMAIL)) {
  $errors[] = 'A valid candidate email address is required.';
}
if (!array_key_exists($status, $templates)) {
  $errors[] = 'Invalid status selected. Please choose Selected or Rejected.';
}

if (!empty($errors)) {
  flash('error', implode(' ', $errors));
  redirect('index.php');
}

// ── Build email content 
$vars = [
  'name'     => $candidateName,
  'position' => $position,
];

$subject = fillTemplate($templates[$status]['subject'], $vars);
$body    = fillTemplate($templates[$status]['body'],    $vars);

// ── Send via PHPMailer 
$mail = new PHPMailer(true); 

try {
  // ── Server settings
  $mail->isSMTP();
  $mail->Host       = SMTP_HOST;
  $mail->SMTPAuth   = true;
  $mail->Username   = SMTP_USERNAME;
  $mail->Password   = SMTP_PASSWORD;
  $mail->SMTPSecure = SMTP_SECURE;
  $mail->Port       = SMTP_PORT;
  $mail->CharSet    = 'UTF-8';



  // ── Sender & recipient
  $mail->setFrom(HR_EMAIL, HR_NAME);
  $mail->addAddress($candidateEmail, $candidateName);
  $mail->addReplyTo(HR_EMAIL, HR_NAME);

  // ── Content (plain text)
  $mail->isHTML(false);
  $mail->Subject = $subject;
  $mail->Body    = $body;

  $mail->send();

  $label = $status === 'selected' ? 'selection' : 'rejection';
  flash('success',
    "✓ Email sent successfully! The $label email has been delivered to $candidateName ($candidateEmail)."
  );

} catch (Exception $e) {
  // $mail->ErrorInfo contains the detailed PHPMailer SMTP error
  flash('error',
    "✗ Email could not be sent. PHPMailer Error: {$mail->ErrorInfo}"
  );
}

redirect('index.php');