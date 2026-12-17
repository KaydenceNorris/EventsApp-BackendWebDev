<?php
session_start();
require "includes/database.php";
require 'functions/functions.php';
require 'classes/registration.php';
require_once 'functions/adminfunctions.php';

if (!IsAdmin()) {
    header('Location: login.php');
    exit;
}
$allEvents = GetEveryEvent($db);
// EventsToShow is for the filter
$eventsToShow = $allEvents;
$selected = null;

$id = filter_input(INPUT_GET, 'event_id', FILTER_VALIDATE_INT);
if ($id) {
    $selected = GetEventById($db, $id);
    if ($selected) {
        // Brackets make an array so the foreach loop can work
        $eventsToShow = [$selected];
    }
}
$events = GetAllEvents($db);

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
    <!-- filter -->
    <div class="container">
        <form method="get" class="d-flex gap-2 mb-4 mini-form">
            <select name="event_id" class="form-select" aria-label="Filter by event">
                <option value="">All events</option>
                <?php foreach ($allEvents as $option): ?>
                    <!-- Keeps the filtered event selected in the dropdown after the page reloads -->
                    <option value="<?= $option->id ?>" <?= $id === $option->id ? 'selected' : '' ?>>
                        <?= htmlspecialchars($option->title) ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <button type="submit" class="btn btn-primary">Filter</button>
            <?php if ($selected): ?>
                <a class="btn btn-success text-nowrap" href="export.php?event_id=<?= $selected->id ?>">Download CSV</a>
            <?php endif; ?>
        </form>

        <h1 class="mb-4 text-center">Registrations</h1>
        <!-- Looping through events -->
        <?php foreach ($eventsToShow as $event): ?>
            <?php $registrations = SeeRegistrations($db, $event->id) ?>
            <div class="card mb-4">
                <div class="card-header">
                    <h2 class="h5 mb-0 text-center"><?= htmlspecialchars($event->title) ?></h2>
                </div>
                <div class="card-body">
                    <?php if ($registrations): ?>
                        <table class="table table-striped mb-0">
                            <thead>
                                <tr>
                                    <th scope="col" class="w-50">Name</th>
                                    <th scope="col" class="w-50">Email</th>
                                </tr>
                            </thead>
                            <tbody>
                                <!-- Looping through registrations -->
                                <?php foreach ($registrations as $registration): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($registration->name) ?></td>
                                        <td><?= htmlspecialchars($registration->email) ?></td>
                                    </tr>
                                <?php endforeach ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <p class="mb-0">No Registrations</p>
                    <?php endif ?>
                </div>
            </div>
        <?php endforeach ?>
    </div>
</body>

</html>