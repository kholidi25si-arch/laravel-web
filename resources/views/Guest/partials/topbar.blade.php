<!-- Topbar Start -->
<div class="container-fluid py-2 border-bottom d-none d-lg-block">
    <div class="container d-flex justify-content-between">
        <div>
            <a class="text-decoration-none text-body pe-3" href="https://wa.me/{{ config('klinik.whatsapp') }}"><i class="bi bi-telephone me-2"></i>{{ config('klinik.telepon') }}</a>
            <a class="text-decoration-none text-body" href="mailto:{{ config('klinik.email') }}"><i class="bi bi-envelope me-2"></i>{{ config('klinik.email') }}</a>
        </div>
        <span><i class="bi bi-clock me-2"></i>{{ config('klinik.jam_buka') }}</span>
    </div>
</div>
<!-- Topbar End -->
