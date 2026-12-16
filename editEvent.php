<?php
session_start();
require_once 'functions/functions.php';
require_once 'functions/adminfunctions.php';
// admin check
if (!IsAdmin()) {
    header('Location: login.php');
    exit;
}

// Same setup as detail.php
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
$event = GetEventById($db, $id);
RedirectIfNull($event);

$errors = [];
$success = false;

// Start with the event's saved values
$title = $event->title;
$eventDate = $event->event_date->format('Y-m-d\TH:i');
$location = $event->location;
$description = $event->description;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $eventDate = trim($_POST['event_date'] ?? '');
    $location = trim($_POST['location'] ?? '');
    $description = trim($_POST['description'] ?? '');

    $errors = ValidateEvent($title, $eventDate, $location, $description);

    if (empty($errors)) {
        UpdateEvent($db, $event->id, $title, $eventDate, $location, $description);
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
            <h1 class="mb-4">Edit Event</h1>
            <?php if ($success) : ?>
                <p>Event Saved</p>
            <?php endif ?>

            <form method="post">
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control" id="title" name="title" maxlength="255" value="<?= htmlspecialchars($event->title) ?>">
                </div>

                <div class="mb-3">
                    <label for="event_date" class="form-label">Date and time</label>
                    <input type="datetime-local" class="form-control" id="event_date" name="event_date" value="<?= htmlspecialchars($event->event_date->format('Y-m-d\TH:i')) ?>">
                </div>

                <div class="mb-3">
                    <label for="location" class="form-label">Location</label>
                    <input type="text" class="form-control" id="location" name="location" value="<?= htmlspecialchars($event->location) ?>">
                </div>

                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="5" value="<?= htmlspecialchars($event->description) ?>">Event description</textarea>
                </div>

                <button type="submit" class="btn btn-primary">Save changes</button>
                <a href="#" class="btn btn-outline-secondary">Cancel</a>
            </form>
        </div>
    </div>
</body>

</html>