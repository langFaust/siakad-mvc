<?php

declare(strict_types=1);

class PasswordController extends Controller
{
    public function __construct()
    {
        $this->requireLogin();
    }

    public function edit(): void
    {
        $this->view('profil.password', [
            'title' => 'Ubah Password',
        ]);
    }

    public function update(): void
    {
        $user = auth_user();
        $current = (string) ($_POST['password_lama'] ?? '');
        $new = (string) ($_POST['password_baru'] ?? '');
        $confirmation = (string) ($_POST['password_baru_confirmation'] ?? '');
        $errors = [];

        $account = User::find((int) ($user['id'] ?? 0));
        if ($account === null || !password_verify($current, (string) $account['password'])) {
            $errors['password_lama'] = 'Password lama tidak benar.';
        }

        if (strlen($new) < 8) {
            $errors['password_baru'] = 'Password baru minimal 8 karakter.';
        }

        if ($new !== $confirmation) {
            $errors['password_baru_confirmation'] = 'Konfirmasi password baru tidak cocok.';
        }

        if ($errors !== []) {
            flash('errors', $errors);
            $this->redirect('profil/password');
        }

        User::updatePasswordForUser((int) $user['id'], $new);
        flash('success', 'Password berhasil diubah.');
        $this->redirect('profil/password');
    }
}
