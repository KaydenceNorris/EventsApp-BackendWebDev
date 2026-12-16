<?php
session_start();
// database connection
require "includes/database.php";
require 'functions/functions.php';
require_once 'functions/adminfunctions.php';
if (!IsAdmin()) {
    header('Location: login.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validates the id of the event to be deleted
    $id = filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

    if ($id) {
        DeleteEvent($db, $id);
    }
    // Reload the page
    header('Location: admin.php');
    exit;
}

$eventList = GetAllEvents($db);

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
    <a href="addEvent.php" class="btn">Add Event</a>
    <!-- Table to display event list -->
    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table">
                <tr>
                    <th scope="col">Event</th>
                    <th scope="col">Date</th>
                    <th scope="col">Location</th>
                    <th scope="col">Delete</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($eventList as $event): ?>
                    <tr>
                        <td><a href='editEvent.php?id=<?= $event->id ?>'><?= htmlspecialchars($event->title) ?></a></td>
                        <td><?= htmlspecialchars($event->event_date->format('M j, Y g:i A')) ?></td>
                        <td><?= htmlspecialchars($event->location) ?></td>
                        <td> 
                            <form method="post" onsubmit="return confirm('Delete this event?');">
                                <!-- Mini form to call the delete event function in admin functions -->
                                <input type="hidden" name="id" value="<?= (int) $event->id ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach ?>
            </tbody>
        </table>
</body>

</html>