<x-auth.layout>
    <x-slot name="title">Home</x-slot>

    <!-- Welcome Section -->
    <div class="bg-gradient-to-r from-library-green to-green-500 text-white rounded-lg shadow-lg p-6 mb-6">
        <div class="flex flex-col md:flex-row items-center">
            <div class="md:w-1/2">
                <h4 class="text-3xl font-bold mb-4">
                    Halo, {{ Auth()->user()->name }}!
                </h4>
                <p class="text-lg">
                    Semoga kamu dapat menyelesaikan setiap tugas yang ada di hadapanmu dengan baik.
                </p>
            </div>
            <div class="md:w-1/2 text-center">
                <img src="https://demos.themeselection.com/materio-bootstrap-html-admin-template/assets/img/front-pages/landing-page/sitting-girl-with-laptop.png"
                    class="w-32 mx-auto" alt="View Profile">
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
        <!-- Users -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-library-blue">
            <div class="flex items-center">
                <i class="fas fa-users text-3xl text-library-blue mr-4"></i>
                <div>
                    <h3 class="text-2xl font-bold text-gray-800">
                        {{ \App\Models\User::count() }}
                    </h3>
                    <p class="text-gray-600">Total Pengguna</p>
                </div>
            </div>
        </div>

        <!-- Books -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-library-green">
            <div class="flex items-center">
                <i class="fas fa-book text-3xl text-library-green mr-4"></i>
                <div>
                    <h3 class="text-2xl font-bold text-gray-800">
                        {{ \App\Models\Book::count() }}
                    </h3>
                    <p class="text-gray-600">Total Buku</p>
                </div>
            </div>
        </div>

        <!-- Borrowers (Status 2 = Konfirmasi Pinjam) -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-blue-500">
            <div class="flex items-center">
                <i class="fas fa-hand-holding text-3xl text-blue-500 mr-4"></i>
                <div>
                    <h3 class="text-2xl font-bold text-gray-800">
                        {{ $activeBorrow }}
                    </h3>
                    <p class="text-gray-600">Peminjam Aktif</p>
                </div>
            </div>
        </div>

        <!-- Returns (Status != 2 = Dikembalikan) -->
        <div class="bg-white rounded-lg shadow-md p-6 border-l-4 border-green-600">
            <div class="flex items-center">
                <i class="fas fa-undo text-3xl text-green-600 mr-4"></i>
                <div>
                    <h3 class="text-2xl font-bold text-gray-800">
                        {{ $returned }}
                    </h3>
                    <p class="text-gray-600">Buku Dikembalikan</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Diagram Section -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- Diagram Peminjaman -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Diagram Peminjaman</h2>
            <canvas id="borrowChart" height="150"></canvas>
        </div>

        <!-- Diagram Pengembalian -->
        <div class="bg-white rounded-lg shadow-md p-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Diagram Pengembalian</h2>
            <canvas id="returnChart" height="150"></canvas>
        </div>
    </div>

    <!-- Chart.js Script -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const borrowCtx = document.getElementById('borrowChart');
        const returnCtx = document.getElementById('returnChart');

        // Diagram Peminjaman
        new Chart(borrowCtx, {
            type: 'doughnut',
            data: {
                labels: @json($borrowData['labels']),
                datasets: [{
                    data: @json($borrowData['values']),
                    backgroundColor: ['#3b82f6', '#2563eb', '#ef4444'],
                    borderColor: '#fff',
                    borderWidth: 2,
                }]
            },
            options: {
                plugins: {
                    title: {
                        display: true,
                        text: 'Status Peminjaman Buku',
                        font: {
                            size: 16,
                            weight: 'bold'
                        }
                    },
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });

        // Diagram Pengembalian
        new Chart(returnCtx, {
            type: 'doughnut',
            data: {
                labels: @json($returnData['labels']),
                datasets: [{
                    data: @json($returnData['values']),
                    backgroundColor: ['#f59e0b', '#16a34a', '#dc2626', '#f87171', '#6b7280'],
                    borderColor: '#fff',
                    borderWidth: 2,
                }]
            },
            options: {
                plugins: {
                    title: {
                        display: true,
                        text: 'Status Pengembalian Buku',
                        font: {
                            size: 16,
                            weight: 'bold'
                        }
                    },
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>

</x-auth.layout>
