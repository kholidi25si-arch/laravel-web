<!-- Appointment Start -->
<div id="appointment" class="container-fluid bg-primary my-5 py-5">
    <div class="container py-5">
        <div class="row gx-5 align-items-center">
            <div class="col-lg-6 mb-5 mb-lg-0">
                <h1 class="display-4">Buat Janji Temu</h1>
                <p class="text-white">Isi formulir, lalu kirim pesannya lewat WhatsApp. Jadwal baru pasti setelah dikonfirmasi klinik.</p>
                <p class="text-white mb-0"><i class="far fa-clock me-2"></i>{{ config('klinik.jam_buka') }}</p>
            </div>
            <div class="col-lg-6">
                <form id="formJanji" class="bg-white rounded p-4 p-md-5" data-wa="{{ config('klinik.whatsapp') }}">
                    <div class="row g-3">
                        <div class="col-sm-6">
                            <select name="Layanan" class="form-select bg-light border-0" style="height:55px" required>
                                <option value="">Pilih layanan</option>
                                @foreach ($dataLayanan as $layanan)
                                    <option>{{ $layanan->nama_layanan }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6">
                            <select name="Dokter" class="form-select bg-light border-0" style="height:55px" required>
                                <option value="">Pilih dokter</option>
                                @foreach ($dataDokter as $dokter)
                                    <option>{{ $dokter->nama_dokter }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-sm-6"><input name="Nama pemilik" class="form-control bg-light border-0" style="height:55px" placeholder="Nama Anda" required></div>
                        <div class="col-sm-6"><input name="Nama hewan" class="form-control bg-light border-0" style="height:55px" placeholder="Nama hewan" required></div>
                        <div class="col-sm-6"><input name="Tanggal" type="date" min="{{ now('Asia/Jakarta')->toDateString() }}" class="form-control bg-light border-0" style="height:55px" aria-label="Tanggal" required></div>
                        <div class="col-sm-6"><input name="Jam" type="time" class="form-control bg-light border-0" style="height:55px" aria-label="Jam" required></div>
                        <div class="col-12"><button class="btn btn-primary w-100 py-3" type="submit">Kirim lewat WhatsApp</button></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<script>
    document.getElementById('formJanji').addEventListener('submit', function (e) {
        e.preventDefault();
        const baris = [...new FormData(this)].map(([k, v]) => k + ': ' + v);
        const pesan = 'Halo KHP Vet, saya ingin membuat janji temu.\n' + baris.join('\n');
        window.open('https://wa.me/' + this.dataset.wa + '?text=' + encodeURIComponent(pesan), '_blank');
    });
</script>
<!-- Appointment End -->
