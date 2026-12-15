<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;

class AuthController extends Controller
{
    public function loginForm(): void
    {
        if (auth_check()) {
            $this->redirect(role_home(auth_role() ?? 'admin'));
        }

        $this->view('auth.login', [
            'title'  => 'Masuk',
            'action' => 'login',
        ], 'layouts.auth');
    }

    public function login(): void
    {
        $identifier = trim((string) ($_POST['identifier'] ?? ''));
        $password = (string) ($_POST['password'] ?? '');

        $errors = $this->validate(
            ['identifier' => $identifier, 'password' => $password],
            [
                'identifier' => 'required',
                'password'   => 'required',
            ]
        );

        if ($errors !== []) {
            flash('errors', $errors);
            flash('old', ['identifier' => $identifier]);
            $this->redirect('login');
        }

        $this->attempt($identifier, $password);
    }

    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();

        header('Location: ' . url('login'));
        exit;
    }

    private function attempt(string $identifier, string $password): void
    {
        $user = User::findByIdentifier($identifier);

        if ($user === null) {
            $this->failUnknownIdentifier($identifier);
        }

        if (!password_verify($password, (string) $user['password'])) {
            // Admin tidak diberi petunjuk apakah email atau password-nya yang salah.
            if (($user['role'] ?? null) !== 'admin') {
                flash('errors', ['password' => 'Password salah']);
            }

            flash('old', ['identifier' => $identifier]);
            $this->redirect('login');
        }

        $userRole = (string) ($user['role'] ?? 'admin');

        if ($userRole === 'guru' && empty($user['kode_guru'])) {
            flash('errors', ['password' => 'Akun guru ini belum terhubung ke data guru. Hubungi administrator.']);
            flash('old', ['identifier' => $identifier]);
            $this->redirect('login');
        }

        if ($userRole === 'siswa' && empty($user['nis'])) {
            flash('errors', ['password' => 'Akun siswa ini belum terhubung ke data siswa. Hubungi administrator.']);
            flash('old', ['identifier' => $identifier]);
            $this->redirect('login');
        }

        session_regenerate_id(true);

        $_SESSION['auth'] = [
            'id'        => (int) $user['id'],
            'name'      => $user['name'],
            'email'     => $user['email'],
            'role'      => $userRole,
            'login_identifier' => $userRole === 'guru'
                ? substr($identifier, 0, 8)
                : ($userRole === 'siswa' ? $user['nis'] : $user['email']),
            'kode_guru' => $user['kode_guru'] ?? null,
            'nis'       => $user['nis'] ?? null,
        ];

        $this->redirect(role_home($userRole));
    }

    private function failUnknownIdentifier(string $identifier): never
    {
        // Email hanya merupakan identitas admin. Kegagalan admin tetap generik
        // dengan tidak menampilkan informasi apa pun pada halaman login.
        if (filter_var($identifier, FILTER_VALIDATE_EMAIL)) {
            flash('old', ['identifier' => $identifier]);
            $this->redirect('login');
        }

        $message = User::isValidGuruSiswaIdentifier($identifier)
            ? 'NIP/NIS tidak terdaftar'
            : 'NIP/NIS salah';

        flash('errors', ['identifier' => $message]);
        flash('old', ['identifier' => $identifier]);
        $this->redirect('login');
    }
}
