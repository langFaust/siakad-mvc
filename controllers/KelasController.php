<?php

declare(strict_types=1);

class KelasController extends Controller
{
    public function __construct()
    {
        $this->requireRole(['admin']);
    }

    public function index(): void
    {
        $keyword = trim((string) ($_GET['q'] ?? ''));
        $paginator = Kelas::search($keyword, page_number());

        $this->view('kelas.index', [
            'title'     => 'Data Kelas',
            'items'     => $paginator->items,
            'paginator' => $paginator,
            'q'         => $keyword,
        ]);
    }

    public function create(): void
    {
        $this->view('kelas.form', [
            'title'    => 'Tambah Kelas',
            'item'     => null,
            'action'   => url('kelas'),
            'jurusan'  => Jurusan::options(),
            'guru'     => Guru::options(),
        ]);
    }

    public function store(): void
    {
        $data = $this->formData();
        $errors = $this->validate($data, $this->rules());

        if ($errors !== []) {
            flash('errors', $errors);
            flash('old', $data);
            $this->redirect('kelas/create');
        }

        Kelas::create($data);
        flash('success', 'Data kelas berhasil ditambahkan.');
        $this->redirect('kelas');
    }

    public function edit(string $kode): void
    {
        $item = Kelas::find($kode);

        if ($item === null) {
            $this->notFound('Kelas tidak ditemukan.');
        }

        $this->view('kelas.form', [
            'title'   => 'Edit Kelas',
            'item'    => $item,
            'action'  => url('kelas/' . $kode),
            'jurusan' => Jurusan::options(),
            'guru'    => Guru::options(),
        ]);
    }

    public function update(string $kode): void
    {
        $item = Kelas::find($kode);

        if ($item === null) {
            $this->notFound('Kelas tidak ditemukan.');
        }

        $data = $this->formData();
        $data['kode_kelas'] = $kode;
        $errors = $this->validate($data, $this->rules(), $kode);

        if ($errors !== []) {
            flash('errors', $errors);
            flash('old', $data);
            $this->redirect('kelas/' . $kode . '/edit');
        }

        Kelas::update($kode, $data);
        flash('success', 'Data kelas berhasil diperbarui.');
        $this->redirect('kelas');
    }

    public function destroy(string $kode): void
    {
        if (Kelas::find($kode) === null) {
            $this->notFound('Kelas tidak ditemukan.');
        }

        try {
            Kelas::delete($kode);
            flash('success', 'Data kelas berhasil dihapus.');
        } catch (\PDOException $exception) {
            flash('error', 'Kelas tidak bisa dihapus karena masih dipakai data lain.');
        }

        $this->redirect('kelas');
    }

    private function formData(): array
    {
        return [
            'kode_kelas'   => trim((string) ($_POST['kode_kelas'] ?? '')),
            'nama_kelas'   => trim((string) ($_POST['nama_kelas'] ?? '')),
            'tingkat'      => trim((string) ($_POST['tingkat'] ?? '')),
            'kode_jurusan' => trim((string) ($_POST['kode_jurusan'] ?? '')),
            'kode_guru'    => trim((string) ($_POST['kode_guru'] ?? '')),
        ];
    }

    private function rules(): array
    {
        return [
            'kode_kelas'   => 'required|max:20|unique:kelas,kode_kelas,kode_kelas',
            'nama_kelas'   => 'required|max:255',
            'tingkat'      => 'required|max:50',
            'kode_jurusan' => 'required|exists:jurusan,kode_jurusan',
            'kode_guru'    => 'required|exists:guru,kode_guru',
        ];
    }
}
