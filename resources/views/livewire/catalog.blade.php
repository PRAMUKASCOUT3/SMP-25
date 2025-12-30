<div class="fade-in">
    <!-- Header dengan gradien -->
    <div class="card-header bg-gradient text-white rounded-top-3 py-4 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div class="d-flex align-items-center gap-3">
                <h5 class="mb-0 fw-bold">Katalog Buku</h5>
                <i wire:loading class="mdi mdi-loading mdi-spin mdi-24px"></i>
            </div>
            <div class="d-flex flex-wrap align-items-center gap-3">
                <!-- Select Kategori -->
                <div style="flex: 1 1 200px;">
                    <select class="form-select bg-white border-0 shadow-sm" wire:model.live="category_id">
                        <option value="">Pilih Kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}">{{ Str::limit($category->name, 35, '...') }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Input Pencarian -->
                <div class="input-group" style="flex: 2 1 300px;">
                    <input wire:model.live="search" type="text" class="form-control bg-white border-0 shadow-sm"
                        placeholder="Cari judul buku..." aria-label="Search">
                    <button class="btn btn-outline-light bg-primary text-white" type="button">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
                            class="bi bi-search" viewBox="0 0 16 16">
                            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001
                        c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0
                        1.415-1.414l-3.85-3.85a1.007 1.007 0 0
                        0-.115-.1zM12 6.5a5.5 5.5 0 1
                        1-11 0 5.5 5.5 0 0 1 11 0z" />
                        </svg>
                    </button>
                </div>
            </div>

        </div>
    </div>

    <!-- Body -->
    <div class="card-body bg-light">
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-4">
            @if ($books->isNotEmpty())
                @foreach ($books as $book)
                    <div class="col slide-up">
                        <div class="card h-100 shadow-sm border-0 card-hover rounded-3 overflow-hidden">
                            <div class="position-relative">
                                <img src="{{ Storage::url($book->image) }}" class="card-img-top"
                                    alt="{{ $book->title }}" loading="lazy" style="height: 250px; object-fit: cover;">
                                <div class="card-img-overlay d-flex align-items-end p-0">
                                    <div class="bg-gradient-overlay w-100 p-3">
                                        <h5 class="card-title text-white fw-bold mb-1">
                                            {{ Str::limit($book->title, 30, '...') }}
                                        </h5>
                                        <p class="card-text text-white-50 small mb-2">
                                            {{ Str::limit($book->synopsis, 50, '...') }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <div class="card-body d-flex flex-column">

                                {{-- ⭐ RATING DI SINI --}}
                                <div class="mb-2">

                                    @php
                                        $avg = $book->ratings_avg_rating;
                                        $rounded = floor($avg);
                                    @endphp

                                    @if ($avg)
                                        @for ($i = 1; $i <= 5; $i++)
                                            @if ($i <= $rounded)
                                                <i class="mdi mdi-star text-warning"></i>
                                            @else
                                                <i class="mdi mdi-star-outline text-warning"></i>
                                            @endif
                                        @endfor
                                        <span class="text-muted small">({{ number_format($avg, 1) }})</span>
                                    @else
                                        <span class="text-muted small">Belum ada rating</span>
                                    @endif

                                </div>
                                {{-- ⭐ END RATING --}}

                                <p class="text-muted small mb-3">
                                    {{ $book->category->name ?? 'Tanpa Kategori' }}
                                </p>

                                <a href="{{ route('catalog.show', $book->id) }}" class="btn btn-primary mt-auto w-100">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="col-12 py-5 mx-auto d-flex justify-content-center">
                    <div class="text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor"
                            class="bi bi-book text-muted mb-3" viewBox="0 0 16 16">
                            <path
                                d="M1 2.828c.885-.37 2.154-.769 3.388-.893 1.33-.134 2.458.063 3.112.752v9.746c-.935-.53-2.12-.603-3.213-.493-1.18.12-2.37.461-3.287.811V2.828zm7.5-.141c.654-.689 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492V2.687zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.809 8.985.936 8 1.783z" />
                        </svg>
                        <h5 class="text-muted">Tidak ada buku ditemukan</h5>
                        <p class="text-muted">Coba ubah kriteria pencarian atau kategori.</p>
                    </div>
                </div>
            @endif
        </div>


        <!-- Pagination jika diperlukan -->
        @if ($books->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $books->links() }}
            </div>
        @endif
    </div>

    <style>
        .bg-gradient {
            background: linear-gradient(135deg, #667eea 0%, #ffffff 100%);
        }

        .bg-gradient-overlay {
            background: linear-gradient(to top, rgba(0, 0, 0, 0.8) 0%, rgba(0, 0, 0, 0.4) 50%, transparent 100%);
        }

        .fade-in {
            animation: fadeIn 1s ease-in;
        }

        .slide-up {
            animation: slideUp 0.8s ease-out;
            animation-fill-mode: both;
        }

        .slide-up:nth-child(odd) {
            animation-delay: 0.1s;
        }

        .slide-up:nth-child(even) {
            animation-delay: 0.2s;
        }

        .card-hover {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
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
                transform: translateY(30px);
                opacity: 0;
            }

            to {
                transform: translateY(0);
                opacity: 1;
            }
        }

        .empty-state svg {
            opacity: 0.5;
        }
    </style>
</div>
