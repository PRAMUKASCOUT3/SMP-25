<?php

use App\Models\Book;
use function Livewire\Volt\{state};

state([
    'books' => fn() => Book::inRandomOrder()->limit(10)->get(),
    'lopping' => 10,
]);

?>

<x-guest.layout>
    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-element-bundle.min.js"></script>

        <script>
            const swiperEl = document.querySelector('swiper-container')
            Object.assign(swiperEl, {
                slidesPerView: 1,
                spaceBetween: 10,
                pagination: {
                    clickable: true,
                },
                breakpoints: {
                    640: {
                        slidesPerView: 2,
                        spaceBetween: 20,
                    },
                    768: {
                        slidesPerView: 3,
                        spaceBetween: 30,
                    },
                    1024: {
                        slidesPerView: 4,
                        spaceBetween: 40,
                    },
                },
            });
            swiperEl.initialize();
        </script>
    @endpush

    <style>
        .hero-bg {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 80vh;
        }

        .fade-in {
            animation: fadeIn 1.5s ease-in;
        }

        .slide-up {
            animation: slideUp 1s ease-out;
        }

        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .marquee-container {
            overflow: hidden;
            white-space: nowrap;
            position: relative;
            width: 100%;
            background: #f8f9fa;
            padding: 20px 0;
        }

        .marquee-content {
            display: flex;
            gap: 30px;
            animation: marquee-animation 32s linear infinite;
            width: max-content;
        }

        .marquee-item {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 20px;
            font-weight: bold;
        }

        .marquee-content img {
            height: 50px;
        }

        @keyframes marquee-animation {
            from {
                transform: translateX(0);
            }

            to {
                transform: translateX(-50%);
            }
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes slideUp {
            from {
                transform: translateY(50px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .section-padding {
            padding: 5rem 0;
        }

        .text-shadow {
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.3);
        }

        .book-title {
            white-space: nowrap;
            /* tetap satu baris */
            overflow: hidden;
            /* sembunyikan teks berlebih */
            text-overflow: ellipsis;
            /* tambahkan “...” di akhir */
            display: block;
            /* pastikan properti berlaku */
            font-size: 1rem;
            min-height: 1.5rem;
            /* menjaga tinggi tetap konsisten antar card */
        }
    </style>

    @volt
        <div class="fade-in">
            <!-- Hero Section -->
            <section class="hero-bg d-flex align-items-center">
                <div class="container-fluid">
                    <div class="row align-items-center min-vh-80">
                        <div class="col-lg-6 col-12 text-white slide-up">
                            <h1 class="display-3 fw-bold mb-4 text-shadow">
                                Temukan Buku Favoritmu di <span class="text-warning">Perpustakaan!</span>
                            </h1>
                            <p class="lead mb-4">
                                Jelajahi berbagai buku dari kategori menarik dan pinjam dengan mudah di SMP 25 Kota Jambi.
                            </p>
                            <a href="#koleksi" class="btn btn-light btn-lg px-4 py-2 fw-semibold">Jelajahi Koleksi</a>
                        </div>
                        <div class="col-lg-6 col-12 text-center mt-5 mt-lg-0">
                            <img src="{{ asset('/assets/img/logo-smp-25.png') }}" alt="Perpustakaan SMP 25 Kota Jambi"
                                loading="lazy">
                        </div>
                    </div>
                </div>
            </section>

            <!-- Koleksi Buku -->
            <section id="koleksi" class="section-padding bg-light">
                <div class="container">
                    <div class="row">
                        <div class="col-12 text-center mb-5">
                            <h2 class="display-5 fw-bold text-primary mb-3">Koleksi Buku</h2>
                            <p class="lead text-muted">Temukan berbagai buku menarik yang tersedia di perpustakaan sekolah
                                kami.</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <swiper-container class="mySwiper" slides-per-view="4" space-between="20" loop="true"
                                autoplay-delay="2500" autoplay-disable-on-interaction="false" grab-cursor="true">
                                @foreach ($books as $book)
                                    <swiper-slide>
                                        <div class="card card-hover h-100 border-0 shadow-sm">
                                            <a href="{{ route('catalog.show', $book->id) }}" class="text-decoration-none">

                                                <img class="card-img-top" style="object-fit: cover; height: 300px;"
                                                    src="{{ Storage::url($book->image) }}" alt="{{ $book->title }}"
                                                    loading="lazy" />

                                                {{-- ⭐ Rating Bintang --}}
                                                <div class="px-3 pt-2 pb-1">
                                                    @php
                                                        $avg = round($book->ratings_avg_rating ?? 0, 1);
                                                        $fullStars = floor($avg);
                                                        $halfStar = $avg - $fullStars >= 0.5;
                                                        $emptyStars = 5 - $fullStars - ($halfStar ? 1 : 0);
                                                    @endphp

                                                    <div class="text-warning">

                                                        {{-- Bintang Penuh --}}
                                                        @for ($i = 0; $i < $fullStars; $i++)
                                                            <i class="mdi mdi-star"></i>
                                                        @endfor

                                                        {{-- Setengah Bintang --}}
                                                        @if ($halfStar)
                                                            <i class="mdi mdi-star-half-full"></i>
                                                        @endif

                                                        {{-- Bintang Kosong --}}
                                                        @for ($i = 0; $i < $emptyStars; $i++)
                                                            <i class="mdi mdi-star-outline"></i>
                                                        @endfor

                                                        <span class="text-muted small">
                                                            ({{ $book->ratings_count ?? 0 }} ulasan)
                                                        </span>
                                                    </div>
                                                </div>

                                                <div class="card-body">
                                                    <h5 class="card-title text-dark book-title">{{ $book->title }}</h5>
                                                </div>
                                            </a>
                                        </div>
                                    </swiper-slide>
                                @endforeach
                            </swiper-container>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Fitur Utama -->
            <section class="section-padding">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-6 col-12 mb-5 mb-lg-0">
                            <span class="badge bg-primary fs-6 px-3 py-2 mb-3">Fitur Utama</span>
                            <h2 class="display-4 fw-bold text-dark mb-4">
                                Sistem Perpustakaan Sekolah yang Modern & Efisien
                            </h2>
                            <p class="lead text-muted mb-4">Kelola peminjaman buku dengan lebih mudah dan cepat.</p>
                            <div class="row">
                                <div class="col-12 mb-4">
                                    <div class="d-flex align-items-start">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                                                style="width: 50px; height: 50px;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    fill="currentColor" class="bi bi-book-half" viewBox="0 0 16 16">
                                                    <path d="M8.5 2.5V15a.5.5 0 0 1-1 0V2.5a.5.5 0 0 1 1 0z" />
                                                    <path
                                                        d="M3.5 1h6a1 1 0 0 1 1 1v12a1 1 0 0 1-1 1h-6a2.5 2.5 0 0 1 0-5h5.5a.5.5 0 0 0 0-1H3.5a3.5 3.5 0 0 0 0 7h6a2 2 0 0 0 2-2V2a2 2 0 0 0-2-2h-6a.5.5 0 0 0 0 1z" />
                                                </svg>
                                            </div>
                                        </div>
                                        <div>
                                            <h4 class="fw-bold text-dark">Katalog Buku</h4>
                                            <p class="text-muted">Temukan berbagai koleksi buku dengan fitur pencarian
                                                canggih dan kategori yang jelas.</p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="d-flex align-items-start">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center"
                                                style="width: 50px; height: 50px;">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                    fill="currentColor" class="bi bi-arrow-repeat" viewBox="0 0 16 16">
                                                    <path
                                                        d="M11.534 3.07a.5.5 0 0 1 .2.683A5 5 0 1 0 8 13a.5.5 0 0 1 1 0 6 6 0 1 1 2.24-11.47.5.5 0 0 1-.706.54z" />
                                                    <path
                                                        d="M4.466 13.07a.5.5 0 0 1-.2-.683A5 5 0 1 0 8 3a.5.5 0 0 1-1 0 6 6 0 1 1-2.24 11.47.5.5 0 0 1 .706-.54z" />
                                                </svg>
                                            </div>
                                        </div>
                                        <div>
                                            <h4 class="fw-bold text-dark">Peminjaman & Pengembalian Mudah</h4>
                                            <p class="text-muted">Proses peminjaman dan pengembalian buku lebih praktis
                                                dengan sistem kami.</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 col-12">
                            <div class="text-center">
                                <img src="/assets/img/anak-smp.png" alt="Ilustrasi Perpustakaan Sekolah"
                                    class="img-fluid rounded-4 shadow" loading="lazy">
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Marquee -->
            <section class="bg-white py-4">
                <div class="container-fluid">
                    <div class="text-center mb-4">
                        <h4 class="fw-bold text-primary">Kunjungi Kami dan Dapatkan Rekomendasi Buku Terbaik dari
                            Pustakawan!</h4>
                    </div>
                    <div class="marquee-container">
                        <div class="marquee-content align-items-center">
                            @foreach (range(1, $lopping) as $loop)
                                <div class="marquee-item">
                                    <img src="assets/img/logo-smp.png" alt="Logo SMP 25 Kota Jambi" loading="lazy">
                                    <span class="text-primary">SMP 25 Kota Jambi</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>

            <!-- Google Maps -->
            <section class="section-padding bg-light">
                <div class="container">
                    <div class="row">
                        <div class="col-12 text-center mb-4">
                            <h2 class="display-5 fw-bold text-primary mb-3">Lokasi Kami</h2>
                            <p class="lead text-muted">Temukan SMP 25 Kota Jambi di peta berikut.</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <div class="ratio ratio-16x9">
                                <iframe
                                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3988.186031211668!2d103.61896457428522!3d-1.638982898345769!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e258610d9c4fdf7%3A0x701786be51b58de8!2sSMP%20Negeri%2025%20Kota%20Jambi!5e0!3m2!1sid!2sid!4v1762912807034!5m2!1sid!2sid"
                                    width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                                    class="rounded shadow" referrerpolicy="no-referrer-when-downgrade"
                                    title="Peta Lokasi SMP 25 Kota Jambi">
                                </iframe>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    @endvolt

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const swiperEl = document.querySelector('.mySwiper');
            Object.assign(swiperEl, {
                autoplay: {
                    delay: 2500, // jeda 2.5 detik
                    disableOnInteraction: false, // tetap jalan walau user geser
                },
                loop: true,
                slidesPerView: 4,
                spaceBetween: 20,
                grabCursor: true,
                breakpoints: {
                    320: {
                        slidesPerView: 1
                    },
                    576: {
                        slidesPerView: 2
                    },
                    768: {
                        slidesPerView: 3
                    },
                    992: {
                        slidesPerView: 4
                    },
                }
            });
            swiperEl.initialize();
        });
    </script>
</x-guest.layout>
