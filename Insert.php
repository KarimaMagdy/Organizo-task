
<?php

require "connection.php";

try {
    if (isset($_POST['project_name']) && !isset($_POST['task_name'])) {

        $project_name = $_POST['project_name'];
        $user_id = 1;

        if (empty($project_name)) {
            echo "Project name is required";
            exit();
        }

        $stmt = $connection->prepare("
            INSERT INTO project (name, user_id)
            VALUES (:name, :user_id)
        ");

        $stmt->execute([
            ':name' => $project_name,
            ':user_id' => $user_id
        ]);
        echo "Project inserted successfully";
    }

    elseif (isset($_POST['task_name'])) {
        $task_name   = $_POST['task_name'];
        $description = $_POST['description'];
        $start_date  = $_POST['start_date'];
        $end_date    = $_POST['end_date'];
        $priority    = $_POST['priority'];
        $category    = $_POST['category'];
        $statu       = $_POST['statu'] ?? "pending";
        $project_id  = $_POST['project_id'];
        $archived    = 0;

        if (
            empty($task_name) ||
            empty($start_date) ||
            empty($end_date) ||
            empty($project_id)
        ) {
            echo "Missing required fields";
            exit();
        }
        $check = $connection->prepare("
            SELECT id FROM project WHERE id = :id
        ");
        $check->execute([
            ':id' => $project_id
        ]);
        if ($check->rowCount() == 0) {
            echo "Project ID not found";
            exit();
        }
        $stmt = $connection->prepare("
            INSERT INTO task
            (name, description, start_date, end_date, priority, category, statu, archived, project_id)
            VALUES
            (:name, :description, :start_date, :end_date, :priority, :category, :statu, :archived, :project_id)
        ");

        $stmt->execute([
            ':name'        => $task_name,
            ':description' => $description,
            ':start_date'  => $start_date,
            ':end_date'    => $end_date,
            ':priority'    => $priority,
            ':category'    => $category,
            ':statu'       => $statu,
            ':archived'    => $archived,
            ':project_id'  => $project_id
        ]);

        echo "Task inserted successfully";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}

?>


