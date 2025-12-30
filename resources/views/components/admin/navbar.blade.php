<ul class="menu-inner py-1">
    @php
        // Hitung pending confirmations jika role bukan Kepala
        $pending = Auth()->user()->role != 'Kepala' ? \App\Models\User::where('status', 'pending')->count() : null;
    @endphp
    <li class="menu-item {{ request()->is('home') ? 'active' : '' }} slide-up">
        <a href="/home"
            class="menu-link text-body {{ request()->is('home') ? 'bg-primary text-white' : '' }} menu-link-hover">
            <i class="menu-icon tf-icons mdi mdi-home-outline"></i>
            <div data-i18n="Beranda">Beranda</div>
        </a>
    </li>

    @if (Auth()->user()->role == 'Kepala')
        <li class="menu-item {{ request()->is('admins') ? 'active' : '' }} slide-up">
            <a href="{{ route('users.officer') }}"
                class="menu-link text-body {{ request()->is('admins') ? 'bg-primary text-white' : '' }} menu-link-hover">
                <i class="menu-icon tf-icons mdi mdi-human"></i>
                <div data-i18n="Admin">Akun Admin</div>
            </a>
        </li>

        <li class="menu-item {{ request()->is('reports/*') ? 'active' : '' }} slide-up">
            <a href="#" class="menu-link text-body menu-toggle menu-link-hover">
                <i class="menu-icon tf-icons mdi mdi-file-document"></i>
                <div data-i18n="report">Laporan</div>
            </a>
            <ul class="menu-sub slide-up">
                <li class="menu-item">
                    <a href="{{ route('reports.members') }}"
                        class="menu-link text-body {{ request()->is('reports/members') ? 'bg-light text-primary' : '' }}">
                        <div data-i18n="reports-members">Laporan Anggota</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('reports.books') }}"
                        class="menu-link text-body {{ request()->is('reports/books') ? 'bg-light text-primary' : '' }}">
                        <div data-i18n="reports-books">Laporan Buku</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('reports.borrow') }}"
                        class="menu-link text-body {{ request()->is('reports/borrow') ? 'bg-light text-primary' : '' }}">
                        <div data-i18n="reports-borrow">Laporan Peminjaman</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('reports.return') }}"
                        class="menu-link text-body {{ request()->is('reports/return') ? 'bg-light text-primary' : '' }}">
                        <div data-i18n="reports-return">Laporan Pengembalian</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('reports.penalties') }}"
                        class="menu-link text-body {{ request()->is('reports/penalties') ? 'bg-light text-primary' : '' }}">
                        <div data-i18n="reports-penalties">Laporan Denda</div>
                    </a>
                </li>
            </ul>
        </li>
    @else
        <li class="menu-item {{ request()->is(['users', 'confirmation-account']) ? 'active' : '' }} slide-up">
            <a href="/users"
                class="menu-link text-body menu-toggle {{ request()->is('users') ? 'bg-primary text-white' : '' }} menu-link-hover">
                <i class="menu-icon tf-icons mdi mdi-human"></i>
                <div data-i18n="Users">Users</div>
                <div
                    class="badge bg-danger rounded-pill ms-auto {{ $pending == null || $pending == 0 ? 'd-none' : '' }}">
                    {{ $pending }}
                </div>
            </a>
            <ul class="menu-sub slide-up">
                <li class="menu-item">
                    <a href="{{ route('users.index') }}"
                        class="menu-link text-body {{ request()->is('users') ? 'bg-light text-primary' : '' }}">
                        <div data-i18n="Data-User">Data User</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('confirmations.index') }}"
                        class="menu-link text-body {{ request()->is('confirmation-account') ? 'bg-light text-primary' : '' }}">
                        <div data-i18n="Konfirmasi-Akun">Konfirmasi Akun</div>
                        <div
                            class="badge bg-danger rounded-pill ms-auto {{ $pending == null || $pending == 0 ? 'd-none' : '' }}">
                            {{ $pending }}
                        </div>
                    </a>
                </li>
            </ul>
        </li>

        <li class="menu-item {{ request()->is('categories') ? 'active' : '' }} slide-up">
            <a href="/categories"
                class="menu-link text-body {{ request()->is('categories') ? 'bg-primary text-white' : '' }} menu-link-hover">
                <i class="menu-icon tf-icons mdi mdi-shape"></i>
                <div data-i18n="categories">Kategori Buku</div>
            </a>
        </li>

        <li class="menu-item {{ request()->is('books') ? 'active' : '' }} slide-up">
            <a href="/books"
                class="menu-link text-body {{ request()->is('books') ? 'bg-primary text-white' : '' }} menu-link-hover">
                <i class="menu-icon tf-icons mdi mdi-book"></i>
                <div data-i18n="books">Buku</div>
            </a>
        </li>

        <li class="menu-item {{ request()->is('transactions/borrow') ? 'active' : '' }} slide-up">
            <a href="/transactions/borrow"
                class="menu-link text-body {{ request()->is('transactions/borrow') ? 'bg-primary text-white' : '' }} menu-link-hover">
                <i class="menu-icon tf-icons mdi mdi-sync-circle"></i>
                <div data-i18n="transactions">Peminjaman</div>
            </a>
        </li>

        <li class="menu-item {{ request()->is('transactions/return') ? 'active' : '' }} slide-up">
            <a href="/transactions/return"
                class="menu-link text-body {{ request()->is('transactions/return') ? 'bg-primary text-white' : '' }} menu-link-hover">
                <i class="menu-icon tf-icons mdi mdi-sync-circle"></i>
                <div data-i18n="transactions">Pengembalian</div>
            </a>
        </li>

        <li class="menu-item {{ request()->is('admin/reviews') ? 'active' : '' }} slide-up">
            <a href="/admin/reviews"
                class="menu-link d-flex justify-content-between align-items-center text-body 
        {{ request()->is('admin/reviews') ? 'bg-primary text-white' : '' }} menu-link-hover">

                <div class="d-flex align-items-center gap-2">
                    <i class="menu-icon tf-icons mdi mdi-star-circle"></i>
                    <div data-i18n="reviews">Ulasan</div>
                </div>

                @if ($newReviewsCount > 0)
                    <span class="badge bg-danger rounded-pill">{{ $newReviewsCount }}</span>
                @endif
            </a>
        </li>


        <li class="menu-item {{ request()->is('reports/*') ? 'active' : '' }} slide-up">
            <a href="#" class="menu-link text-body menu-toggle menu-link-hover">
                <i class="menu-icon tf-icons mdi mdi-file-document"></i>
                <div data-i18n="report">Laporan</div>
            </a>
            <ul class="menu-sub slide-up">
                <li class="menu-item">
                    <a href="{{ route('reports.members') }}"
                        class="menu-link text-body {{ request()->is('reports/members') ? 'bg-light text-primary' : '' }}">
                        <div data-i18n="reports-members">Laporan Anggota</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('reports.books') }}"
                        class="menu-link text-body {{ request()->is('reports/books') ? 'bg-light text-primary' : '' }}">
                        <div data-i18n="reports-books">Laporan Buku</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('reports.borrow') }}"
                        class="menu-link text-body {{ request()->is('reports/borrow') ? 'bg-light text-primary' : '' }}">
                        <div data-i18n="reports-borrow">Laporan Peminjaman</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('reports.return') }}"
                        class="menu-link text-body {{ request()->is('reports/return') ? 'bg-light text-primary' : '' }}">
                        <div data-i18n="reports-return">Laporan Pengembalian</div>
                    </a>
                </li>
                <li class="menu-item">
                    <a href="{{ route('reports.penalties') }}"
                        class="menu-link text-body {{ request()->is('reports/penalties') ? 'bg-light text-primary' : '' }}">
                        <div data-i18n="reports-penalties">Laporan Denda</div>
                    </a>
                </li>
            </ul>
        </li>
    @endif
