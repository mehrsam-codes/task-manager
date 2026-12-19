<?php
class LoginController
{
    public function login()
    {
        // first session_start()
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            Url::redirect('/login.php');
            exit;
        }

        if (!empty($_SESSION['is_logged_in'])) {
            Url::redirect('/');
            exit;
        }

        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            $_SESSION['login_error'] = 'لطفاً تمام فیلدها را تکمیل کنید.';
            Url::redirect('/pages/login.php');
            exit;
        }

        try {

            $db = DB::db_connection(
                getenv('DB_DATABASE'),
                getenv('DB_USERNAME'),
                getenv('DB_PASSWORD'),
                getenv('DB_ROOT_PASSWORD')
            );

            $login = Auth::signIn($db, $username, $password);

            if ($login === true) {
                Url::redirect('/index.php');
                exit;
            }

            $_SESSION['login_error'] = 'نام کاربری یا رمز عبور اشتباه است.';

            Url::redirect('/pages/login.php');
            exit;
        } catch (Throwable $e) {

            error_log($e->getMessage());

            $_SESSION['login_error'] = 'خطایی رخ داد. لطفاً دوباره تلاش کنید.';

            Url::redirect('/pages/login.php');
            exit;
        }
    }
    public function showLogin()
    {
        if (!empty($_SESSION['is_logged_in'])) {
            Url::redirect('/index.php');
            exit;
        }

        $error = $_SESSION['login_error'] ?? null;
        $success = $_SESSION['signup_success'] ?? null;

        unset($_SESSION['login_error']);
        unset($_SESSION['signup_success']);

        require_once __DIR__ . '/../../../views/pages/auth/login.php';
    }
}
