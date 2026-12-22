<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php';
require_once 'connection.php';

function sendEmail(array $to, $subject, $bodyHtml, $attachmentContent = null, $attachmentName = null)
{
	$mail = new PHPMailer(true);

	try {
		// SMTP configuration for Hostinger (SSL on port 465)
		$mail->isSMTP();
		$mail->Host       = 'smtp.hostinger.com';
		$mail->SMTPAuth   = true;
		$mail->Username   = SMTP_USER;
		$mail->Password   = SMTP_PASS;
		$mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS; // SSL
		$mail->Port       = 465;

		// Optional but helps with some shared hosting setups
		$mail->SMTPAutoTLS = false;

		// From and To
		$mail->setFrom(SMTP_USER);
		foreach ($to as $email) {
			$mail->addAddress($email);
		}

		// Content
		$mail->isHTML(true);
		$mail->Subject = $subject;
		$mail->Body    = $bodyHtml;

		if ($attachmentContent !== null && $attachmentContent !== '') {
			$mail->addStringAttachment(
				$attachmentContent,
				$attachmentName ?: 'attachment',
				'base64',
				'application/octet-stream'
			);
		}

		$mail->send();

		return true;

	} catch (Exception $e) {
		echo "Email could not be sent. PHPMailer Error: {$mail->ErrorInfo}";
		return false;
	}
}