</ul>

<style>
    /* Animasi slide-up untuk menu items */
    .slide-up {
        animation: slideUp 0.6s ease-out;
        animation-fill-mode: both;
    }

    .slide-up:nth-child(1) {
        animation-delay: 0.1s;
    }

    .slide-up:nth-child(2) {
        animation-delay: 0.2s;
    }

    .slide-up:nth-child(3) {
        animation-delay: 0.3s;
    }

    .slide-up:nth-child(4) {
        animation-delay: 0.4s;
    }

    .slide-up:nth-child(5) {
        animation-delay: 0.5s;
    }

    .slide-up:nth-child(6) {
        animation-delay: 0.6s;
    }

    .slide-up:nth-child(7) {
        animation-delay: 0.7s;
    }

    /* Hover effect untuk menu links */
    .menu-link-hover {
        transition: all 0.3s ease;
        border-radius: 8px;
        margin: 2px 8px;
    }

    .menu-link-hover:hover {
        background-color: rgba(102, 126, 234, 0.1) !important;
        color: #667eea !important;
        transform: translateX(5px);
    }

    /* Active state */
    .menu-item.active .menu-link {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%) !important;
        color: white !important;
        border-radius: 8px;
        margin: 2px 8px;
    }

    /* Submenu styling */
    .menu-sub {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 8px;
        margin: 4px 8px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .menu-sub .menu-link:hover {
        background-color: #f8f9fa !important;
        color: #667eea !important;
    }
</style>
