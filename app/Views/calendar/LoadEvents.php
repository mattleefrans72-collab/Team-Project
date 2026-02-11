<?php
header('Content-Type: application/json');

$servername = "localhost";
$username   = "phpmyadmin";
$password   = "Password123";
$dbname     = "TeamProject";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    echo json_encode(["success" => false, "message" => "Connection failed"]);
    exit;
}

$sql = "SELECT EventID, date, time, title, description, url, location, tags, color
        FROM Events
        ORDER BY date, time";

$result = $conn->query($sql);

if (!$result) {
    echo json_encode(["success" => false, "message" => "Query failed"]);
    $conn->close();
    exit;
}

$events = [];

while ($r = $result->fetch_assoc()) {
    $dateKey = $r["date"];

    if (!isset($events[$dateKey])) {
        $events[$dateKey] = [];
    }

    $events[$dateKey][] = [
        "id" => (int)$r["id"],
        "title" => $r["title"],
        "time" => isset($r["time"]) ? substr($r["time"], 0, 5) : "",
        "description" => $r["description"],
        "url" => $r["url"],
        "location" => $r["location"],
        "tags" => $r["tags"],
        "color" => $r["color"] ?: "#000000"
    ];
}

echo json_encode($events);

$conn->close();
?>