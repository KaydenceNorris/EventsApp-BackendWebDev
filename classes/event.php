<?php

class Event{
    public int $id;
    public string $title;
    public DateTime $event_date;
    public string $location;
    public string $description;

// Constructor.
    public  function __Construct( int $id, string $title, DateTime $event_date, string $location, string $description) 
    {
        $this->id = $id;
        $this->title = $title;
        $this->event_date = $event_date;
        $this->location = $location;
        $this->description = $description;
    }
    // Takes a row from the the sql stament to turn them into an event object
    public static function fromRow($row): Event{
        
    $event = new Event(
        $row['id'],
        $row['title'],
        new DateTime($row['event_date']),
        $row['location'],
        $row['description']
    );
    return $event;
    }
}