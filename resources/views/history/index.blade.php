<x-guest.layout>
    <x-slot name="title">History Catalog Book</x-slot>
    @include('layouts.table')

    <div class="fade-in">
        <!-- Header dengan gradien -->
        <section class="bg-gradient text-white py-5 mb-5">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-12 text-center slide-up">
                        <h1 class="display-4 fw-bold mb-3">Riwayat Peminjaman</h1>
                        <p class="lead mb-0">Pantau semua aktivitas peminjaman buku Anda di perpustakaan SMP 25 Kota
                            Jambi</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Tabel Riwayat -->
        <div class="container mb-5 slide-up">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-light border-0 py-4">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3"
                            style="width: 50px; height: 50px;">
                            <i class="mdi mdi-history"></i>
                        </div>
                        <div>
                            <h4 class="card-title mb-1 fw-bold text-primary">Riwayat Peminjaman Buku</h4>
                            <p class="mb-0 text-muted">Data riwayat peminjaman untuk {{ auth()->user()->name }}</p>
                        </div>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table id="example" class="table table-striped table-hover mb-0">
                            <thead class="table-primary">
                                <tr>
                                    <th class="border-0 fw-bold py-3">
                                        <i class="mdi mdi-calendar-plus me-2"></i>Tanggal Pinjam
                                    </th>
                                    <th class="border-0 fw-bold py-3">
                                        <i class="mdi mdi-calendar-check me-2"></i>Tanggal Kembali
                                    </th>
                                    <th class="border-0 fw-bold py-3">
                                        <i class="mdi mdi-information me-2"></i>Status
                                    </th>
                                    <th class="border-0 fw-bold py-3">
                                        <i class="mdi mdi-cash me-2"></i>Total Denda
                                    </th>
                                    <th class="border-0 fw-bold py-3">
                                        <i class="mdi mdi-alert-circle me-2"></i>Status Denda
                                    </th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($transactions as $item)
                                    <tr class="align-middle">
                                        <td class="py-3">
                                            @if ($item->borrow_date)
                                                <div class="d-flex align-items-center">
                                                    <i class="mdi mdi-calendar text-primary me-2"></i>
                                                    {{ \Carbon\Carbon::parse($item->borrow_date)->format('d M Y') }}
                                                </div>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="py-3">
                                            @if ($item->return_date)
                                                <div class="d-flex align-items-center">
                                                    <i class="mdi mdi-calendar-check text-success me-2"></i>
                                                    {{ \Carbon\Carbon::parse($item->return_date)->format('d M Y') }}
                                                </div>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="py-3">
                                            @php
                                                $statusClass = match (strtolower($item->status->name)) {
                                                    'dipinjam' => 'bg-warning',
                                                    'dikembalikan' => 'bg-success',
                                                    'terlambat' => 'bg-danger',
                                                    default => 'bg-secondary',
                                                };
                                            @endphp
                                            <span class="badge {{ $statusClass }} fs-6 px-3 py-2 rounded-pill">
                                                {{ $item->status->name }}
                                            </span>
                                        </td>
                                        <td class="py-3">
                                            @if ($item->penalty_total > 0)
                                                <div class="d-flex align-items-center">
                                                    <i class="mdi mdi-cash text-danger me-2"></i>
                                                    <span class="fw-bold text-danger">Rp
                                                        {{ number_format($item->penalty_total, 0, ',', '.') }}</span>
                                                </div>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="py-3">
                                            @if ($item->penalties->first())
                                                @php
                                                    $penaltyStatus = $item->penalties->first()->status;
                                                    $penaltyClass = match (strtolower($penaltyStatus)) {
                                                        'lunas' => 'bg-success',
                                                        'belum dibayar' => 'bg-danger',
                                                        default => 'bg-warning',
                                                    };
                                                @endphp
                                                <span class="badge {{ $penaltyClass }} fs-6 px-3 py-2 rounded-pill">
                                                    {{ $penaltyStatus }}
                                                </span>
                                            @elseif (!$item->penalties->first() && $item->penalty_total > 0)
                                                <span class="badge bg-danger fs-6 px-3 py-2 rounded-pill">Belum
                                                    Dibayar</span>
                                            @elseif ($item->penalty_total == 0)
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="mt-4 d-flex justify-content-center">
                            {{ $transactions->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
                @if ($transactions->isEmpty())
                    <div class="card-body text-center py-5">
                        <div class="empty-state">
                            <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" fill="currentColor"
                                class="bi bi-book text-muted mb-3" viewBox="0 0 16 16">
                                <path
                                    d="M1 2.828c.885-.37 2.154-.769 3.388-.893 1.33-.134 2.458.063 3.112.752v9.746c-.935-.53-2.12-.603-3.213-.493-1.18.12-2.37.461-3.287.811V2.828zm7.5-.141c.654-.689 1.782-.886 3.112-.752 1.234.124 2.503.523 3.388.893v9.923c-.918-.35-2.107-.692-3.287-.81-1.094-.111-2.278-.039-3.213.492V2.687zM8 1.783C7.015.936 5.587.81 4.287.94c-1.514.153-3.042.672-3.994 1.105A.5.5 0 0 0 0 2.5v11a.5.5 0 0 0 .707.455c.882-.4 2.303-.881 3.68-1.02 1.409-.142 2.59.087 3.223.877a.5.5 0 0 0 .78 0c.633-.79 1.814-1.019 3.222-.877 1.378.139 2.8.62 3.681 1.02A.5.5 0 0 0 16 13.5v-11a.5.5 0 0 0-.293-.455c-.952-.433-2.48-.952-3.994-1.105C10.413.809 8.985.936 8 1.783z" />
                            </svg>
                            <h5 class="text-muted">Belum ada riwayat peminjaman</h5>
                            <p class="text-muted">Mulai pinjam buku untuk melihat riwayat di sini.</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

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

        .table th {
            border-top: none;
            font-size: 0.9rem;
        }

        .table td {
            vertical-align: middle;
        }

        .empty-state svg {
            opacity: 0.5;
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
    </style>
</x-guest.layout>
