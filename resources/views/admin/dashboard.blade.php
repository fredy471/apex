@extends('layouts.admin')

@section('content')
<div class="p-6 space-y-6">

    {{-- En-tête --}}
    <div>
        <h1 class="text-2xl font-bold text-slate-800">
            Tableau de bord Administrateur
        </h1>
        <p class="text-slate-600 mt-1">
            Bienvenue sur le tableau de bord de l'administrateur.
            Ici, vous pouvez gérer les utilisateurs, les formations et les sessions.
        </p>
    </div>

    {{-- Cartes statistiques --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        <div class="bg-white p-6 rounded-xl shadow-md">
            <h2 class="text-lg font-semibold text-slate-800">
                Nombre d'utilisateurs
            </h2>
            <p class="text-3xl font-bold text-[#F97316] mt-2">
                {{ $totalUsers }}
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-md">
            <h2 class="text-lg font-semibold text-slate-800">
                Nombre de formations
            </h2>
            <p class="text-3xl font-bold text-[#F97316] mt-2">
                {{ $totalTrainings }}
            </p>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-md">
            <h2 class="text-lg font-semibold text-slate-800">
                Nombre de sessions
            </h2>
            <p class="text-3xl font-bold text-[#F97316] mt-2">
                {{ $totalSessions }}
            </p>
        </div>

    </div>

    {{-- Graphiques --}}
    <div class="space-y-6">

        <div>
            <h2 class="text-xl font-bold text-slate-800">
                Statistiques et analyses
            </h2>
            <p class="text-sm text-slate-500 mt-1">
                Suivez l'évolution des inscriptions et la répartition des demandes.
            </p>
        </div>

        {{-- Évolution mensuelle des inscriptions --}}
        <div class="bg-white p-6 rounded-xl shadow-md">
            <h3 class="text-lg font-semibold text-slate-800 mb-4">
                Évolution des inscriptions
            </h3>

            <div class="relative h-72">
                <canvas id="enrollmentChart"></canvas>
            </div>
        </div>

        {{-- Répartition des demandes et étudiants par formation --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            <div class="bg-white p-6 rounded-xl shadow-md">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">
                    Répartition des demandes d'inscription
                </h3>

                <div class="relative h-72">
                    <canvas id="requestChart"></canvas>
                </div>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-md">
                <h3 class="text-lg font-semibold text-slate-800 mb-4">
                    Apprenants par formation
                </h3>

                <div class="relative h-72">
                    <canvas id="trainingChart"></canvas>
                </div>
            </div>

        </div>
    </div>

    {{-- Tableaux --}}
    <div class="space-y-6">
        <h2 class="text-xl font-bold text-slate-800">
            Activités récentes
        </h2>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <x-tables.recent-inscriptions :inscriptions="$recentInscriptions" />
            <x-tables.pending-registrations :pendingInscriptions="$pendingInscriptions" />
            <x-tables.almost-full-sessions :sessions="$fullSessions"/>
        </div>
    </div>

</div>
@endsection

{{-- Chart.js --}}
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.8/dist/chart.umd.min.js"></script>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        // 1. Évolution mensuelle des inscriptions
        const enrollmentCanvas = document.getElementById('enrollmentChart');

        if (enrollmentCanvas) {
            new Chart(enrollmentCanvas, {
                type: 'line',
                data: {
                    labels: @json($enrollmentChartLabels),
                    datasets: [{
                        label: 'Inscriptions',
                        data: @json($enrollmentChartData),
                        borderColor: '#F97316',
                        backgroundColor: 'rgba(249, 115, 22, 0.12)',
                        borderWidth: 3,
                        fill: true,
                        tension: 0.35,
                        pointRadius: 4,
                        pointBackgroundColor: '#F97316'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });
        }

        // 2. Répartition des demandes d'inscription
        const requestCanvas = document.getElementById('requestChart');

        if (requestCanvas) {
            new Chart(requestCanvas, {
                type: 'doughnut',
                data: {
                    labels: @json($requestChartLabels),
                    datasets: [{
                        data: @json($requestChartData),
                        backgroundColor: [
                            '#F97316',
                            '#16A34A',
                            '#64748B'
                        ],
                        borderWidth: 2,
                        borderColor: '#FFFFFF'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }

        // 3. Nombre d'apprenants par formation
        const trainingCanvas = document.getElementById('trainingChart');

        if (trainingCanvas) {
            new Chart(trainingCanvas, {
                type: 'bar',
                data: {
                    labels: @json($trainingChartLabels),
                    datasets: [{
                        label: 'Apprenants',
                        data: @json($trainingChartData),
                        backgroundColor: '#F97316',
                        borderRadius: 6,
                        maxBarThickness: 45
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                precision: 0
                            }
                        }
                    }
                }
            });
        }

    });
</script>
@endpush