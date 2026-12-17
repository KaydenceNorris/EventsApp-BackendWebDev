<?php
// Session start on every page for a consistant nav bar. --Talk about the issues with the nav you had earlier

session_start();
// database connection
require "includes/database.php";
require 'functions/functions.php';

// Keeping all my pages clean by putting all the functions in their own file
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
    <?php include "includes/nav.php"?>
    <!-- Table to display event list -->
    <div class="container">
    <table class="table table-striped">
        <thead class="table">
            <tr>
                <th scope="col">Event</th>
                <th scope="col">Date</th>
                <th scope="col">Location</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($eventList as $event): ?>
            <tr>
                <!-- Sends event id through url -->
                <td><a href='detail.php?id=<?= $event->id ?>'><?= htmlspecialchars($event->title) ?></a></td>
                <td><?= htmlspecialchars($event->event_date->format('M j, Y g:i A')) ?></td>
                <td><?= htmlspecialchars($event->location) ?></td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</div>
</body>
</html>