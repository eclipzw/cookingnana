<?php
require('config/settings.php');
require('config/smtp.php');


header('Content-Type: application/json; charset=utf-8');

function respond($status, $message) {
    http_response_code($status);
    echo json_encode(['ok' => $status === 200, 'message' => $message]);
    exit;
}


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, 'Méthode non autorisée.');
}

if (!empty($_POST['website'])) {
    respond(200, 'Votre message a été envoyé. Nous vous répondrons prochainement.');
}

session_start();
if (isset($_SESSION['last_reservation']) && time() - $_SESSION['last_reservation'] < 30) {
    respond(429, 'Merci de patienter quelques secondes avant d’envoyer une nouvelle demande.');
}


$name = trim((string) ($_POST['name'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$type = (string) ($_POST['reservation_type'] ?? '');
$guests = filter_var($_POST['guests'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 20]]);
$location = (string) ($_POST['location'] ?? '');
$date = (string) ($_POST['date'] ?? '');

$locations = array_column($site['locations'], 'name');
$day = DateTime::createFromFormat('!Y-m-d', $date);
$today = new DateTime('today');


if ($name === '' || mb_strlen($name) > 100) {
    respond(422, 'Saisissez votre nom.');
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    respond(422, 'Saisissez une adresse e-mail valide');
}
if (!in_array($type, ['table', 'brunch'], true)) {
    respond(422, 'Choisissez le type de réservation.');
}
if ($guests === false) {
    respond(422, 'Indiquez un nombre de personnes entre 1 et 20.');
}
if (!in_array($location, $locations, true)) {
    respond(422, 'Choisissez un salon.');
}
if (!$day || $day->format('Y-m-d') !== $date || $day < $today) {
    respond(422, 'Choisissez une date à venir.');
}
if ($type === 'brunch' && (int) $day->format('N') < 6) {
    respond(422, 'Choisissez un samedi ou un dimanche pour le brunch.');
}


$mail = require('config/mail.php');
if (empty($mail['password'])) {
    respond(503, 'L’envoi en ligne n’est pas encore activé. Appelez-nous au ' . $site['phone_display'] . '.');
}


$readableDate = class_exists('IntlDateFormatter')
    ? (new IntlDateFormatter('fr_FR', IntlDateFormatter::FULL, IntlDateFormatter::NONE))->format($day)
    : $day->format('d/m/Y');
$label = $type === 'brunch' ? 'un brunch' : 'une table';

$subject = "Demande de réservation — $name — " . $day->format('d/m/Y');
$body = implode("\n", [
    'Nouvelle demande de réservation depuis le site Cooking Nana.',
    '',
    "Réservation : $label",
    "Nom : $name",
    "E-mail : $email",
    "Salon : $location",
    "Date souhaitée : $readableDate",
    "Nombre de personnes : $guests",
    '',
    'Répondez directement à cet e-mail pour confirmer la réservation au client.',
]);


try {
    smtp_send($mail, $subject, $body, $email, $name);
} catch (Throwable $error) {
    error_log('Réservation Cooking Nana : ' . $error->getMessage());
    respond(502, "Échec de l'envoi du message");
}

$_SESSION['last_reservation'] = time();
respond(200, 'Votre message a été envoyé. Nous vous répondrons prochainement.');
