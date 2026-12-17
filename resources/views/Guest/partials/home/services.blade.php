<!-- Services Start -->
    <div id="services" class="container-fluid py-5">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 500px;">
                <h5 class="d-inline-block text-primary text-uppercase border-bottom border-5">Services</h5>
                <h1 class="display-4">Excellent Medical Services</h1>
            </div>
            <div class="row g-5">
                @forelse ($dataLayanan as $layanan)
                <div class="col-lg-4 col-md-6">
                    <div class="bg-light rounded text-center h-100 overflow-hidden">
                        @if ($layanan->images->isNotEmpty())
                            <div id="layanan{{ $layanan->layanan_id }}" class="carousel slide" data-bs-ride="carousel">
                                <div class="carousel-inner">
                                    @foreach ($layanan->images as $gambar)
                                        <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                            <img src="{{ asset('storage/' . $gambar->path) }}" alt="{{ $layanan->nama_layanan }}" class="d-block w-100" style="height:220px;object-fit:cover">
                                        </div>
                                    @endforeach
                                </div>
                                @if ($layanan->images->count() > 1)
                                    <button class="carousel-control-prev" type="button" data-bs-target="#layanan{{ $layanan->layanan_id }}" data-bs-slide="prev"><span class="carousel-control-prev-icon"></span></button>
                                    <button class="carousel-control-next" type="button" data-bs-target="#layanan{{ $layanan->layanan_id }}" data-bs-slide="next"><span class="carousel-control-next-icon"></span></button>
                                @endif
                            </div>
                        @endif
                        <div class="p-4">
                            <h4 class="mb-3">{{ $layanan->nama_layanan }}</h4>
                            <p>{{ $layanan->deskripsi }}</p>
                            <h5 class="text-primary mb-0">Rp {{ number_format($layanan->harga, 0, ',', '.') }}</h5>
                        </div>
                    </div>
                </div>
                @empty
                <p class="text-center">Belum ada layanan yang tersedia.</p>
                @endforelse
            </div>
        </div>
    </div>
    <!-- Services End -->
