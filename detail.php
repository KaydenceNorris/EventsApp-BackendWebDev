<?php
session_start();
require "includes/database.php";
require_once 'functions/functions.php';

// Using the id passed through the url sent by list.php as the id to look up
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$event = GetEventById($db, $id);

// Redirecting if there is no event with the id passed in
RedirectIfNull($event);

// Form validation 
$errors = [];
$name = '';
$email = '';
// Shows success message after registration
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $eventId = filter_input(INPUT_POST, 'event_id', FILTER_VALIDATE_INT);

    $errors = ValidateRegistration($name, $email, $event);

    if (empty($errors)) {
        AddRegistration($db, $name, $email, $event->id);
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

    <div class="container">
        <a href="list.php" class="btn btn-secondary btn-sm mb-3">&larr; Back to events</a>

        <div class="row g-4">
            <!-- Event details -->
            <div class="col-lg-7">
                <?php if ($event): ?>
                    <div class="card event-card h-100">
                        <div class="card-header">
                            <h1 class="h3 m-0 p-0 text-center"><?= htmlspecialchars($event->title) ?></h1>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-sm-6">
                                    <div class="text-muted small">Date</div>
                                    <div class="fw-semibold"><?= htmlspecialchars($event->event_date->format('M j, Y g:i A')) ?></div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="text-muted small">Location</div>
                                    <div class="fw-semibold"><?= htmlspecialchars($event->location) ?></div>
                                </div>
                            </div>
                            <hr>
                            <h2 class="h5">About this event</h2>
                            <p class="mb-0"><?= htmlspecialchars($event->description) ?></p>
                        </div>
                    </div>
                <?php endif ?>
            </div>

            <!-- Registration form -->
            <div class="col-lg-5">
                <div class="card">
                    <div class="card-body">
                        <h2 class="h4 card-title text-center">Register</h2>
                        <?php if ($errors): ?>
                            <ul>
                                <?php foreach ($errors as $error): ?>
                                    <li><?= htmlspecialchars($error) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php elseif($success): ?>
                            <p><?= htmlspecialchars("$name has been registered for $event->title"); ?></p>
                        <?php endif; ?>
                        <!-- Hides the registration form if it after the event. -->
                        <?php if ($event->event_date > new DateTime('today')): ?>
                            <form method="post">
                                <input type="hidden" name="event_id" value="1">

                                <div class="mb-3">
                                    <label for="name" class="form-label">Name</label>
                                    <input type="text" class="form-control" id="name" name="name" value="<?= htmlspecialchars($name) ?>">
                                </div>

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" value="<?= htmlspecialchars($email) ?>">
                                </div>
                                <button type="submit" class="btn btn-primary w-100">Register</button>
                            </form>
                        <?php else: ?>
                            <p>Cannot Register: Event has already passed</p>
                        <?php endif ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>