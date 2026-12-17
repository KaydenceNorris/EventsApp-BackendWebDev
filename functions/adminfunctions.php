<?php
// This file contains the admin only functions (Add/Edit/Delete)

// Rund the sql to actaully create the event
function AddEvent($db, $title, $date, $location, $description)
{
    $sql = "INSERT INTO `events` ( `title`, `event_date`, `location`, `description`) VALUES (:title, :date, :location,:description)";
    $statement = $db->prepare($sql);
    $statement->execute([':title' => $title, ':date' => $date, ':location' => $location, ':description' => $description]);
}

// Validates the creation of an event
function ValidateEvent($title, $eventDate, $location, $description): array
{
    $errors = [];

    if ($title === '') {
        $errors['title'] = 'Please enter a title.';
    } elseif (mb_strlen($title) > 255) {
        $errors['title'] = 'Title must be 255 characters or fewer.';
    }

    // Comparing the formatted date to the input catches impossible dates like Feb 31
    $date = DateTime::createFromFormat('Y-m-d\TH:i', $eventDate);
    if ($eventDate === '') {
        $errors['event_date'] = 'Please choose a date and time.';
    } elseif (!$date || $date->format('Y-m-d\TH:i') !== $eventDate) {
        $errors['event_date'] = 'Please enter a valid date and time.';
    }

    if ($location === '') {
        $errors['location'] = 'Please enter a location.';
    } elseif (mb_strlen($location) > 255) {
        $errors['location'] = 'Location must be 255 characters or fewer.';
    }

    if ($description === '') {
        $errors['description'] = 'Please enter a description.';
    }

    return $errors;
}

// Delete an event
function DeleteEvent($db, $id)
{
    // Deletes registrations along with event
    $statement = $db->prepare("DELETE FROM registrations WHERE event_id = :id");
    $statement->execute([':id' => $id]);

    $sql = "DELETE FROM events WHERE id = :id";
    $statement = $db->prepare($sql);
    $event = $statement->execute([':id' => $id]);
}

// Update function
function UpdateEvent($db, $id, $title, $eventDate, $location, $description)
{
    $sql = "UPDATE events SET title = :title, event_date = :event_date, location = :location, description = :description WHERE id = :id";
    $statement = $db->prepare($sql);
    $statement->execute([':title' => $title, ':event_date' => $eventDate, ':location' => $location, ':description' => $description, ':id' => $id,]);
}

// See all registrations 
function SeeRegistrations($db, $id): array
{
    $sql = "SELECT * FROM registrations WHERE registrations.event_id = :id";
    $statement = $db->prepare($sql);
    $statement->execute(['id' => $id]);
    $registrations = [];
    foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $registrations[] = Registration::fromRow($row);
    }
    return $registrations;
}

// Geting every event including ones that have passed
function GetEveryEvent($db): array
{
    $statement = $db->query("SELECT * FROM events ORDER BY event_date");
    $events = [];
    foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $events[] = Event::fromRow($row);
    }
    return $events;
}
