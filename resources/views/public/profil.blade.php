@extends('layouts.public')

@section('title', 'Profil Sekolah — MI Nurul Huda')

@section('content')
<div class="page-hero">
    <div class="container text-center">
        <h1 class="fw-bold">Profil Sekolah</h1>
        <p class="mb-0">Mengenal MI Nurul Huda lebih dekat</p>
    </div>
</div>
<nav class="bg-white border-bottom py-2">
    <div class="container">
        <small class="text-muted">Beranda / <span style="color:#0F6E56">Profil Sekolah</span></small>
    </div>
</nav>

<div class="container py-5">
    <div class="row g-4 mb-4">
        <div class="col-md-6">
            <div class="card p-4 h-100">
                <h5 class="section-title mb-3"><i class="bi bi-book"></i> Sejarah Singkat</h5>
                <p class="text-muted">MI Nurul Huda berdiri sejak tahun 1987 atas prakarsa tokoh masyarakat setempat. Berawal dari musholla sederhana, kini berkembang menjadi lembaga pendidikan Islam yang dipercaya masyarakat luas.</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-4 h-100">
                <h5 class="section-title mb-3"><i class="bi bi-info-circle"></i> Data Sekolah</h5>
                <table class="table table-sm table-borderless">
                    <tr><td class="text-muted">Nama Sekolah</td><td>: <strong>MI Nurul Huda</strong></td></tr>
                    <tr><td class="text-muted">Status</td><td>: Swasta (Terakreditasi A)</td></tr>
                    <tr><td class="text-muted">Kecamatan</td><td>: Laweyan</td></tr>
                    <tr><td class="text-muted">Kota</td><td>: Surakarta</td></tr>
                    <tr><td class="text-muted">Provinsi</td><td>: Jawa Tengah</td></tr>
                </table>
            </div>
        </div>
    </div>
    <div class="row g-4">
        <div class="col-md-6">
            <div class="card p-4 h-100">
                <h5 class="section-title mb-3"><i class="bi bi-eye"></i> Visi</h5>
                <p class="text-muted">Terwujudnya madrasah yang unggul dalam prestasi, berakhlak mulia, dan berwawasan islami untuk menyiapkan generasi rabbani.</p>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card p-4 h-100">
                <h5 class="section-title mb-3"><i class="bi bi-list-check"></i> Misi</h5>
                <ol class="text-muted ps-3">
                    <li>Menyelenggarakan pendidikan berkualitas.</li>
                    <li>Menanamkan nilai-nilai keislaman.</li>
                    <li>Mengembangkan potensi peserta didik.</li>
                    <li>Membangun kerjasama dengan orang tua dan masyarakat.</li>
                </ol>
            </div>
        </div>
        <div class="col-12">
            <div class="card p-4">
                <h5 class="section-title mb-3"><i class="bi bi-flag"></i> Tujuan Sekolah</h5>
                <p class="text-muted">Menghasilkan lulusan yang beriman, berilmu, dan berakhlak mulia serta mampu bersaing di tingkat nasional maupun internasional dalam bidang akademik dan non-akademik.</p>
            </div>
        </div>
    </div>
</div>
@endsection