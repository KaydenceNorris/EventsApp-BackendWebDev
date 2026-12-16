<?php
// Grabbing the config file
 $config = require __DIR__. '/../../../config/db-config.php';

try {
    // Trying to create a new pdo from the info in the config file
  $db = new PDO("mysql:host=$config[host];dbname=event_planner", $config["user"], $config["password"]);
} catch(PDOException $e) {
    // Fail message
  echo "Connection failed: " . $e->getMessage();
}