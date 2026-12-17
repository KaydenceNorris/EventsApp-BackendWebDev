<?php
session_start();
require "includes/database.php";
require 'functions/functions.php';
require_once 'functions/adminfunctions.php';

if (!IsAdmin()) {
    header('Location: login.php');
    exit;
}
$errors = [];
$success = false;
$title = $eventDate = $location = $description = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $eventDate = trim($_POST['event_date'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $description = trim($_POST['description'] ?? '');

    $errors = ValidateEvent($title, $eventDate, $location, $description);

    if (empty($errors)) {
        AddEvent($db, $title, $eventDate, $location, $description);
        $success = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php include "includes/nav.php" ?>
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <h1 class="mb-4 text-center">Create Event</h1>
            <?php if ($errors): ?>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <?php if ($success) : ?>
                <p>Event Added</p>
            <?php endif ?>
            <form method="post">
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control" id="title" name="title" value="<?= htmlspecialchars($title) ?>">
                </div>

                <div class="mb-3">
                    <label for="event_date" class="form-label">Date and time</label>
                    <input type="datetime-local" class="form-control" id="event_date" name="event_date" value="<?= htmlspecialchars($eventDate) ?>">
                </div>

                <div class="mb-3">
                    <label for="location" class="form-label">Location</label>
                    <input type="text" class="form-control" id="location" name="location" value="<?= htmlspecialchars($location) ?>">
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="5" value="<?= htmlspecialchars($description) ?>"></textarea>
                </div>

                <div class="d-flex justify-content-center gap-2">
                    <button type="submit" class="btn btn-success">Save event</button>
                    <a href="admin.php" class="btn btn-danger">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>

</html>