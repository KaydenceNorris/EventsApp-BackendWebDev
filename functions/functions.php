<?php
// Database/event class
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

// Getting a specific event by it id. 
function GetEventById($db, $id):?Event{
    $sql = "SELECT * FROM events e WHERE e.id = :id";

// preparing and executing the statement
$statement = $db->prepare($sql);
$event = $statement->execute([':id' => $id]);
$row = $statement->fetch(PDO::FETCH_ASSOC);
// Allows for the event to be null. If its null it gets redirected on the detail page
return $row ? Event::fromRow($row): null;
}

// Redirects back to the list page if the event is null
function RedirectIfNull($event){
    if($event == null){
        header('Location: list.php');
        exit;
    }
}