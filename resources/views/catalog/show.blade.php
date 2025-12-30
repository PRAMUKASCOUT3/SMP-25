<x-guest.layout>
    <x-slot name="title">Book {{ $book->title }}</x-slot>

    <div class="fade-in">
        <!-- Header dengan gradien -->
        <section class="bg-gradient text-white py-5 mb-5">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-12 text-center slide-up">
                        <h1 class="display-4 fw-bold mb-3">Detail Buku</h1>
                        <p class="lead mb-0">Informasi lengkap mengenai buku yang Anda pilih</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Detail Buku -->
        <section class="container mb-5">
            <div class="row g-4 slide-up">
                <div class="col-lg-5 col-12">
                    <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                        <div class="position-relative">
                            <img src="{{ Storage::url($book->image) }}" class="card-img-top img-fluid" alt="Cover Buku {{ $book->title }}"
                                 style="height: 500px; object-fit: cover;" loading="lazy">
                            <div class="position-absolute top-0 end-0 m-3">
                                <span class="badge bg-primary fs-6 px-3 py-2 rounded-pill">{{ $book->category->name }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 col-12">
                    <div class="card shadow-lg border-0 rounded-4 h-100">
                        <div class="card-body p-4">
                            <h2 class="card-title fw-bold text-primary mb-3 lh-1">{{ $book->title }}</h2>
                            <p class="card-text text-muted mb-4 fs-5">{{ $book->synopsis }}</p>

                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="mdi mdi-book-alphabet"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Jenis Buku</small>
                                            <span class="fw-semibold">{{ $book->type }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="mdi mdi-identifier"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">ISBN</small>
                                            <span class="fw-semibold">{{ $book->isbn }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="mdi mdi-counter"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Jumlah Buku</small>
                                            <span class="fw-semibold">{{ $book->book_count }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="mdi mdi-face-man"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Penulis</small>
                                            <span class="fw-semibold">{{ $book->author }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="mdi mdi-clipboard-text-clock"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Tahun Terbit</small>
                                            <span class="fw-semibold">{{ $book->year_published }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="mdi mdi-domain"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Penerbit</small>
                                            <span class="fw-semibold">{{ $book->publisher }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-dark text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="mdi mdi-bookshelf"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Rak Buku</small>
                                            <span class="fw-semibold">{{ $book->bookshelf }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-light text-dark rounded-circle d-flex align-items-center justify-content-center me-3 border" style="width: 40px; height: 40px;">
                                            <i class="mdi mdi-clipboard-text"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Sumber Buku</small>
                                            <span class="fw-semibold">{{ $book->source }}</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="mdi mdi-cash"></i>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Harga Buku</small>
                                            <span class="fw-semibold">Rp {{ number_format($book->price, 0, ',', '.') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Rating dan Komentar -->
                            <div class="mt-4">
                                <h4 class="fw-bold text-primary mb-3">Beri Rating dan Komentar</h4>

                                @auth
                                    <form action="{{ route('catalog.rating.store', $book->id) }}" method="post" class="mb-4">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label fw-semibold">Rating Bintang</label>
                                            <div class="rating-stars">
                                                <input type="hidden" name="rating" id="rating-input" value="0">
                                                <i class="mdi mdi-star-outline star" data-rating="1"></i>
                                                <i class="mdi mdi-star-outline star" data-rating="2"></i>
                                                <i class="mdi mdi-star-outline star" data-rating="3"></i>
                                                <i class="mdi mdi-star-outline star" data-rating="4"></i>
                                                <i class="mdi mdi-star-outline star" data-rating="5"></i>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label for="comment" class="form-label fw-semibold">Komentar</label>
                                            <textarea class="form-control" id="comment" name="comment" rows="3" placeholder="Tulis komentar Anda tentang buku ini..." required></textarea>
                                        </div>
                                        <button type="submit" class="btn btn-success">Kirim Rating & Komentar</button>
                                    </form>
                                @else
                                    <div class="alert alert-info">
                                        <i class="mdi mdi-information-outline me-2"></i>
                                        <strong>Login diperlukan</strong> untuk memberikan rating dan komentar.
                                        <a href="{{ route('login') }}" class="alert-link">Masuk sekarang</a>
                                    </div>
                                @endauth

                                <!-- Daftar Komentar -->
                                <div class="mt-4">
                                    <h5 class="fw-bold text-primary mb-3">Komentar Pengguna</h5>
                                    @forelse($book->ratings ?? [] as $rating)
                                        <div class="card mb-3 border-0 bg-light">
                                            <div class="card-body">
                                                <div class="d-flex align-items-center mb-2">
                                                    <div class="rating-display me-3">
                                                        @for($i = 1; $i <= 5; $i++)
                                                            <i class="mdi {{ $i <= $rating->rating ? 'mdi-star text-warning' : 'mdi-star-outline text-muted' }}"></i>
                                                        @endfor
                                                    </div>
                                                    <small class="text-muted">{{ $rating->user->name ?? 'Anonim' }} • {{ $rating->created_at->diffForHumans() }}</small>
                                                </div>
                                                <p class="mb-0">{{ $rating->comment }}</p>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="text-center text-muted py-4">
                                            <i class="mdi mdi-comment-outline fs-1 mb-2"></i>
                                            <p>Belum ada komentar. Jadilah yang pertama memberikan rating!</p>
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            <!-- Form Peminjaman -->
                            <div class="mt-4">
                                @include('catalog.store')
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Rekomendasi Buku -->
        <section class="bg-light py-5">
            <div class="container">
                <div class="row mb-4">
                    <div class="col-12 text-center slide-up">
                        <h3 class="display-5 fw-bold text-primary mb-3">Kamu Mungkin Juga Suka</h3>
                        <p class="lead text-muted">Temukan buku menarik lainnya dari koleksi kami</p>
                    </div>
                </div>
                <div class="row g-4">
                    @foreach ($books as $recommendedBook)
                        <div class="col-sm-6 col-lg-4 slide-up">
                            <div class="card h-100 shadow-sm border-0 rounded-3 card-hover overflow-hidden">
                                <div class="position-relative">
                                    <a href="{{ route('catalog.show', $recommendedBook->id) }}">
                                        <img class="card-img-top" src="{{ Storage::url($recommendedBook->image) }}"
                                             alt="Cover {{ $recommendedBook->title }}" style="height: 250px; object-fit: cover;" loading="lazy">
                                    </a>
                                    <div class="position-absolute top-0 start-0 m-2">
                                        <span class="badge bg-primary">{{ Str::limit($recommendedBook->category->name, 20, '...') }}</span>
                                    </div>
                                </div>
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title fw-bold">
                                        <a href="{{ route('catalog.show', $recommendedBook->id) }}" class="text-decoration-none text-dark">
                                            {{ Str::limit($recommendedBook->title, 40, '...') }}
                                        </a>
                                    </h5>
                                    <p class="card-text text-muted flex-grow-1">{{ Str::limit($recommendedBook->synopsis, 80, '...') }}</p>
                                    <a href="{{ route('catalog.show', $recommendedBook->id) }}" class="btn btn-primary mt-auto">
                                        <i class="mdi mdi-eye me-1"></i>Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </div>

    <script>
        // Perbaikan z-index modal saat dibuka
        document.getElementById('modalId').addEventListener('show.bs.modal', function () {
            document.querySelector('.modal-backdrop').style.zIndex = '9999';
            this.style.zIndex = '10000';
        });

        // Rating bintang interaktif
        document.addEventListener('DOMContentLoaded', function() {
            const stars = document.querySelectorAll('.rating-stars .star');
            const ratingInput = document.getElementById('rating-input');

            stars.forEach(star => {
                star.addEventListener('click', function() {
                    const rating = this.getAttribute('data-rating');
                    ratingInput.value = rating;

                    // Reset semua bintang
                    stars.forEach(s => s.className = 'mdi mdi-star-outline star');

                    // Isi bintang sesuai rating
                    for(let i = 0; i < rating; i++) {
                        stars[i].className = 'mdi mdi-star star text-warning';
                    }
                });

                star.addEventListener('mouseover', function() {
                    const rating = this.getAttribute('data-rating');
                    for(let i = 0; i < rating; i++) {
                        stars[i].className = 'mdi mdi-star star text-warning';
                    }
                });

                star.addEventListener('mouseout', function() {
                    const currentRating = ratingInput.value;
                    stars.forEach(s => s.className = 'mdi mdi-star-outline star');
                    for(let i = 0; i < currentRating; i++) {
                        stars[i].className = 'mdi mdi-star star text-warning';
                    }
                });
            });
        });
    </script>

    <style>
        .bg-gradient {
            background: linear-gradient(135deg, #667eea 0%, #ffffff 100%);
        }
        .fade-in {
            animation: fadeIn 1s ease-in;
        }
        .slide-up {
            animation: slideUp 0.8s ease-out;
            animation-fill-mode: both;
        }
        .slide-up:nth-child(1) { animation-delay: 0.1s; }
        .slide-up:nth-child(2) { animation-delay: 0.2s; }
        .slide-up:nth-child(3) { animation-delay: 0.3s; }
        .slide-up:nth-child(4) { animation-delay: 0.4s; }
        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        @keyframes slideUp {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        /* Perbaikan z-index modal */
        .modal {
            z-index: 10000 !important;
        }
        .modal-backdrop {
            z-index: 9999 !important;
        }
        .modal-backdrop.show {
            z-index: 9999 !important;
        }

        /* Styling untuk rating bintang */
        .rating-stars {
            display: flex;
            gap: 5px;
        }
        .rating-stars .star {
            font-size: 24px;
            cursor: pointer;
            transition: color 0.2s ease;
        }
        .rating-stars .star:hover {
            color: #ffc107 !important;
        }
        .rating-display {
            display: flex;
            gap: 2px;
        }
        .rating-display .mdi {
            font-size: 16px;
        }
    </style>
</x-guest.layout>
