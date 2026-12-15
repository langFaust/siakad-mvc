<?php

declare(strict_types=1);

class JadwalController extends Controller
{
    public function __construct()
    {
        $this->requireRole(['admin']);
    }

    public function index(): void
    {
        $keyword = trim((string) ($_GET['q'] ?? ''));
        $kodeTahunAjaran = trim((string) ($_GET['kode_tahun_ajaran'] ?? ''));
        $kodeKelas = trim((string) ($_GET['kode_kelas'] ?? ''));
        $items = Jadwal::search($keyword, 0, 0, $kodeTahunAjaran, $kodeKelas);
        $dayOrder = [
            'Senin' => 1,
            'Selasa' => 2,
            'Rabu' => 3,
            'Kamis' => 4,
            'Jumat' => 5,
        ];
        usort($items, static function (array $left, array $right) use ($dayOrder): int {
            $dayComparison = ($dayOrder[$left['hari'] ?? ''] ?? 99) <=> ($dayOrder[$right['hari'] ?? ''] ?? 99);

            if ($dayComparison !== 0) {
                return $dayComparison;
            }

            return strcmp((string) ($left['jam_masuk'] ?? ''), (string) ($right['jam_masuk'] ?? ''));
        });

        $this->view('jadwal.index', [
            'title'  => 'Jadwal Pelajaran',
            'items'  => $items,
            'total'  => count($items),
            'q'      => $keyword,
            'kodeTahunAjaran' => $kodeTahunAjaran,
            'kodeKelas'      => $kodeKelas,
            'tahunAjaran'    => TahunAjaran::options(),
            'kelas'          => Kelas::options(),
        ]);
    }

    public function create(): void
    {
        $this->view('jadwal.form', array_merge([
            'title'  => 'Tambah Jadwal',
            'item'   => null,
            'action' => url('jadwal'),
        ], $this->options()));
    }

    public function store(): void
    {
        $data = $this->formData();
        $errors = $this->validate($data, $this->rules());
        $errors = $this->checkTimeRange($data, $errors);
        $errors = $this->checkConflict($data, $errors);

        if ($errors !== []) {
            flash('errors', $errors);
            flash('old', $data);
            $this->redirect('jadwal/create');
        }

        Jadwal::create($data);
        flash('success', 'Jadwal berhasil ditambahkan.');
        $this->redirect('jadwal');
    }

    public function edit(string $id): void
    {
        $item = Jadwal::find((int) $id);

        if ($item === null) {
            $this->notFound('Jadwal tidak ditemukan.');
        }

        $this->view('jadwal.form', array_merge([
            'title'  => 'Edit Jadwal',
            'item'   => $item,
            'action' => url('jadwal/' . $id),
        ], $this->options()));
    }

    public function update(string $id): void
    {
        $item = Jadwal::find((int) $id);

        if ($item === null) {
            $this->notFound('Jadwal tidak ditemukan.');
        }

        $data = $this->formData();
        $errors = $this->validate($data, $this->rules(), (int) $id);
        $errors = $this->checkTimeRange($data, $errors);
        $errors = $this->checkConflict($data, $errors, (int) $id);

        if ($errors !== []) {
            flash('errors', $errors);
            flash('old', $data);
            $this->redirect('jadwal/' . $id . '/edit');
        }

        Jadwal::update((int) $id, $data);
        flash('success', 'Jadwal berhasil diperbarui.');
        $this->redirect('jadwal');
    }

    public function destroy(string $id): void
    {
        if (Jadwal::find((int) $id) === null) {
            $this->notFound('Jadwal tidak ditemukan.');
        }

        try {
            Jadwal::delete((int) $id);
            flash('success', 'Jadwal berhasil dihapus.');
        } catch (\PDOException $exception) {
            flash('error', 'Jadwal tidak bisa dihapus karena masih dipakai data lain.');
        }

        $this->redirect('jadwal');
    }

    private function formData(): array
    {
        return [
            'hari'              => trim((string) ($_POST['hari'] ?? '')),
            'kode_mapel'        => trim((string) ($_POST['kode_mapel'] ?? '')),
            'kode_guru'         => trim((string) ($_POST['kode_guru'] ?? '')),
            'kode_kelas'        => trim((string) ($_POST['kode_kelas'] ?? '')),
            'kode_tahun_ajaran' => trim((string) ($_POST['kode_tahun_ajaran'] ?? '')),
            'jam_masuk'         => trim((string) ($_POST['jam_masuk'] ?? '')),
            'jam_keluar'        => trim((string) ($_POST['jam_keluar'] ?? '')),
        ];
    }

    private function rules(): array
    {
        return [
            'hari'              => 'required|in:Senin,Selasa,Rabu,Kamis,Jumat',
            'kode_mapel'        => 'required|exists:mata_pelajaran,kode_mapel',
            'kode_guru'         => 'required|exists:guru,kode_guru',
            'kode_kelas'        => 'required|exists:kelas,kode_kelas',
            'kode_tahun_ajaran' => 'required|exists:tahun_ajaran,kode_tahun_ajaran',
            'jam_masuk'         => 'required|time',
            'jam_keluar'        => 'required|time',
        ];
    }

    private function checkConflict(array $data, array $errors, ?int $ignoreId = null): array
    {
        if ($errors !== [] || !$this->isCompleteForConflict($data)) {
            return $errors;
        }

        $conflict = Jadwal::hasConflict($data, $ignoreId);
        if ($conflict !== null) {
            $errors['jadwal'] = $conflict;
        }

        return $errors;
    }

    private function isCompleteForConflict(array $data): bool
    {
        foreach (['kode_tahun_ajaran', 'kode_kelas', 'kode_guru', 'hari', 'jam_masuk', 'jam_keluar'] as $field) {
            if (($data[$field] ?? '') === '') {
                return false;
            }
        }

        return true;
    }

    private function checkTimeRange(array $data, array $errors): array
    {
        if (isset($errors['jam_masuk']) || isset($errors['jam_keluar'])) {
            return $errors;
        }

        $masuk = strtotime((string) $data['jam_masuk']);
        $keluar = strtotime((string) $data['jam_keluar']);

        if ($masuk !== false && $keluar !== false && $keluar <= $masuk) {
            $errors['jam_keluar'] = 'Jam keluar harus lebih besar dari jam masuk.';
        }

        return $errors;
    }

    private function options(): array
    {
        return [
            'mapel'        => MataPelajaran::options(),
            'guru'         => Guru::options(),
            'kelas'        => Kelas::options(),
            'tahun_ajaran' => TahunAjaran::options(),
        ];
    }
}
