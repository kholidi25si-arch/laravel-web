<!-- Footer Start -->
    <div id="contact" class="container-fluid bg-dark text-light mt-5 py-5">
        <div class="container py-5">
            <div class="row g-5">
            <div class="col-md-6">
                <h4 class="d-inline-block text-primary text-uppercase border-bottom border-5 border-secondary mb-4">Kontak</h4>
                <p class="mb-2"><i class="fa fa-map-marker-alt text-primary me-3"></i>{{ config('klinik.alamat') }}</p>
                <p class="mb-2"><i class="fa fa-envelope text-primary me-3"></i>{{ config('klinik.email') }}</p>
                <p class="mb-2"><i class="fa fa-phone-alt text-primary me-3"></i>{{ config('klinik.telepon') }}</p>
                <p class="mb-0"><i class="fa fa-clock text-primary me-3"></i>{{ config('klinik.jam_buka') }}</p>
            </div>
            <div class="col-md-6">
                <h4 class="d-inline-block text-primary text-uppercase border-bottom border-5 border-secondary mb-4">Menu</h4>
                    <a class="d-block text-light mb-2" href="{{ route('home') }}#about">Tentang Kami</a>
                    <a class="d-block text-light mb-2" href="{{ route('home') }}#services">Layanan</a>
                    <a class="d-block text-light mb-2" href="{{ route('home') }}#team">Dokter</a>
                    <a class="d-block text-light mb-2" href="{{ route('home') }}#appointment">Janji Temu</a>
                    <a class="d-block text-light mb-2" href="{{ route('home') }}#testimonial">Testimoni</a>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid bg-dark text-light border-top border-secondary py-4">
        <div class="container">
            <div class="row g-5">
                <div class="col-md-6 text-center text-md-start">
                    <p class="mb-md-0">&copy; <a class="text-primary" href="{{ route('home') }}">KHP Vet</a>. All Rights Reserved.
                    </p>
                </div>
                <div class="col-md-6 text-center text-md-end">
                    <p class="mb-0">Designed by <a class="text-primary" href="https://htmlcodex.com"
                            target="_blank">HTML Codex</a>. Distributed by <a href="https://themewagon.com"
                            target="_blank">ThemeWagon</a>.</p>
                </div>
            </div>
        </div>
    </div>
    <!-- Footer End -->

<!-- Back to Top -->
<a href="#!" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
