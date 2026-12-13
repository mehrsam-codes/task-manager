<?php
final class Auth
{
    public static function signUp($conn, $username, $password)
    {
        $sql = "INSERT INTO users (username, password) VALUES (?, ?)";

        if (strlen($password) >= 8) {

            $stmt = $conn->prepare($sql);

            if (!$stmt) {
                return false;
            }

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt->bind_param("ss", $username, $hashedPassword);

            return $stmt->execute();

        } else {
            return "رمز عبور باید حداقل 8 کاراکتر باشد";
        }

    }
    public static function signIn($conn, $username, $password)
    {
        $sql = "SELECT id, username, password FROM users WHERE username = ?";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if (!$user) {
            return false;
        }

        if (!password_verify($password, $user['password'])) {
            return false;
        }

        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];

        return true;
    }
    public static function logout($conn){
        session_destroy();
    }
    public static function isLoggedIn()
    {
        return isset($_SESSION['user_id']);
    }


}