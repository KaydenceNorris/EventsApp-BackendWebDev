<?php
session_start();
require "includes/database.php";
require 'functions/functions.php';
require 'classes/registration.php';
require_once 'functions/adminfunctions.php';

// if not logged in send them to lgin sceen
if (!IsAdmin()) {
    header('Location: login.php');
    exit;
}

// gets event id
$id = filter_input(INPUT_GET, 'event_id', FILTER_VALIDATE_INT);
$event = GetEventById($db, $id);
RedirectIfNull($event);

// Tell the browser to download the output as a file
header('Content-Type: text/csv; charset=utf-8');
header('Content-Disposition: attachment; filename="registrations-' . $event->title . '.csv"');

$output = fopen('php://output', 'w');
fputcsv($output, ['Name', 'Email'], ',', '"', '');

foreach (SeeRegistrations($db, $event->id) as $registration) {
    fputcsv($output, [$registration->name, $registration->email], ',', '"', '');
}
exit;