<?php

declare(strict_types=1);

class GuruController extends Controller
{
    public function __construct()
    {
        $this->requireRole(['admin']);
    }

    public function index(): void
    {
        $keyword = trim((string) ($_GET['q'] ?? ''));
        $paginator = Guru::search($keyword, page_number());

        $this->view('guru.index', [
            'title'     => 'Data Guru',
            'items'     => $paginator->items,
            'paginator' => $paginator,
            'q'         => $keyword,
        ]);
    }

    public function create(): void
    {
        $this->view('guru.form', [
            'title'  => 'Tambah Guru',
            'item'   => null,
            'action' => url('guru'),
        ]);
    }

    public function store(): void
    {
        $data = $this->formData();
        $errors = $this->validate($data, $this->rules());
        if (!$this->isValidDate($data['tanggal_lahir'])) {
            $errors['tanggal_lahir'] = 'Tanggal lahir tidak valid.';
        }

        if ($errors !== []) {
            flash('errors', $errors);
            flash('old', $data);
            $this->redirect('guru/create');
        }

        try {
            Database::beginTransaction();
            Guru::create($data);
            User::createForGuru($data);
            Database::commit();
        } catch (\Throwable $exception) {
            if (Database::connection()->inTransaction()) {
                Database::rollBack();
            }
            flash('error', 'Data guru dan akun login gagal dibuat. Tidak ada data yang disimpan.');
            flash('old', $data);
            $this->redirect('guru/create');
        }

        flash('success', 'Data guru berhasil ditambahkan.');
        $this->redirect('guru');
    }

    public function edit(string $kode): void
    {
        $item = Guru::find($kode);

        if ($item === null) {
            $this->notFound('Guru tidak ditemukan.');
        }

        $this->view('guru.form', [
            'title'  => 'Edit Guru',
            'item'   => $item,
            'action' => url('guru/' . $kode),
        ]);
    }

    public function update(string $kode): void
    {
        $item = Guru::find($kode);

        if ($item === null) {
            $this->notFound('Guru tidak ditemukan.');
        }

        $data = $this->formData();
        $errors = $this->validate($data, $this->rules(), $kode);
        if (!$this->isValidDate($data['tanggal_lahir'])) {
            $errors['tanggal_lahir'] = 'Tanggal lahir tidak valid.';
        }

        if ($errors !== []) {
            flash('errors', $errors);
            flash('old', $data);
            $this->redirect('guru/' . $kode . '/edit');
        }

        try {
            Database::beginTransaction();
            Guru::update($kode, $data);
            User::syncGuru($kode, $data['nama_guru']);
            Database::commit();
        } catch (\Throwable $exception) {
            if (Database::connection()->inTransaction()) {
                Database::rollBack();
            }
            flash('error', 'Data guru gagal diperbarui.');
            flash('old', $data);
            $this->redirect('guru/' . $kode . '/edit');
        }

        flash('success', 'Data guru berhasil diperbarui.');
        $this->redirect('guru');
    }

    public function destroy(string $kode): void
    {
        if (Guru::find($kode) === null) {
            $this->notFound('Guru tidak ditemukan.');
        }

        try {
            Guru::delete($kode);
            flash('success', 'Data guru berhasil dihapus.');
        } catch (\PDOException $exception) {
            flash('error', 'Guru tidak bisa dihapus karena masih dipakai data lain.');
        }

        $this->redirect('guru');
    }

    private function formData(): array
    {
        return [
            'kode_guru'     => trim((string) ($_POST['kode_guru'] ?? '')),
            'nama_guru'     => trim((string) ($_POST['nama_guru'] ?? '')),
            'nip'           => trim((string) ($_POST['nip'] ?? '')),
            'jenis_kelamin' => trim((string) ($_POST['jenis_kelamin'] ?? '')),
            'tanggal_lahir' => trim((string) ($_POST['tanggal_lahir'] ?? '')),
        ];
    }

    private function rules(): array
    {
        return [
            'kode_guru'     => 'required|max:20|unique:guru,kode_guru,kode_guru',
            'nama_guru'     => 'required|max:255',
            'nip'           => 'required|max:255|unique:guru,nip,kode_guru',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tanggal_lahir' => 'required|date',
        ];
    }

    private function isValidDate(string $date): bool
    {
        if (!preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $matches)) {
            return false;
        }

        return checkdate((int) $matches[2], (int) $matches[3], (int) $matches[1]);
    }
}
