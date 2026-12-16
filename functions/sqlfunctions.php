<?php
// Every function that involves sql live here.

require __DIR__. '/../includes/database.php';
require __DIR__. '/../classes/event.php';
// Grabbing every event that has not happened yet
function GetAllEvents($db): array{
// SQL
$sql = "SELECT * FROM events e WHERE e.event_date >= :today";

$today = date('Y-m-d');

// preparing and executing the statement
$statement = $db->prepare($sql);
$statement->execute([':today' => $today]);

$events = [];
foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) 
    {
        $events[] = Event::fromRow($row);
    }
return $events;
}