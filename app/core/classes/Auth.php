<?php
final class Auth
{

    public static function signup(
        mysqli $conn,
        string $username,
        string $password
    ): bool|string {

        $username = trim($username);

        // Username validation
        $usernameLength = mb_strlen($username);

        if ($usernameLength < 3 || $usernameLength > 50) {
            return 'نام کاربری باید بین ۳ تا ۵۰ کاراکتر باشد.';
        }

        // Password validation
        if (mb_strlen($password) < 12) {
            return 'رمز عبور باید حداقل ۱۲ کاراکتر باشد.';
        }

        if (strlen($password) > 1024) {
            return 'رمز عبور بیش از حد طولانی است.';
        }

        try {

            // Check duplicate username
            $sql = "SELECT username FROM users WHERE username = ? LIMIT 1";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("s", $username);
            $stmt->execute();

            $result = $stmt->get_result();

            if ($result->num_rows > 0) {
                $stmt->close();
                return 'این نام کاربری قبلاً ثبت شده است.';
            }

            $stmt->close();

            // Password hashing
            $algorithm = defined('PASSWORD_ARGON2ID')
                ? PASSWORD_ARGON2ID
                : PASSWORD_DEFAULT;

            $hashedPassword = password_hash(
                $password,
                $algorithm
            );

            if ($hashedPassword === false) {
                throw new RuntimeException('Password hashing failed.');
            }

            // Insert user
            $sql = "INSERT INTO users (username, password) VALUES (?, ?)";

            $stmt = $conn->prepare($sql);
            $stmt->bind_param("ss", $username, $hashedPassword);

            $stmt->execute();
            $stmt->close();

            return true;

        } catch (mysqli_sql_exception $e) {

            // Duplicate username (including concurrent requests)
            if ((int) $e->getCode() === 1062) {
                return 'این نام کاربری قبلاً ثبت شده است.';
            }

            throw $e;
        }
    }


    public static function signIn(
        mysqli $conn,
        string $username,
        string $password
    ): bool {

        $sql = "SELECT id, username, password FROM users WHERE username = ? LIMIT 1";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        $stmt->close();

        if (!$user) {
            return false;
        }

        if (!password_verify($password, $user['password'])) {
            return false;
        }

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['is_logged_in'] = true;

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