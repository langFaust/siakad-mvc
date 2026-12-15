<?php

declare(strict_types=1);


abstract class Controller
{

    protected function view(string $view, array $data = [], string $layout = 'layouts/app'): void
    {
        extract($data, EXTR_SKIP);

        $viewFile = ROOT_PATH . '/views/' . str_replace('.', '/', $view) . '.php';

        if (!is_file($viewFile)) {
            http_response_code(500);
            exit('View tidak ditemukan: ' . htmlspecialchars($view));
        }

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        $layoutFile = ROOT_PATH . '/views/' . str_replace('.', '/', $layout) . '.php';

        if (!is_file($layoutFile)) {
            http_response_code(500);
            exit('Layout tidak ditemukan: ' . htmlspecialchars($layout));
        }

        require $layoutFile;
    }

    protected function redirect(string $path): void
    {
        header('Location: ' . url($path));
        exit;
    }

    protected function back(): void
    {
        $referer = $_SERVER['HTTP_REFERER'] ?? url('dashboard');
        header('Location: ' . $referer);
        exit;
    }


    protected function requireLogin(): void
    {
        if (!auth_check()) {
            flash('error', 'Silakan login terlebih dahulu.');
            $this->redirect('login');
        }
    }


    protected function requireRole(array $roles): void
    {
        $user = auth_user();

        if ($user === null) {
            flash('error', 'Silakan login terlebih dahulu.');
            $this->redirect(role_login_path($roles[0] ?? 'admin'));
        }

        $role = (string) ($user['role'] ?? '');

        if (!in_array($role, $roles, true)) {
            flash('error', 'Anda tidak punya akses ke halaman tersebut.');
            $this->redirect(role_home($role));
        }
    }


    protected function forbidden(string $message = 'Anda tidak punya akses ke halaman ini.'): void
    {
        http_response_code(403);
        $title = 'Akses Ditolak';
        $detail = $message;

        require ROOT_PATH . '/views/errors/error.php';
        exit;
    }


    protected function validate(array $data, array $rules, string|int|null $ignoreId = null): array
    {
        $errors = [];

        foreach ($rules as $field => $ruleString) {
            $value = $data[$field] ?? null;
            $value = is_string($value) ? trim($value) : $value;
            $label = ucfirst(str_replace('_', ' ', $field));
            $isPresent = $value !== null && $value !== '';

            foreach (explode('|', $ruleString) as $rule) {
                [$name, $parameter] = array_pad(explode(':', $rule, 2), 2, null);

                if ($name === 'required' && !$isPresent) {
                    $errors[$field] = $label . ' wajib diisi.';
                    break;
                }

                if (!$isPresent) {
                    continue;
                }

                switch ($name) {
                    case 'max':
                        if (mb_strlen((string) $value) > (int) $parameter) {
                            $errors[$field] = $label . ' maksimal ' . (int) $parameter . ' karakter.';
                        }
                        break;

                    case 'min':
                        if (mb_strlen((string) $value) < (int) $parameter) {
                            $errors[$field] = $label . ' minimal ' . (int) $parameter . ' karakter.';
                        }
                        break;

                    case 'email':
                        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
                            $errors[$field] = 'Format email tidak valid.';
                        }
                        break;

                    case 'numeric':
                        if (!is_numeric($value)) {
                            $errors[$field] = $label . ' harus berupa angka.';
                        }
                        break;

                    case 'date':
                        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $value)) {
                            $errors[$field] = $label . ' harus berupa tanggal yang valid.';
                        }
                        break;

                    case 'time':
                        if (!preg_match('/^\d{2}:\d{2}(:\d{2})?$/', (string) $value)) {
                            $errors[$field] = $label . ' harus berupa jam yang valid.';
                        }
                        break;

                    case 'in':
                        $allowed = explode(',', (string) $parameter);
                        if (!in_array((string) $value, $allowed, true)) {
                            $errors[$field] = $label . ' tidak valid.';
                        }
                        break;

                    case 'unique':
                        [$table, $column, $keyColumn] = array_pad(explode(',', (string) $parameter), 3, null);
                        if ($table !== null && $column !== null) {
                            $keyColumn = $keyColumn ?: 'id';
                            $sql = 'SELECT COUNT(*) AS total FROM `' . $table . '` WHERE `' . $column . '` = ?';
                            $params = [$value];

                            if ($ignoreId !== null) {
                                $sql .= ' AND `' . $keyColumn . '` <> ?';
                                $params[] = $ignoreId;
                            }

                            $count = (int) (Database::fetch($sql, $params)['total'] ?? 0);
                            if ($count > 0) {
                                $errors[$field] = $label . ' sudah digunakan.';
                            }
                        }
                        break;

                    case 'exists':
                        [$table, $column] = array_pad(explode(',', (string) $parameter), 2, null);
                        if ($table !== null && $column !== null) {
                            $count = (int) (Database::fetch(
                                'SELECT COUNT(*) AS total FROM `' . $table . '` WHERE `' . $column . '` = ?',
                                [$value]
                            )['total'] ?? 0);

                            if ($count === 0) {
                                $errors[$field] = $label . ' yang dipilih tidak ditemukan.';
                            }
                        }
                        break;
                }

                if (isset($errors[$field])) {
                    break;
                }
            }
        }

        return $errors;
    }

    protected function notFound(string $message = 'Data tidak ditemukan.'): void
    {
        http_response_code(404);
        $title = 'Data Tidak Ditemukan';
        $detail = $message;

        require ROOT_PATH . '/views/errors/error.php';
        exit;
    }
}
