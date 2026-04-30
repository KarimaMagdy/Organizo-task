<?php

require "connection.php";

$user_id = 1;
$stmt = $connection->prepare("
    SELECT 
        project.name AS project_name,
        task.name    AS task_name
    FROM project
    JOIN task ON project.id = task.project_id
    WHERE project.user_id = :user_id
    ORDER BY project.id
");

$stmt->execute([':user_id' => $user_id]);
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
$currentProject = "";
foreach ($rows as $row) {

    if ($currentProject != $row['project_name']) {
        $currentProject = $row['project_name'];
        echo "Project: " . $currentProject . "<br>";
    }
    echo "Task: " . $row['task_name'] . "<br>";
}

?>