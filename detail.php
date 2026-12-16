<?php
require "includes/database.php";
require_once 'functions/functions.php';

// Using the id passed through the url on list.php as the id to look up
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$event = GetEventById($db, $id);

// Redirecting if there is no event with the id passed in
RedirectIfNull($event);

// Form validation 
$errors = [];
$name = '';
$email = '';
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

    <a href="list.php" class="btn btn-outline-secondary btn-sm mb-3">&larr; Back to events</a>

    <div class="row g-4">
        <!-- Event details -->
        <div class="col-lg-7">
            <?php if ($event): ?>
                <h1><?= htmlspecialchars($event->title) ?></h1>
                <p class="mb-1"><strong>Date </strong> <?= htmlspecialchars($event->event_date->format('M j, Y g:i A')) ?></p>
                <p><strong>Location: </strong><?= htmlspecialchars($event->location) ?></p>
                <p><?= htmlspecialchars($event->description) ?></p>
            <?php endif ?>
        </div>

        <!-- Registration form -->
        <div class="col-lg-5">
            <div class="card">
                <div class="card-body">
                    <h2 class="h4 card-title">Register</h2>
                    <?php if ($errors): ?>
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                    <!-- Hides the registration form if it after the event. -->
                    <?php if($event->event_date > new DateTime('today')): ?>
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
                        <!-- Conformation message -->
                        <?php if($success)
                            echo "$name has been registered for $event->title";
                        ?>
                        <button type="submit" class="btn btn-primary w-100">Register</button>
                    </form>
                    <?php else: ?>
                        <p>Cannot Register: Event has already passed</p>
                    <?php endif?>
                </div>
            </div>
        </div>
    </div>
</body>

</html>