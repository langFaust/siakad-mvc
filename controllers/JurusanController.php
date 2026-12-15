<?php

declare(strict_types=1);

class JurusanController extends Controller
{
    public function __construct()
    {
        $this->requireRole(['admin']);
    }

    public function index(): void
    {
        $keyword = trim((string) ($_GET['q'] ?? ''));
        $paginator = Jurusan::search($keyword, page_number());

        $this->view('jurusan.index', [
            'title'     => 'Data Jurusan',
            'items'     => $paginator->items,
            'paginator' => $paginator,
            'q'         => $keyword,
        ]);
    }

    public function create(): void
    {
        $this->view('jurusan.form', [
            'title'  => 'Tambah Jurusan',
            'item'   => null,
            'action' => url('jurusan'),
        ]);
    }

    public function store(): void
    {
        $data = $this->formData();
        $errors = $this->validate($data, $this->rules());

        if ($errors !== []) {
            flash('errors', $errors);
            flash('old', $data);
            $this->redirect('jurusan/create');
        }

        Jurusan::create($data);
        flash('success', 'Data jurusan berhasil ditambahkan.');
        $this->redirect('jurusan');
    }

    public function edit(string $kode): void
    {
        $item = Jurusan::find($kode);

        if ($item === null) {
            $this->notFound('Jurusan tidak ditemukan.');
        }

        $this->view('jurusan.form', [
            'title'  => 'Edit Jurusan',
            'item'   => $item,
            'action' => url('jurusan/' . $kode),
        ]);
    }

    public function update(string $kode): void
    {
        $item = Jurusan::find($kode);

        if ($item === null) {
            $this->notFound('Jurusan tidak ditemukan.');
        }

        $data = $this->formData();
        $data['kode_jurusan'] = $kode;
        $errors = $this->validate($data, $this->rules(), $kode);

        if ($errors !== []) {
            flash('errors', $errors);
            flash('old', $data);
            $this->redirect('jurusan/' . $kode . '/edit');
        }

        Jurusan::update($kode, $data);
        flash('success', 'Data jurusan berhasil diperbarui.');
        $this->redirect('jurusan');
    }

    public function destroy(string $kode): void
    {
        if (Jurusan::find($kode) === null) {
            $this->notFound('Jurusan tidak ditemukan.');
        }

        try {
            Jurusan::delete($kode);
            flash('success', 'Data jurusan berhasil dihapus.');
        } catch (\PDOException $exception) {
            flash('error', 'Jurusan tidak bisa dihapus karena masih dipakai data lain.');
        }

        $this->redirect('jurusan');
    }

    private function formData(): array
    {
        return [
            'kode_jurusan' => trim((string) ($_POST['kode_jurusan'] ?? '')),
            'nama_jurusan' => trim((string) ($_POST['nama_jurusan'] ?? '')),
        ];
    }

    private function rules(): array
    {
        return [
            'kode_jurusan' => 'required|max:20|unique:jurusan,kode_jurusan,kode_jurusan',
            'nama_jurusan' => 'required|max:255|unique:jurusan,nama_jurusan,kode_jurusan',
        ];
    }
}
