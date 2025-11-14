<?php
// /send-contact.php
date_default_timezone_set('Europe/Bucharest');

function v($k){ return isset($_POST[$k]) ? trim((string)$_POST[$k]) : ''; }

$fullname = v('fullname');
$company  = v('company');
$phone    = v('phone');
$email    = v('email');
$issue    = v('issue');
$hp       = v('hp');           // honeypot
$return   = v('return') ?: '/index.php?page=contact';

// dacă honeypot are conținut, considerăm spam dar „success” pentru user
if ($hp !== '') { header('Location: '.$return.'?sent=ok'); exit; }

// validare minimă
if ($fullname==='' || $phone==='' || $email==='' || $issue==='' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
  header('Location: '.$return.'?sent=err'); exit;
}

// ---------- Emailuri ----------
$site     = 'www.cdb-legal.ro';
$toOffice = 'office@cdb-legal.ro';
$from     = 'no-reply@cdb-legal.ro'; // ideal: adresă validă pe domeniul vostru (SPF/DMARC)
$when     = date('Y-m-d H:i:s');

// 1) Către office@cdb-legal.ro
$subOffice = 'Mesaj nou de pe site ('.$site.')';
$bodyOffice =
"NOTĂ INTERNĂ: mesaj primit de pe site ($site)\n".
"Data/Ora: $when\n\n".
"Nume / Prenume: $fullname\n".
"Denumire PJ: $company\n".
"Telefon: $phone\n".
"Email: $email\n\n".
"Problema (pe scurt):\n$issue\n";

$headersOffice  = "From: ".mb_encode_mimeheader('Site '.$site,'UTF-8')." <{$from}>\r\n";
$headersOffice .= "Reply-To: {$email}\r\n";
$headersOffice .= "Content-Type: text/plain; charset=UTF-8\r\n";

$ok1 = @mail($toOffice, '=?UTF-8?B?'.base64_encode($subOffice).'?=', $bodyOffice, $headersOffice);

// 2) Auto-reply către expeditor
$subUser = 'Am primit mesajul dvs. – Cărămidariu Druță Bunu SCA';
$bodyUser =
"Bună ziua,\n\n".
"Vă mulțumim pentru mesaj. L-am primit și vă vom contacta în curând.\n\n".
"Rezumatul transmis:\n".
"- Nume / Prenume: $fullname\n".
"- Denumire PJ: $company\n".
"- Telefon: $phone\n".
"- Email: $email\n".
"- Problema: $issue\n\n".
"Trimis în data de $when.\n\n".
"Cu stimă,\n".
"Cărămidariu Druță Bunu SCA\n".
"$site\n";

$headersUser  = "From: ".mb_encode_mimeheader('Cărămidariu Druță Bunu SCA','UTF-8')." <{$from}>\r\n";
$headersUser .= "Reply-To: {$toOffice}\r\n";
$headersUser .= "Content-Type: text/plain; charset=UTF-8\r\n";

$ok2 = @mail($email, '=?UTF-8?B?'.base64_encode($subUser).'?=', $bodyUser, $headersUser);

// redirect cu status (cerem ca ambele să reușească)
header('Location: '.$return.'?sent='.(($ok1 && $ok2) ? 'ok' : 'err'));
