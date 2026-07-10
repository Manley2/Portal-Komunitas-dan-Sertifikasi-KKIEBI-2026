@extends('modules.admin.layouts.dashboard', [
    'activeTab' => 'dashboard',
])

@section('title', 'Dashboard - Pendaftaran Sertifikasi dan Lomba per Prodi')

@section('content')
    <div style="display: flex; flex-direction: column; gap: 24px;">
        <section class="card" id="panel-dashboard-sertifikasi">
            <div class="card-header">
                <div class="card-title">
                    <h2>Dashboard Sertifikasi</h2>
                    <span>Ringkasan peserta pendaftaran sertifikasi per program studi</span>
                </div>
            </div>

            @if (! $tableExists)
                <p>
                    Tabel pendaftaran belum tersedia. Jalankan migrasi database terlebih dahulu untuk melihat ringkasan data.
                </p>
            @elseif ($chartLabels->isEmpty())
                <p>Belum ada data pendaftaran yang dapat ditampilkan.</p>
            @else
                <div style="padding: 12px 6px 6px;">
                    <canvas id="prodiRegistrationChartSertifikasi" aria-label="Diagram batang jumlah peserta sertifikasi per prodi" role="img"></canvas>
                </div>
            @endif
        </section>

        <section class="card" id="panel-dashboard-lomba">
            <div class="card-header">
                <div class="card-title">
                    <h2>Dashboard Lomba</h2>
                    <span>Ringkasan peserta pendaftaran lomba per program studi</span>
                </div>
            </div>

            @if (! $tableExists)
                <p>
                    Tabel pendaftaran belum tersedia. Jalankan migrasi database terlebih dahulu untuk melihat ringkasan data.
                </p>
            @elseif ($chartLabels->isEmpty())
                <p>Belum ada data pendaftaran yang dapat ditampilkan.</p>
            @else
                <div style="padding: 12px 6px 6px;">
                    <canvas id="prodiRegistrationChartLomba" aria-label="Diagram batang jumlah peserta lomba per prodi" role="img"></canvas>
                </div>
            @endif
        </section>
    </div>

    @if ($tableExists && $chartLabels->isNotEmpty())
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const ctxSertifikasi = document.getElementById('prodiRegistrationChartSertifikasi');
                const ctxLomba = document.getElementById('prodiRegistrationChartLomba');

                const chartLabels = @json($chartLabels->values());
                const chartValuesSertifikasi = @json($chartValuesSertifikasi->values());
                const chartValuesLomba = @json($chartValuesLomba->values());

                const maxSertifikasi = chartValuesSertifikasi.length ? Math.max(...chartValuesSertifikasi) : 0;
                const maxLomba = chartValuesLomba.length ? Math.max(...chartValuesLomba) : 0;
                
                const suggestedMaxSertifikasi = Math.max(10, maxSertifikasi + 1);
                const suggestedMaxLomba = Math.max(10, maxLomba + 1);

                const getCommonOptions = (suggestedMax) => ({
                    responsive: true,
                    maintainAspectRatio: false,
                    layout: {
                        padding: { top: 16 },
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: { label: (context) => `${context.parsed.y} peserta` },
                        },
                    },
                    scales: {
                        x: {
                            ticks: { color: '#24345a', font: { size: 13, family: 'Instrument Sans, system-ui' } },
                            grid: { display: false },
                        },
                        y: {
                            beginAtZero: true,
                            max: suggestedMax,
                            ticks: { stepSize: 1, color: '#24345a' },
                            grid: { color: 'rgba(31, 77, 177, 0.08)' },
                        }
                    }
                });

                if (ctxSertifikasi) {
                    new Chart(ctxSertifikasi, {
                        type: 'bar',
                        data: {
                            labels: chartLabels,
                            datasets: [{
                                label: 'Sertifikasi',
                                data: chartValuesSertifikasi,
                                backgroundColor: '#1f4db1',
                                borderRadius: 10,
                                barThickness: 38,
                            }],
                        },
                        options: getCommonOptions(suggestedMaxSertifikasi)
                    });
                }

                if (ctxLomba) {
                    new Chart(ctxLomba, {
                        type: 'bar',
                        data: {
                            labels: chartLabels,
                            datasets: [{
                                label: 'Lomba',
                                data: chartValuesLomba,
                                backgroundColor: '#c81e1e',
                                borderRadius: 10,
                                barThickness: 38,
                            }],
                        },
                        options: getCommonOptions(suggestedMaxLomba)
                    });
                }
            });
        </script>
    @endif
@endsection
