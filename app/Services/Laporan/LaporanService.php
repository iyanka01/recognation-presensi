<?php

namespace App\Services\Laporan;

use App\Models\Presensi;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Departemen;
use App\Models\Jabatan;
use App\Models\HariLibur;
use App\Services\Presensi\PresensiScheduleService;
use App\Models\PengaturanLembaga;
use App\Services\Security\DepartemenScopeService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Cell\DataType;

class LaporanService
{
    /**
     * Resolves start & end dates and label based on filters.
     */
    public function resolveDateRange(string $mode, ?string $bulan, ?string $dari, ?string $sampai): array
    {
        if ($mode === 'bulan') {
            $startDate = Carbon::parse(($bulan ?? Carbon::now()->format('Y-m')) . '-01')->startOfDay();
            $endDate = Carbon::parse(($bulan ?? Carbon::now()->format('Y-m')) . '-01')->endOfMonth()->endOfDay();
            $periodeStr = Carbon::parse(($bulan ?? Carbon::now()->format('Y-m')) . '-01')->locale('id')->isoFormat('MMMM YYYY');
            $filePeriod = $bulan ?? Carbon::now()->format('Y-m');
        } else {
            $startDate = Carbon::parse($dari ?? Carbon::now()->startOfMonth()->toDateString())->startOfDay();
            $endDate = Carbon::parse($sampai ?? Carbon::now()->toDateString())->endOfDay();
            $periodeStr = Carbon::parse($dari ?? Carbon::now()->startOfMonth()->toDateString())->locale('id')->isoFormat('D MMMM YYYY')
                . ' s/d '
                . Carbon::parse($sampai ?? Carbon::now()->toDateString())->locale('id')->isoFormat('D MMMM YYYY');
            $filePeriod = ($dari ?? Carbon::now()->startOfMonth()->toDateString()) . '_sd_' . ($sampai ?? Carbon::now()->toDateString());
        }

        return [
            'start' => $startDate,
            'end' => $endDate,
            'label' => $periodeStr,
            'file_period' => $filePeriod,
        ];
    }

    /**
     * Helper menghasilkan seluruh tanggal dalam rentang periode (termasuk hari libur).
     */
    public function getAllDatesInRange(Carbon $startDate, Carbon $endDate, ?string $departemenId = null): array
    {
        $start = $startDate->copy()->startOfDay();
        $end = $endDate->copy()->endOfDay();
        $today = Carbon::today()->endOfDay();

        $holidays = HariLibur::getHolidayMapInRange($start, $end, $departemenId);

        $dates = [];
        $current = $start->copy();

        while ($current->lte($end)) {
            $tglStr = $current->toDateString();
            $dates[] = [
                'date' => $tglStr,
                'day_name' => $current->locale('id')->isoFormat('ddd'),
                'day_number' => $current->format('d'),
                'day_month' => $current->locale('id')->isoFormat('D MMM'),
                'is_libur' => isset($holidays[$tglStr]),
                'is_today' => $current->isToday(),
                'is_past' => $current->lte($today),
            ];
            $current->addDay();
        }

        return $dates;
    }

    /**
     * Helper menghitung daftar tanggal hari kerja efektif yang sudah berlalu dalam rentang tanggal.
     */
    public function getHariEfektifDatesByRange(Carbon $startDate, Carbon $endDate, ?string $departemenId = null): array
    {
        $start = $startDate->copy()->startOfDay();
        $end = $endDate->copy()->endOfDay();

        $today = Carbon::today()->endOfDay();
        if ($end->isAfter($today)) {
            $end = $today;
        }

        if ($start->isAfter($end)) {
            return [];
        }

        $hariLiburs = HariLibur::getHolidayDatesInRange($start, $end, $departemenId);

        $effectiveDates = [];
        $current = $start->copy();

        while ($current->lte($end)) {
            $tglStr = $current->toDateString();
            if (!in_array($tglStr, $hariLiburs)) {
                $effectiveDates[] = $tglStr;
            }
            $current->addDay();
        }

        return $effectiveDates;
    }

    /**
     * Lengkapi laporan dengan alpa pada hari efektif tanpa catatan presensi.
     */
    public function withMissingAttendance(Collection $presensi, array $effectiveDates): Collection
    {
        $effective = array_fill_keys($effectiveDates, true);
        $dateOf = fn (Presensi $row) => Carbon::parse($row->tanggal)->toDateString();
        $recorded = $presensi->keyBy($dateOf);
        $rows = $presensi->toBase()->reject(fn (Presensi $row) => $row->status === 'Alpa'
            && !isset($effective[$dateOf($row)]));

        foreach ($effectiveDates as $date) {
            if (!$recorded->has($date)) {
                $rows->push(new Presensi(['tanggal' => $date, 'status' => 'Alpa']));
            }
        }

        return $rows;
    }

