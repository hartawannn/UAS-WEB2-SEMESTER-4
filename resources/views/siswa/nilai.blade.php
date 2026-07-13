@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-sm border-0 p-4 mb-4">
        <h3 class="fw-bold text-secondary">Rapot online siswa</h3>
        <hr>
        <div class="row">
            <div class="col-md-6">
                <table class="table table-borderless sm-text">
                    <tr>
                        <th width="30%">Nama Siswa</th>
                        <td>: {{ $siswa->nama }}</td>
                    </tr>
                    <tr>
                        <th>NIS</th>
                        <td>: {{ $siswa->nis }}</td>
                    </tr>
                    <tr>
                        <th>Kelas</th>
                        <td>: {{ $siswa->kelas->nama_kelas ?? 'Tidak ada kelas' }}</td>
                    </tr>
                </table>
            </div>
            <div class="col-md-6">
                <table class="table table-borderless sm-text">
                    <tr>
                        <th width="30%">Status</th>
                        <td>: <span class="badge bg-success">{{ ucfirst($siswa->status) }}</span></td>
                    </tr>
                    @php
                        // Ambil tahun ajaran dari data nilai pertama (jika ada)
                        $tahunAjaran = $dataNilai->first()->tahun_ajaran ?? '-';
                    @endphp
                    <tr>
                        <th>Tahun Ajaran</th>
                        <td>: {{ $tahunAjaran }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0 p-4">
        <h5 class="fw-bold mb-3">Daftar Nilai Mata Pelajaran</h5>
        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th>Mata Pelajaran</th>
                        <th class="text-center">Semester</th>
                        <th class="text-center">Guru Pengajar</th>
                        <th class="text-center">Nilai Angka</th>
                        <th class="text-center">Nilai Huruf</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($dataNilai as $index => $nilai)
                    @php
                        // Hitung nilai akhir jika kolom nilai_akhir NULL
                        $nilaiAkhir = $nilai->nilai_akhir;
                        if (is_null($nilaiAkhir) && !is_null($nilai->nilai_tugas) && !is_null($nilai->nilai_uts) && !is_null($nilai->nilai_uas)) {
                            $nilaiAkhir = ($nilai->nilai_tugas + $nilai->nilai_uts + $nilai->nilai_uas) / 3;
                            $nilaiAkhir = round($nilaiAkhir, 2);
                        }

                        // Tentukan predikat berdasarkan nilai akhir
                        $predikat = $nilai->predikat;
                        if (is_null($predikat) && !is_null($nilaiAkhir)) {
                            if ($nilaiAkhir >= 85) $predikat = 'A';
                            elseif ($nilaiAkhir >= 75) $predikat = 'B';
                            elseif ($nilaiAkhir >= 65) $predikat = 'C';
                            elseif ($nilaiAkhir >= 55) $predikat = 'D';
                            else $predikat = 'E';
                        }
                    @endphp
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $nilai->mataPelajaran->nama_mapel ?? 'Mata Pelajaran Tidak Ditemukan' }}</td>
                        <td class="text-center">{{ $nilai->semester }}</td>
                        <td class="text-center">{{ $nilai->guru->nama_guru ?? 'Guru tidak ditemukan' }}</td>
                        <td class="text-center fw-bold">{{ $nilaiAkhir ?? '0' }}</td>
                        <td class="text-center">
                            <span class="badge {{ $predikat == 'A' || $predikat == 'B' ? 'bg-success' : 'bg-warning' }}">
                                {{ $predikat ?? '-' }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data nilai untuk semester ini.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            <a href="{{ url('/dashboard') }}" class="btn btn-secondary btn-sm">Kembali ke Dashboard</a>
        </div>
    </div>
</div>
@endsection