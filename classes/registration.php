<?php
class Registration
{
    public int $id;
    public int $event_id;
    public string $name;
    public string $email;
    public DateTime $registered_at;

    public function __construct(int $id, int $event_id, string $name, string $email, DateTime $registered_at)
    {
        $this->id = $id;
        $this->event_id = $event_id;
        $this->name = $name;
        $this->email = $email;
        $this->registered_at = $registered_at;
    }

    public static function fromRow(array $row): Registration
    {
        return new Registration(
            $row['id'],
            $row['event_id'],
            $row['name'],
            $row['email'],
            new DateTime($row['registered_at'])
        );
    }
}