    private function countAlpa(Collection $presensi, array $effectiveDates): int
    {
        $recorded = $presensi->keyBy(fn (Presensi $row) => Carbon::parse($row->tanggal)->toDateString());

        return count(array_filter(
            $effectiveDates,
            fn (string $date) => ($recorded->get($date)?->status ?? 'Alpa') === 'Alpa'
        ));
    }

    public function getUsers(string $tipe, ?string $departemen_id, ?string $kelas_id, ?string $jabatan_filter, $allJabatans)
    {
        $departemen_id = DepartemenScopeService::resolveDepartemenId($departemen_id);

        if ($tipe === 'siswa') {
            $siswaQuery = Siswa::with('kelas.departemen')->orderBy('nama_lengkap');

            if ($departemen_id && $departemen_id !== 'all') {
                $siswaQuery->whereHas('kelas', function ($q) use ($departemen_id) {
                    $q->where('departemen_id', $departemen_id);
                });
            }

            if ($kelas_id) {
                $siswaQuery->where('kelas_id', $kelas_id);
            }

            return $siswaQuery->get();
        }

        $guruQuery = DepartemenScopeService::applyGuruDepartemenFilter(
            Guru::orderBy('nama_lengkap'),
            $departemen_id
        );
        $guruJabatans = $allJabatans->where('kategori', 'guru')->pluck('nama_jabatan')->toArray();
        $staffJabatans = $allJabatans->where('kategori', 'staff')->pluck('nama_jabatan')->toArray();

        if ($tipe === 'guru') {
            if ($jabatan_filter) {
                $guruQuery->where('jabatan', $jabatan_filter);
            } else {
                $guruQuery->where(function ($q) use ($guruJabatans, $staffJabatans) {
                    $q->whereIn('jabatan', $guruJabatans)
                        ->orWhere(function ($sub) use ($staffJabatans) {
                            $sub->whereNotIn('jabatan', $staffJabatans)->where('jabatan', 'LIKE', '%guru%');
                        })
                        ->orWhereNull('jabatan');
                });
            }
        } elseif ($tipe === 'staff') {
            if ($jabatan_filter) {
                $guruQuery->where('jabatan', $jabatan_filter);
            } else {
                $guruQuery->where(function ($q) use ($staffJabatans, $guruJabatans) {
                    $q->whereIn('jabatan', $staffJabatans)
                        ->orWhere(function ($sub) use ($guruJabatans) {
                            $sub->whereNotIn('jabatan', $guruJabatans)->where('jabatan', 'NOT LIKE', '%guru%');
                        });
                });
            }
        }

        if ($tipe === 'guru_staff' && $jabatan_filter) {
            $guruQuery->where('jabatan', $jabatan_filter);
        }

        return $guruQuery->get();
    }

