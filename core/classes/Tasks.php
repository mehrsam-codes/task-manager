<?php
final  class Tasks
{
    public static  function getTasks($conn, $user_id)
    {
        $sql = "SELECT * FROM tasks WHERE user_id = ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "i", $user_id);

        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);

        return $result;
    }
    public static function createTask($conn, $user_id, $body)
    {
        $sql = "INSERT INTO tasks (user_id, body) VALUES (?, ?)";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "is", $user_id, $body);

        return mysqli_stmt_execute($stmt);
    }
    public static function deleteTask($conn, $task_id, $user_id)
    {
        $sql = "DELETE FROM tasks WHERE id = ? AND user_id = ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "ii", $task_id, $user_id);

        return mysqli_stmt_execute($stmt);
    }
    public static function updateTask($conn, $task_id, $user_id, $body)
    {
        $sql = "UPDATE tasks SET body = ? WHERE id = ? AND user_id = ?";

        $stmt = mysqli_prepare($conn, $sql);

        mysqli_stmt_bind_param($stmt, "sii", $body, $task_id, $user_id);

        return mysqli_stmt_execute($stmt);
    }


    public static function complete_task($conn, $task_id, $user_id)
    {
        $status = 1;

        $sql = 'UPDATE tasks
            SET status = ?
            WHERE id = ?
            AND user_id = ?
            AND status != 1';

        $stmt = mysqli_prepare($conn, $sql);

        if (!$stmt) {
            return false;
        }

        mysqli_stmt_bind_param(
            $stmt,
            'iii',
            $status,
            $task_id,
            $user_id
        );

        $result = mysqli_stmt_execute($stmt);

        $affectedRows = mysqli_stmt_affected_rows($stmt);

        mysqli_stmt_close($stmt);

        return $result && $affectedRows === 1;
    }


}