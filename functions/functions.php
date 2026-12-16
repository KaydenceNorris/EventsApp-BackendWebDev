<?php
// Database/event class
require __DIR__ . '/../includes/database.php';
require __DIR__ . '/../classes/event.php';

// Grabbing every event that has not happened yet
function GetAllEvents($db): array
{
    // SQL
    $sql = "SELECT * FROM events e WHERE e.event_date >= :today";

    $today = date('Y-m-d');

    // preparing and executing the statement
    $statement = $db->prepare($sql);
    $statement->execute([':today' => $today]);
    $events = [];
    foreach ($statement->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $events[] = Event::fromRow($row);
    }
    return $events;
}

// Getting a specific event by it id. 
function GetEventById($db, $id): ?Event
{
    $sql = "SELECT * FROM events e WHERE e.id = :id";

    // preparing and executing the statement
    $statement = $db->prepare($sql);
    $event = $statement->execute([':id' => $id]);
    $row = $statement->fetch(PDO::FETCH_ASSOC);
    // Allows for the event to be null. If its null it gets redirected on the detail page
    return $row ? Event::fromRow($row) : null;
}

// Adds validated form info to registration table
function AddRegistration($db, $name, $email, $event)
{
    $sql = "INSERT INTO `registrations` (`event_id`, `name`, `email`, `registered_at`) VALUES (:event, :name, :email, :time)";
    $statement = $db->prepare($sql);
    $statement->execute([':event' => $event, ':name' => $name, ':email' => $email, ':time' => date('Y-m-d')]);
}

// validates log in
function ValidateLogin($db, $username, $password): bool
{
    $sql = "SELECT * FROM admins a WHERE a.username = :username";
    $statment = $db->prepare($sql);
    $statment->execute([':username' => $username]);
    $user = $statment->fetch(PDO::FETCH_ASSOC);
    if ($user && password_verify($password, $user['password_hash'])) {
        $_SESSION['username'] = $user['username'];
        return true;
    } else {
        return false;
    }
}

// Redirects back to the list page if the event is null
function RedirectIfNull($event)
{
    if ($event == null) {
        header('Location: list.php');
        exit;
    }
}

// Validates the registration form
function ValidateRegistration(string $name, string $email, ?Event $event): array
{
    $errors = [];

    if ($name === '') {
        $errors['name'] = 'Enter a name.';
    }

    if ($email === '') {
        $errors['email'] = 'Please enter your email address.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email';
    }

    if ($event === null) {
        $errors['event'] = 'That event does not exist.';
    } elseif ($event->event_date < new DateTime('today')) {
        $errors['event'] = 'Registration is closed because this event has passed.';
    }

    return $errors;
}

// Validate the user is admin
function IsAdmin(): bool
{
    // If they are logged in username will be set
    if (isset($_SESSION['username'])) {
        return true;
    }
    return false;
}