    /**
     * Mempersiapkan data rekap presensi untuk index & print.
     */
    public function getRekapLaporan(array $filters): array
    {
        $mode = $filters['mode'] ?? 'rentang';
        $bulan = $filters['bulan'] ?? Carbon::now()->format('Y-m');
        $dari = $filters['dari'] ?? Carbon::now()->startOfMonth()->toDateString();
        $sampai = $filters['sampai'] ?? Carbon::now()->toDateString();
        $tipe = $filters['tipe'] ?? 'siswa';
        $kelas_id = $filters['kelas_id'] ?? '';
        $departemen_id = DepartemenScopeService::resolveDepartemenId($filters['departemen_id'] ?? '') ?? '';
        $jabatan_filter = $filters['jabatan'] ?? '';

        $departemens = Departemen::where('status', 'Aktif')->orderBy('nama_departemen')->get();
        $allJabatans = Jabatan::orderBy('urutan', 'asc')->orderBy('nama_jabatan', 'asc')->get();

        $dateRange = $this->resolveDateRange($mode, $bulan, $dari, $sampai);
        $startDate = $dateRange['start'];
        $endDate = $dateRange['end'];

        $presensiUserType = $tipe === 'siswa' ? 'siswa' : 'guru';

        $query = Presensi::whereBetween('tanggal', [$startDate->toDateString(), $endDate->toDateString()])
            ->where('user_type', $presensiUserType);

        $users = $this->getUsers($tipe, $departemen_id, $kelas_id, $jabatan_filter, $allJabatans);

        $kalenderDepartemen = [];
        $periodDates = $this->getAllDatesInRange($startDate, $endDate, $departemen_id ?: null);
        $totalHariEfektif = count($this->getHariEfektifDatesByRange($startDate, $endDate, $departemen_id ?: null));

        $allPresensi = $query->whereIn('user_id', $users->modelKeys())->get()->groupBy('user_id');
        $laporan = [];

        foreach ($users as $user) {
            $unit = PresensiScheduleService::departemenPresensi($user);
            $hariLiburList = $kalenderDepartemen[$unit ?? ''] ??= HariLibur::getHolidayMapInRange($startDate, $endDate, $unit);
            $userPresensi = $allPresensi->get($user->id, collect());
            $presensiByDate = $userPresensi->keyBy(function ($item) {
                return is_string($item->tanggal) ? substr($item->tanggal, 0, 10) : Carbon::parse($item->tanggal)->toDateString();
            });
            $effectiveDates = [];
            foreach ($periodDates as $day) {
                $date = $day['date'];
                if ($day['is_past'] && (!isset($hariLiburList[$date]) || $presensiByDate->get($date)?->jam_masuk)) {
                    $effectiveDates[] = $date;
                }
            }
            $denominator = max(count($effectiveDates), 1);

            $hadir = $userPresensi->where('status', 'Hadir')->count();
            $terlambat = $userPresensi->where('status', 'Terlambat')->count();
            $izin = $userPresensi->where('status', 'Izin')->count();
            $sakit = $userPresensi->where('status', 'Sakit')->count();

            $alpa = $this->countAlpa($userPresensi, $effectiveDates);

            $persen = round(($hadir / $denominator) * 100, 1);

            $dailyAttendance = [];
            foreach ($periodDates as $d) {
                $p = $presensiByDate->get($d['date']);
                $isLibur = !$p?->jam_masuk && isset($hariLiburList[$d['date']]);
                $p = $isLibur ? null : $p;

                $dailyAttendance[$d['date']] = [
                    'presensi' => $p,
                    'status' => $p ? $p->status : ($isLibur ? 'Libur' : ($d['is_past'] ? 'Alpa' : null)),
                    'jam_masuk' => $p && $p->jam_masuk ? substr($p->jam_masuk, 0, 5) : null,
                    'jam_pulang' => $p && $p->jam_pulang ? substr($p->jam_pulang, 0, 5) : null,
                    'is_libur' => $isLibur,
                    'libur_keterangan' => $isLibur ? $hariLiburList[$d['date']] : null,
                ];
            }

            $laporan[] = [
                'user' => $user,
                'hadir' => $hadir,
                'terlambat' => $terlambat,
                'izin' => $izin,
                'sakit' => $sakit,
                'alpa' => $alpa,
                'persen' => $persen,
                'daily' => $dailyAttendance,
                'jam_masuk_terakhir' => $this->latestAttendanceTime($userPresensi, 'jam_masuk'),
                'jam_pulang_terakhir' => $this->latestAttendanceTime($userPresensi, 'jam_pulang'),
            ];
        }

        $kelasQuery = Kelas::orderBy('nama_rombel');
        if ($departemen_id && $departemen_id !== 'all') {
            $kelasQuery->where('departemen_id', $departemen_id);
        }
        $kelasList = $kelasQuery->get();

        return [
            'laporan' => $laporan,
            'kelasList' => $kelasList,
            'bulan' => $bulan,
            'dari' => $dari,
            'sampai' => $sampai,
            'mode' => $mode,
            'tipe' => $tipe,
            'kelas_id' => $kelas_id,
            'departemens' => $departemens,
            'departemen_id' => $departemen_id,
            'totalHariEfektif' => $totalHariEfektif,
            'periodDates' => $periodDates,
            'allJabatans' => $allJabatans,
            'jabatan_filter' => $jabatan_filter,
            'periodeStr' => $dateRange['label'],
            'filePeriod' => $dateRange['file_period'],
        ];
    }

