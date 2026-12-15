<?php

declare(strict_types=1);

class PengaturanNilaiController extends Controller
{
    public function __construct()
    {
        $this->requireRole(['admin']);
    }

    public function index(): void
    {
        $this->view('pengaturan.nilai', [
            'title' => 'Bobot Penilaian',
            'bobot' => PengaturanNilai::current(),
        ]);
    }

    public function update(): void
    {
        $data = [
            'tugas' => trim((string) ($_POST['bobot_tugas'] ?? '')),
            'uts'   => trim((string) ($_POST['bobot_uts'] ?? '')),
            'uas'   => trim((string) ($_POST['bobot_uas'] ?? '')),
        ];
        $errors = [];

        foreach ($data as $key => $value) {
            if ($value === '' || !is_numeric($value) || (float) $value < 0 || (float) $value > 100) {
                $errors[$key] = 'Bobot harus berupa angka antara 0 sampai 100.';
            }
        }

        if ($errors === [] && round((float) $data['tugas'] + (float) $data['uts'] + (float) $data['uas'], 2) !== 100.0) {
            $errors['bobot'] = 'Jumlah seluruh bobot harus tepat 100%.';
        }

        if ($errors !== []) {
            flash('errors', $errors);
            flash('old', $data);
            $this->redirect('pengaturan/nilai');
        }

        PengaturanNilai::update((float) $data['tugas'], (float) $data['uts'], (float) $data['uas']);
        flash('success', 'Bobot penilaian berhasil diperbarui.');
        $this->redirect('pengaturan/nilai');
    }
}
