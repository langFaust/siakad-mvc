<?php

declare(strict_types=1);

class MataPelajaranController extends Controller
{
    public function __construct()
    {
        $this->requireRole(['admin']);
    }

    public function index(): void
    {
        $keyword = trim((string) ($_GET['q'] ?? ''));
        $paginator = MataPelajaran::search($keyword, page_number());

        $this->view('mata-pelajaran.index', [
            'title'     => 'Mata Pelajaran',
            'items'     => $paginator->items,
            'paginator' => $paginator,
            'q'         => $keyword,
        ]);
    }

    public function create(): void
    {
        $this->view('mata-pelajaran.form', [
            'title'  => 'Tambah Mata Pelajaran',
            'item'   => null,
            'action' => url('mata-pelajaran'),
        ]);
    }

    public function store(): void
    {
        $data = $this->formData();
        $errors = $this->validate($data, $this->rules());

        if ($errors !== []) {
            flash('errors', $errors);
            flash('old', $data);
            $this->redirect('mata-pelajaran/create');
        }

        MataPelajaran::create($data);
        flash('success', 'Mata pelajaran berhasil ditambahkan.');
        $this->redirect('mata-pelajaran');
    }

    public function edit(string $kode): void
    {
        $item = MataPelajaran::find($kode);

        if ($item === null) {
            $this->notFound('Mata pelajaran tidak ditemukan.');
        }

        $this->view('mata-pelajaran.form', [
            'title'  => 'Edit Mata Pelajaran',
            'item'   => $item,
            'action' => url('mata-pelajaran/' . $kode),
        ]);
    }

    public function update(string $kode): void
    {
        $item = MataPelajaran::find($kode);

        if ($item === null) {
            $this->notFound('Mata pelajaran tidak ditemukan.');
        }

        $data = $this->formData();
        $data['kode_mapel'] = $kode;
        $errors = $this->validate($data, $this->rules(), $kode);

        if ($errors !== []) {
            flash('errors', $errors);
            flash('old', $data);
            $this->redirect('mata-pelajaran/' . $kode . '/edit');
        }

        MataPelajaran::update($kode, $data);
        flash('success', 'Mata pelajaran berhasil diperbarui.');
        $this->redirect('mata-pelajaran');
    }

    public function destroy(string $kode): void
    {
        if (MataPelajaran::find($kode) === null) {
            $this->notFound('Mata pelajaran tidak ditemukan.');
        }

        try {
            MataPelajaran::delete($kode);
            flash('success', 'Mata pelajaran berhasil dihapus.');
        } catch (\PDOException $exception) {
            flash('error', 'Mata pelajaran tidak bisa dihapus karena masih dipakai data lain.');
        }

        $this->redirect('mata-pelajaran');
    }

    private function formData(): array
    {
        return [
            'kode_mapel'  => trim((string) ($_POST['kode_mapel'] ?? '')),
            'nama_mapel'  => trim((string) ($_POST['nama_mapel'] ?? '')),
        ];
    }

    private function rules(): array
    {
        return [
            'kode_mapel'  => 'required|max:20|unique:mata_pelajaran,kode_mapel,kode_mapel',
            'nama_mapel'  => 'required|max:255|unique:mata_pelajaran,nama_mapel,kode_mapel',
        ];
    }
}
