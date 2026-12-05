@extends('layouts.app')

@section('title', 'Tentang kami')

@section('content')
    <section class="hero mb-5">
        <div class="hero-copy">
            <p class="eyebrow mb-3">Tentang Arifki Fashion</p>
            <h1 class="mb-4">Pakaian baik, untuk hari yang berarti.</h1>
            <p class="text-secondary fs-5 mb-0">
                Arifki Fashion menghadirkan pilihan pakaian yang nyaman dan mudah dipakai untuk menemani aktivitas sehari-hari.
                Kami percaya gaya yang baik tidak harus rumit.
            </p>
        </div>
    </section>

    <section class="mb-5" aria-labelledby="nilai-title">
        <p class="eyebrow mb-2">Yang kami percaya</p>
        <h2 id="nilai-title" class="section-title display-6 mb-4">Dibuat untuk keseharian</h2>
        <div class="row g-4">
            <div class="col-md-4">
                <article class="benefit-box h-100">
                    <div class="benefit-icon" aria-hidden="true">✦</div>
                    <h3>Nyaman digunakan</h3>
                    <p>Pilihan pakaian yang mengutamakan rasa nyaman untuk aktivitas harian.</p>
                </article>
            </div>
            <div class="col-md-4">
                <article class="benefit-box h-100">
                    <div class="benefit-icon" aria-hidden="true">◇</div>
                    <h3>Gaya sederhana</h3>
                    <p>Desain yang mudah dipadukan dan tetap terasa cocok dipakai berulang kali.</p>
                </article>
            </div>
            <div class="col-md-4">
                <article class="benefit-box h-100">
                    <div class="benefit-icon" aria-hidden="true">♡</div>
                    <h3>Pilihan yang mudah</h3>
                    <p>Koleksi ditampilkan dengan informasi yang jelas agar kamu mudah menemukan yang dicari.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="rounded-4 p-4 p-lg-5 text-center" style="background: var(--cream)" aria-labelledby="hubungi-title">
        <p class="eyebrow mb-2">Kami siap membantu</p>
        <h2 id="hubungi-title" class="section-title h2 mb-3">Ada yang ingin ditanyakan?</h2>
        <p class="text-secondary mb-4">Hubungi kami atau lihat koleksi pakaian yang tersedia.</p>
        <div class="d-flex flex-wrap justify-content-center gap-3">
            <a class="btn btn-brand rounded-pill px-4 py-2" href="https://wa.me/6283835302610?text={{ rawurlencode('Halo Arifki Fashion, saya ingin bertanya.') }}" target="_blank" rel="noopener noreferrer">
                Chat via WhatsApp
            </a>
            <a class="btn btn-outline-dark rounded-pill px-4 py-2" href="{{ route('products.index') }}">Lihat koleksi</a>
        </div>
    </section>
@endsection