    /**
     * Mempersiapkan data laporan print/cetak.
     */
    public function getPrintLaporan(array $filters): array
    {
        $data = $this->getRekapLaporan($filters);

        $kelasStr = 'Semua Kelas';
        $activeDepartemen = null;

        if ($data['departemen_id'] && $data['departemen_id'] !== 'all') {
            $activeDepartemen = Departemen::with('kepalaSekolah')->find($data['departemen_id']);
        }

        if ($data['tipe'] == 'siswa' && $data['kelas_id']) {
            $k = Kelas::with('departemen.kepalaSekolah')->find($data['kelas_id']);
            $kelasStr = $k ? $k->nama_rombel : 'Semua Kelas';
            if (!$activeDepartemen && $k && $k->departemen) {
                $activeDepartemen = $k->departemen;
            }
        }

        $judul = "Laporan Presensi " . ($data['tipe'] === 'guru_staff' ? 'Guru dan Staf' : ucfirst($data['tipe'])) . " - " . $data['periodeStr'];
        $pengaturan = PengaturanLembaga::first();

        return array_merge($data, [
            'kelasStr' => $kelasStr,
            'activeDepartemen' => $activeDepartemen,
            'judul' => $judul,
            'pengaturan' => $pengaturan,
        ]);
    }

    /**
     * Detail print per siswa / guru tunggal.
     */
    public function getPrintSiswaDetail(array $filters): array
    {
        $id = $filters['id'] ?? null;
        $tipe = $filters['tipe'] ?? 'siswa';
        $departemenId = DepartemenScopeService::currentDepartemenId();
        if ($tipe === 'siswa') {
            $user = Siswa::with('kelas')
                ->when($departemenId, fn ($query) => $query->whereHas('kelas', fn ($kelas) => $kelas->where('departemen_id', $departemenId)))
                ->findOrFail($id);
        } else {
            $user = DepartemenScopeService::applyGuruDepartemenFilter(Guru::query(), $departemenId)->findOrFail($id);
        }

        $data = $this->getRekapIndividu($user, $filters);

        $pengaturan = PengaturanLembaga::first();
        $activeDepartemen = null;

        if ($tipe === 'siswa') {
            $user->loadMissing('kelas.departemen.kepalaSekolah');
            $activeDepartemen = $user->kelas?->departemen;
        } else {
            $activeDepartemen = Departemen::with('kepalaSekolah')->find(DepartemenScopeService::currentDepartemenId() ?? $user->departemen_id);
        }

        return $data + compact('user', 'tipe', 'pengaturan', 'activeDepartemen');
    }

    public function getRekapIndividu(Siswa|Guru $user, array $filters): array
    {
        $mode = $filters['mode'] ?? 'rentang';
        $bulan = $filters['bulan'] ?? Carbon::now()->format('Y-m');
        $dari = $filters['dari'] ?? Carbon::now()->startOfMonth()->toDateString();
        $sampai = $filters['sampai'] ?? Carbon::now()->toDateString();
        $tipe = $user instanceof Siswa ? 'siswa' : 'guru';

        $dateRange = $this->resolveDateRange($mode, $bulan, $dari, $sampai);
        $startDate = $dateRange['start'];
        $endDate = $dateRange['end'];
        $periodeStr = $dateRange['label'];

        $presensi = Presensi::where('user_type', $tipe === 'siswa' ? 'siswa' : 'guru')
            ->where('user_id', $user->id)
            ->whereBetween('tanggal', [$startDate->toDateString(), $endDate->toDateString()])
            ->orderBy('tanggal', 'asc')
            ->get();

        $judul = "Laporan Presensi Detail";
        $bulanStr = $periodeStr;

        $effectiveDates = $this->getHariEfektifDatesByRange($startDate, $endDate, PresensiScheduleService::departemenPresensi($user));
        $tanggalMasuk = $presensi->filter(fn (Presensi $row) => $row->jam_masuk)
            ->map(fn (Presensi $row) => Carbon::parse($row->tanggal)->toDateString())->all();
        $effectiveDates = array_values(array_unique(array_merge($effectiveDates, $tanggalMasuk)));
        $totalHariEfektif = count($effectiveDates);
        $denominator = max($totalHariEfektif, 1);

        $hadir = $presensi->where('status', 'Hadir')->count();
        $terlambat = $presensi->where('status', 'Terlambat')->count();
        $izin = $presensi->where('status', 'Izin')->count();
        $sakit = $presensi->where('status', 'Sakit')->count();

        $presensi = $this->withMissingAttendance($presensi, $effectiveDates)->sortBy('tanggal')->values();
        $alpa = $presensi->where('status', 'Alpa')->count();
        $jumlahStatusDisetujui = $presensi
            ->filter(fn (Presensi $row) => in_array($row->status_approval, [null, 'approved'], true))
            ->countBy('status');

        $persen = round(($hadir / $denominator) * 100, 1);

        $rekap = [
            'hadir' => $hadir,
            'terlambat' => $terlambat,
            'izin' => $izin,
            'sakit' => $sakit,
            'alpa' => $alpa,
            'dispensasi' => $jumlahStatusDisetujui->get('Dispensasi', 0),
            'dinas_luar' => $jumlahStatusDisetujui->get('Dinas Luar', 0),
            'persen' => $persen
        ];

        return compact('bulanStr', 'presensi', 'rekap', 'judul');
    }

