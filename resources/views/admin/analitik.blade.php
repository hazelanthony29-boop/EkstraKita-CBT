<x-app-layout>
    <div class="mb-6 sm:mb-8">
        <div class="inline-flex items-center gap-2 px-2.5 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-semibold mb-2">
            Visualisasi Data Sekolah
        </div>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-gray-900">Analitik & Grafik</h1>
        <p class="text-xs sm:text-sm text-gray-500 mt-1">
            Perbandingan minat siswa dan tingkat kehadiran di seluruh kegiatan ekstrakurikuler.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6">
            <div class="mb-4">
                <h2 class="text-base font-bold text-gray-900">Distribusi Anggota per Ekstrakurikuler</h2>
                <p class="text-xs text-gray-500 mt-0.5">Perbandingan jumlah siswa diterima dan pendaftar menunggu</p>
            </div>
            @if(count($chartAnggota['labels']) > 0)
                <div class="h-80">
                    <canvas id="chartAnggota"></canvas>
                </div>
            @else
                <div class="h-48 flex items-center justify-center text-sm text-gray-400">
                    Belum ada data ekstrakurikuler untuk ditampilkan.
                </div>
            @endif
        </div>

        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-5 sm:p-6">
            <div class="mb-4">
                <h2 class="text-base font-bold text-gray-900">Tingkat Kehadiran per Ekstrakurikuler (%)</h2>
                <p class="text-xs text-gray-500 mt-0.5">Persentase status Hadir dari seluruh catatan absensi masing-masing kegiatan</p>
            </div>
            @if(count($chartKehadiran['labels']) > 0)
                <div class="h-80">
                    <canvas id="chartKehadiran"></canvas>
                </div>
            @else
                <div class="h-48 flex items-center justify-center text-sm text-gray-400">
                    Belum ada data absensi untuk ditampilkan.
                </div>
            @endif
        </div>
    </div>

    @if(count($chartAnggota['labels']) > 0 || count($chartKehadiran['labels']) > 0)
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.6/dist/chart.umd.min.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const anggotaCanvas = document.getElementById('chartAnggota');
                if (anggotaCanvas) {
                    const anggotaData = @json($chartAnggota);
                    new Chart(anggotaCanvas, {
                        type: 'bar',
                        data: {
                            labels: anggotaData.labels,
                            datasets: [
                                {
                                    label: 'Diterima',
                                    data: anggotaData.diterima,
                                    backgroundColor: '#111827',
                                    borderRadius: 6,
                                },
                                {
                                    label: 'Menunggu',
                                    data: anggotaData.menunggu,
                                    backgroundColor: '#F59E0B',
                                    borderRadius: 6,
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { position: 'bottom' } },
                            scales: {
                                y: { beginAtZero: true, ticks: { precision: 0 } },
                                x: { grid: { display: false } }
                            }
                        }
                    });
                }

                const kehadiranCanvas = document.getElementById('chartKehadiran');
                if (kehadiranCanvas) {
                    const kehadiranData = @json($chartKehadiran);
                    new Chart(kehadiranCanvas, {
                        type: 'bar',
                        data: {
                            labels: kehadiranData.labels,
                            datasets: [
                                {
                                    label: 'Kehadiran (%)',
                                    data: kehadiranData.persen,
                                    backgroundColor: '#2563EB',
                                    borderRadius: 6,
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: { legend: { display: false } },
                            scales: {
                                y: { beginAtZero: true, max: 100, ticks: { callback: (v) => v + '%' } },
                                x: { grid: { display: false } }
                            }
                        }
                    });
                }
            });
        </script>
    @endif
</x-app-layout>
