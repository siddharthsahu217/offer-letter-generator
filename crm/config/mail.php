<?php
declare(strict_types=1);

use PHPMailer\PHPMailer\PHPMailer;

function makeMailer(): PHPMailer {
  $mail = new PHPMailer(true);

  // SMTP (recommended)
  $mail->isSMTP();
  $mail->Host = "smtp.gmail.com";     // change
  $mail->SMTPAuth = true;
  $mail->Username = "siddharth945084@gmail.com"; // change
  $mail->Password = "bgpbsagggqxuzfde";    // change (Gmail App Password)
  $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
  $mail->Port = 587;

  $mail->setFrom("siddharth945084@gmail.com", "HR Team"); // change
  $mail->isHTML(true);

  return $mail;
}
