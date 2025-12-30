<x-admin.layout>
    <div class="container-fluid">
        <x-slot name="title">Ulasan</x-slot>
        <div class="card mb-3">
            <div class="row">
                <div class="col-12 col-md-6">
                    <div class="card-body">
                        <h4 class="card-title display-6 mb-4 text-truncate lh-sm fw-bold">
                            Data Manajeman Ulasan
                        </h4>
                    </div>
                </div>
                <div class="col-12 col-md-6 position-relative text-center align-self-end d-none d-md-block">
                    <img src="https://demos.themeselection.com/materio-bootstrap-html-admin-template/assets/img/front-pages/landing-page/sitting-girl-with-laptop.png"
                        class="card-img-position bottom-0 w-25 end-0 scaleX-n1-rtl" alt="View Profile">
                </div>
            </div>
        </div>
        
        <div class="card shadow-sm border-0">
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Buku</th>
                                <th>Pengguna</th>
                                <th>Rating</th>
                                <th>Komentar</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse ($reviews as $review)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>

                                    {{-- Judul Buku --}}
                                    <td>
                                        <strong>{{ $review->book->title }}</strong>
                                        <br>
                                        <span class="text-muted small">ID: {{ $review->book_id }}</span>
                                    </td>

                                    {{-- User --}}
                                    <td>{{ $review->user->name }}</td>

                                    {{-- Rating Bintang --}}
                                    <td>
                                        @for ($i = 1; $i <= 5; $i++)
                                            <i
                                                class="mdi mdi-star{{ $i <= $review->rating ? ' text-warning' : '-outline text-muted' }}"></i>
                                        @endfor
                                    </td>

                                    <td>{{ $review->comment }}</td>

                                    <td>{{ $review->created_at->format('d M Y') }}</td>

                                    <td>
                                        <form action="{{ route('admin.reviews.destroy', $review->id) }}" method="POST"
                                            onsubmit="return confirm('Hapus ulasan ini?');">
                                            @csrf
                                            @method('DELETE')

                                            <button class="btn btn-sm btn-danger">
                                                <i class="mdi mdi-trash-can-outline"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        <i class="mdi mdi-alert-circle-outline"></i> Belum ada ulasan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $reviews->links() }}
                </div>

            </div>
        </div>

    </div>
    </x-guest.layout>
