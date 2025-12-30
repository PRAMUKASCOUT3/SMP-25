<?php

use function Livewire\Volt\{state};
use Carbon\Carbon;

state(['user' => fn() => Auth::user()]);

?>

<x-guest.layout>
    <x-slot name="title">Profile User</x-slot>
    @volt
        <div class="fade-in">
            <!-- Header dengan gradien -->
            <section class="bg-gradient text-white py-5 mb-5">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-12 text-center slide-up">
                            <h1 class="display-4 fw-bold mb-3">Profil Anggota</h1>
                            <p class="lead mb-0">Informasi lengkap tentang profil Anda sebagai anggota perpustakaan SMP 25 Kota Jambi</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Profil Section -->
            <div class="container mb-5">
                <div class="row g-4">
                    <!-- Card Profil Utama -->
                    <div class="col-lg-4 col-12 slide-up">
                        <div class="card shadow-lg border-0 rounded-4 text-center h-100">
                            <div class="card-body d-flex flex-column align-items-center p-4">
                                <div class="mb-4">
                                    <img src="https://api.dicebear.com/9.x/adventurer-neutral/svg?seed={{ Auth()->user()->name }}"
                                         class="rounded-circle border border-4 border-primary shadow" alt="Foto Profil {{ $user->name }}"
                                         width="120" height="120" loading="lazy">
                                </div>
                                <h4 class="card-title fw-bold text-primary mb-2">{{ $user->name }}</h4>
                                <span class="badge bg-primary fs-6 px-3 py-2 rounded-pill mb-3">{{ $user->role }}</span>
                                <div class="mt-auto">
                                    <p class="text-muted small mb-0">Anggota sejak {{ $user->created_at->format('M Y') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Informasi Detail -->
                    <div class="col-lg-8 col-12 slide-up">
                        <div class="card shadow-lg border-0 rounded-4 h-100">
                            <div class="card-header bg-light border-0 py-3">
                                <h4 class="card-title mb-0 fw-bold text-primary">
                                    <i class="mdi mdi-account-details me-2"></i>Detail Informasi
                                </h4>
                            </div>
                            <div class="card-body p-4">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center p-3 bg-light rounded-3">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                                <i class="mdi mdi-identifier"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block fw-semibold">NIS/NIP</small>
                                                <span class="fw-bold">{{ $user->identify }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center p-3 bg-light rounded-3">
                                            <div class="bg-info text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                                <i class="mdi mdi-account"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block fw-semibold">Nama Lengkap</small>
                                                <span class="fw-bold">{{ $user->name }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center p-3 bg-light rounded-3">
                                            <div class="bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                                <i class="mdi mdi-calendar"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block fw-semibold">Tanggal Lahir</small>
                                                <span class="fw-bold">{{ Carbon::parse($user->birthdate)->format('d M Y') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center p-3 bg-light rounded-3">
                                            <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                                <i class="mdi mdi-gender-male-female"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block fw-semibold">Jenis Kelamin</small>
                                                <span class="fw-bold">{{ $user->gender }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center p-3 bg-light rounded-3">
                                            <div class="bg-danger text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                                <i class="mdi mdi-phone"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block fw-semibold">Telepon</small>
                                                <span class="fw-bold">{{ $user->telp }}</span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center p-3 bg-light rounded-3">
                                            <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                                <i class="mdi mdi-calendar-check"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block fw-semibold">Bergabung Pada</small>
                                                <span class="fw-bold">{{ $user->created_at->format('d M Y') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    @endvolt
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
            @keyframes fadeIn {
                from { opacity: 0; }
                to { opacity: 1; }
            }
            @keyframes slideUp {
                from { transform: translateY(30px); opacity: 0; }
                to { transform: translateY(0); opacity: 1; }
            }
        </style>
</x-guest.layout>
