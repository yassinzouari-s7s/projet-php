<?php
declare(strict_types=1);

final class UserController extends Controller
{
    public function loginForm(): void { $this->view('users/login'); }

    public function registerForm(): void { $this->view('users/register'); }

    public function login(): void
    {
        $email = post('email');
        if (LoginAttempt::isBlocked($email)) {
            flash('Trop de tentatives. Réessayez dans 15 minutes.', 'danger');
            redirect('login');
        }
        $user = User::findByEmail($email);
        if (!$user || !password_verify((string) ($_POST['password'] ?? ''), $user['password'])) {
            LoginAttempt::record($email);
            flash('E-mail ou mot de passe incorrect.', 'danger');
            redirect('login');
        }
        LoginAttempt::clear($email);
        $this->connect($user);
    }

    public function register(): void
    {
        $name = post('name');
        $email = post('email');
        $password = (string) ($_POST['password'] ?? '');
        $error = match (true) {
            $name === '' || mb_strlen($name) > 100      => 'Nom obligatoire (100 caractères max).',
            !filter_var($email, FILTER_VALIDATE_EMAIL)  => 'Adresse e-mail invalide.',
            strlen($password) < 8                       => 'Mot de passe : 8 caractères minimum.',
            User::findByEmail($email) !== null          => 'Cet e-mail est déjà utilisé.',
            default                                     => null,
        };
        if ($error) {
            flash($error, 'danger');
            redirect('register');
        }
        $id = User::create($name, $email, $password);
        $this->connect(['id' => $id, 'name' => $name, 'email' => $email, 'role' => 'client']);
    }

    public function logout(): void
    {
        $_SESSION = [];
        session_regenerate_id(true);
        redirect('');
    }

    public function apiCheckEmail(): void
    {
        $email = is_string($_GET['email'] ?? null) ? trim($_GET['email']) : '';
        $this->json(['available' => User::findByEmail($email) === null]);
    }

    private function connect(array $user): never
    {
        session_regenerate_id(true); // contre la fixation de session
        unset($user['password']);
        $_SESSION['user'] = $user;
        flash('Bienvenue ' . $user['name'] . ' !');
        redirect($user['role'] === 'admin' ? 'admin' : '');
    }
}