    /**
     * Menghasilkan Spreadsheet Excel untuk ekspor laporan.
     */
    public function exportExcel(array $filters): array
    {
        ['laporan' => $laporan, 'tipe' => $tipe, 'periodeStr' => $periodeStr, 'filePeriod' => $filePeriod] =
            $this->getRekapLaporan($filters);

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle(substr("Rekap " . ($tipe === 'guru_staff' ? 'Guru dan Staf' : ucfirst($tipe)), 0, 31));

        $judulLaporan = "REKAPITULASI PRESENSI " . ($tipe === 'guru_staff' ? 'GURU DAN STAF' : strtoupper($tipe));
        $periodeText = "Periode: " . $periodeStr;

        $sheet->setCellValue('A1', $judulLaporan);
        $sheet->setCellValue('A2', $periodeText);
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2')->getFont()->setItalic(true)->setSize(11);

        $headers = ['No', 'Nama Lengkap', 'Identitas (NIS / NRY/NIP)'];
        if ($tipe == 'siswa') {
            $headers[] = 'Kelas / Rombel';
        }
        $headers = array_merge($headers, ['Jam Masuk', 'Jam Pulang', 'Hadir', 'Terlambat', 'Izin', 'Sakit', 'Alpa', '% Kehadiran']);

        $colChar = 'A';
        $headerRow = 4;
        foreach ($headers as $h) {
            $sheet->setCellValue($colChar . $headerRow, $h);
            $colChar++;
        }
        $lastCol = chr(ord($colChar) - 1);

        $headerRange = "A{$headerRow}:{$lastCol}{$headerRow}";
        $sheet->getStyle($headerRange)->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1E293B'],
            ],
        ]);
        $sheet->getRowDimension($headerRow)->setRowHeight(26);

        $currRow = 5;
        $no = 1;
        foreach ($laporan as $row) {
            $user = $row['user'];
            $c = 'A';
            $sheet->setCellValue($c++ . $currRow, $no++);
            $sheet->setCellValue($c++ . $currRow, $user->nama_lengkap);

            $idVal = $tipe == 'siswa' ? ($user->nis ?? '-') : ($user->nip ?? '-');
            $sheet->getCell($c . $currRow)->setValueExplicit($idVal, DataType::TYPE_STRING);
            $c++;

            if ($tipe == 'siswa') {
                $sheet->setCellValue($c++ . $currRow, $user->kelas->nama_rombel ?? '-');
            }

            $sheet->setCellValue($c++ . $currRow, $row['jam_masuk_terakhir'] ?? '-');
            $sheet->setCellValue($c++ . $currRow, $row['jam_pulang_terakhir'] ?? '-');
            $sheet->setCellValue($c++ . $currRow, $row['hadir']);
            $sheet->setCellValue($c++ . $currRow, $row['terlambat']);
            $sheet->setCellValue($c++ . $currRow, $row['izin']);
            $sheet->setCellValue($c++ . $currRow, $row['sakit']);
            $sheet->setCellValue($c++ . $currRow, $row['alpa']);
            $sheet->setCellValue($c++ . $currRow, $row['persen'] . '%');

            if ($currRow % 2 == 0) {
                $sheet->getStyle("A{$currRow}:{$lastCol}{$currRow}")->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->getStartColor()->setRGB('F8FAFC');
            }

            $numStartCol = ($tipe == 'siswa') ? 'E' : 'D';
            $sheet->getStyle("{$numStartCol}{$currRow}:{$lastCol}{$currRow}")->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle("A{$currRow}")->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $currRow++;
        }

        $dataEndRow = $currRow - 1;

        if ($dataEndRow >= 4) {
            $sheet->getStyle("A4:{$lastCol}{$dataEndRow}")->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'CBD5E1'],
                    ],
                ],
            ]);
        }

        foreach (range('A', $lastCol) as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $fileName = "rekap_presensi_{$tipe}_{$filePeriod}.xlsx";

        return [
            'spreadsheet' => $spreadsheet,
            'fileName' => $fileName,
        ];
    }

    private function latestAttendanceTime(\Illuminate\Support\Collection $presensi, string $field): ?string
    {
        $latest = $presensi->whereNotNull($field)->sortByDesc('tanggal')->first();

        return $latest ? substr($latest->{$field}, 0, 5) : null;
    }
}
