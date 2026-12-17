@extends('Admin.layouts.app')

@section('title', 'Dashboard')

@section('content')
    @if (session('success'))
      <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    @endif

    <div class="page-header">
      <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="page-subtitle">Ringkasan aktivitas KHP Vet hari ini.</p>
      </div>
    </div>

    <div class="row g-4 mb-4">
      @foreach ([
        ['Pasien Hewan', $totalPasien, 'bi-clipboard2-pulse'],
        ['Dokter Aktif', $dokterAktif, 'bi-person-badge'],
        ['Layanan Tersedia', $layananTersedia, 'bi-heart-pulse'],
        ['Testimoni Tampil', $testimoniTampil, 'bi-chat-quote'],
      ] as [$label, $angka, $ikon])
      <div class="col-sm-6 col-xl-3">
        <div class="card border-0 shadow h-100">
          <div class="card-body d-flex justify-content-between align-items-center">
            <div>
              <div class="text-muted small">{{ $label }}</div>
              <div class="fs-2 fw-bold">{{ $angka }}</div>
            </div>
            <i class="bi {{ $ikon }} fs-1 text-success"></i>
          </div>
        </div>
      </div>
      @endforeach
    </div>

    <div class="row g-4">
      <div class="col-lg-5">
        <div class="card border-0 shadow h-100">
          <div class="card-body">
            <h5 class="mb-3">Jadwal Praktik Hari Ini ({{ $hari }})</h5>
            @forelse ($jadwalHariIni as $jadwal)
              <div class="d-flex justify-content-between border-bottom py-2">
                <div>
                  <div class="fw-semibold">{{ $jadwal->nama_dokter }}</div>
                  <div class="text-muted small">{{ $jadwal->spesialisasi }}</div>
                </div>
                <div class="text-nowrap">{{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }}</div>
              </div>
            @empty
              <p class="text-muted mb-0">Tidak ada jadwal praktik hari ini.</p>
            @endforelse
          </div>
        </div>
      </div>

      <div class="col-lg-7">
        <div class="card border-0 shadow h-100">
          <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h5 class="mb-0">5 Pasien Terbaru</h5>
              <a href="{{ route('pasien-hewan.index') }}" class="btn btn-outline-secondary btn-sm">Lihat semua</a>
            </div>
            <div class="table-responsive">
              <table class="table align-middle mb-0">
                <thead class="table-light">
                  <tr><th>Nama Hewan</th><th>Jenis</th><th>Pemilik</th><th>Status</th></tr>
                </thead>
                <tbody>
                  @forelse ($pasienTerbaru as $pasien)
                    <tr>
                      <td>{{ $pasien->nama_hewan }}</td>
                      <td>{{ $pasien->jenis_hewan }}</td>
                      <td>{{ $pasien->nama_pemilik }}</td>
                      <td><span class="badge {{ $pasien->status === 'Rawat Inap' ? 'bg-danger' : 'bg-success' }}">{{ $pasien->status }}</span></td>
                    </tr>
                  @empty
                    <tr><td colspan="4" class="text-center text-muted">Belum ada data.</td></tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </div>
@endsection
