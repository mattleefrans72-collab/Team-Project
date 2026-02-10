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

$dataRaw = file_get_contents("php://input");
if ($dataRaw === false || trim($dataRaw) === ""){
    echo json_encode(["success" => false, "message" => "No data received"]);
    mysqli_close($conn);
    exit;
}

$data = json_decode($dataRaw, true);
if (!is_array($data)){
    echo json_encode(["success" => false, "message" => "No data recieved"]);
    mysqli_close($conn);
    exit;
}

mysqli_begin_transaction($conn);

try{
    if (!mysqli_query($conn, "DELETE FROM Events")){
        throw new Exception("failed to clear table");
    }

    $insertSQL = "INSERT INTO EventDetails (date, time, title, description, url, location, tags, color)
                  VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $insertSQL);
    if (!$stmt){
        throw new Exception("Failed to prepare insert statement");
    }

    foreach ($data as $dataKey => $eventArray){
        if (!is_array($eventArray)) continue;

        foreach ($eventArray as $event){
            $title = trim($event["title"] ?? "");
            $time = trim($event["time"] ?? "");

            if ($dataKey === "" || $title === "" || $time === "") continue;

            $description = $event["description"] ?? null;
            $url = $event["url"] ?? null;
            $location = $event["location"] ?? null;
            $tags = $event["tags"] ?? null;
            $color = $event["color"] ?? "#000000";

            mysqli_stmt_bind_param(
                $stmt,
                "ssssssss",
                $dataKey,
                $time,
                $title,
                $description,
                $url,
                $location,
                $tags,
                $color
            );

            if (!mysqli_stmt_execute($stmt)){
                throw new Exception("Insert failed");
            }
        }
    }
    
    mysqli_stmt_close($stmt);
    mysqli_commit($conn);

    echo json_encode(["success" => true, "message" => "Events saved successfully"]);
} catch (Exception $e) {
    mysqli_rollback($conn);
    echo json_encode(["success" => false, "message" => "Failed to save events"]);

}
mysqli_close($conn);
?>