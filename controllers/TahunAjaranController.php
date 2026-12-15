<?php

declare(strict_types=1);

class TahunAjaranController extends Controller
{
    public function __construct()
    {
        $this->requireRole(['admin']);
    }

    public function index(): void
    {
        $keyword = trim((string) ($_GET['q'] ?? ''));
        $paginator = TahunAjaran::search($keyword, page_number());

        $this->view('tahun-ajaran.index', [
            'title'     => 'Data Tahun Ajaran',
            'items'     => $paginator->items,
            'paginator' => $paginator,
            'q'         => $keyword,
        ]);
    }

    public function create(): void
    {
        $this->view('tahun-ajaran.form', [
            'title'  => 'Tambah Tahun Ajaran',
            'item'   => null,
            'action' => url('tahun-ajaran'),
        ]);
    }

    public function store(): void
    {
        $data = $this->formData();
        $errors = $this->validate($data, $this->rules());

        if ($errors !== []) {
            flash('errors', $errors);
            flash('old', $data);
            $this->redirect('tahun-ajaran/create');
        }

        TahunAjaran::create($data);
        flash('success', 'Data tahun ajaran berhasil ditambahkan.');
        $this->redirect('tahun-ajaran');
    }

    public function edit(string $kode): void
    {
        $item = TahunAjaran::find($kode);

        if ($item === null) {
            $this->notFound('Tahun ajaran tidak ditemukan.');
        }

        $this->view('tahun-ajaran.form', [
            'title'  => 'Edit Tahun Ajaran',
            'item'   => $item,
            'action' => url('tahun-ajaran/' . $kode),
        ]);
    }

    public function update(string $kode): void
    {
        $item = TahunAjaran::find($kode);

        if ($item === null) {
            $this->notFound('Tahun ajaran tidak ditemukan.');
        }

        $data = $this->formData();
        $data['kode_tahun_ajaran'] = $kode;
        $errors = $this->validate($data, $this->rules(), $kode);

        if ($errors !== []) {
            flash('errors', $errors);
            flash('old', $data);
            $this->redirect('tahun-ajaran/' . $kode . '/edit');
        }

        TahunAjaran::update($kode, $data);
        flash('success', 'Data tahun ajaran berhasil diperbarui.');
        $this->redirect('tahun-ajaran');
    }

    public function destroy(string $kode): void
    {
        if (TahunAjaran::find($kode) === null) {
            $this->notFound('Tahun ajaran tidak ditemukan.');
        }

        try {
            TahunAjaran::delete($kode);
            flash('success', 'Data tahun ajaran berhasil dihapus.');
        } catch (\PDOException $exception) {
            flash('error', 'Tahun ajaran tidak bisa dihapus karena masih dipakai data lain.');
        }

        $this->redirect('tahun-ajaran');
    }

    private function formData(): array
    {
        return [
            'kode_tahun_ajaran' => trim((string) ($_POST['kode_tahun_ajaran'] ?? '')),
            'tahun_mulai'       => trim((string) ($_POST['tahun_mulai'] ?? '')),
            'tahun_selesai'     => trim((string) ($_POST['tahun_selesai'] ?? '')),
        ];
    }

    private function rules(): array
    {
        return [
            'kode_tahun_ajaran' => 'required|max:20|unique:tahun_ajaran,kode_tahun_ajaran,kode_tahun_ajaran',
            'tahun_mulai'       => 'required|max:4',
            'tahun_selesai'     => 'required|max:4',
        ];
    }
}
