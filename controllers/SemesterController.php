<?php

declare(strict_types=1);

class SemesterController extends Controller
{
    public function __construct()
    {
        $this->requireRole(['admin']);
    }

    public function index(): void
    {
        $keyword = trim((string) ($_GET['q'] ?? ''));
        $paginator = Semester::search($keyword, page_number());

        $this->view('semester.index', [
            'title'     => 'Data Semester',
            'items'     => $paginator->items,
            'paginator' => $paginator,
            'q'         => $keyword,
        ]);
    }

    public function create(): void
    {
        $this->view('semester.form', [
            'title'  => 'Tambah Semester',
            'item'   => null,
            'action' => url('semester'),
        ]);
    }

    public function store(): void
    {
        $data = $this->formData();
        $errors = $this->validate($data, $this->rules());

        if ($errors !== []) {
            flash('errors', $errors);
            flash('old', $data);
            $this->redirect('semester/create');
        }

        Semester::create($data);
        flash('success', 'Data semester berhasil ditambahkan.');
        $this->redirect('semester');
    }

    public function edit(string $kode): void
    {
        $item = Semester::find($kode);

        if ($item === null) {
            $this->notFound('Semester tidak ditemukan.');
        }

        $this->view('semester.form', [
            'title'  => 'Edit Semester',
            'item'   => $item,
            'action' => url('semester/' . $kode),
        ]);
    }

    public function update(string $kode): void
    {
        $item = Semester::find($kode);

        if ($item === null) {
            $this->notFound('Semester tidak ditemukan.');
        }

        $data = $this->formData();
        $data['kode_semester'] = $kode;
        $errors = $this->validate($data, $this->rules(), $kode);

        if ($errors !== []) {
            flash('errors', $errors);
            flash('old', $data);
            $this->redirect('semester/' . $kode . '/edit');
        }

        Semester::update($kode, $data);
        flash('success', 'Data semester berhasil diperbarui.');
        $this->redirect('semester');
    }

    public function destroy(string $kode): void
    {
        if (Semester::find($kode) === null) {
            $this->notFound('Semester tidak ditemukan.');
        }

        try {
            Semester::delete($kode);
            flash('success', 'Data semester berhasil dihapus.');
        } catch (\PDOException $exception) {
            flash('error', 'Semester tidak bisa dihapus karena masih dipakai data lain.');
        }

        $this->redirect('semester');
    }

    private function formData(): array
    {
        return [
            'kode_semester' => trim((string) ($_POST['kode_semester'] ?? '')),
            'nama_semester' => trim((string) ($_POST['nama_semester'] ?? '')),
        ];
    }

    private function rules(): array
    {
        return [
            'kode_semester' => 'required|max:20|unique:semester,kode_semester,kode_semester',
            'nama_semester' => 'required|max:255|unique:semester,nama_semester,kode_semester',
        ];
    }
}
