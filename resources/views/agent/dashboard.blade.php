@extends('layouts.agent')

@section('title', 'Dashboard Agent')
@section('content')
    <div class="container py-4" style="background-color: var(--swan-wing); min-height: 100vh;">
        <!-- Header avec effet de gradient -->
        <div class="d-flex align-items-center mb-5  rounded-3" >
            <h1 class=" display-6">
                <i class="bi bi-speedometer2 me-2"></i> Bienvenue, {{ $user->name }}
            </h1>
        </div>

        <!-- Carte avec bordure accentuelle -->
        <div class="card border-0 border-start border-4 rounded-end" style="border-left-color: var(--quicksand) !important;">
            <div class="card-header bg-transparent d-flex justify-content-between align-items-center border-bottom" style="border-color: var(--shellstone) !important;">
                <h5 class="m-0" style="color: var(--royal-blue);">
                    <i class="bi bi-bar-chart-line me-2"></i> Statistiques des réclamations
                </h5>
                <span class="badge rounded-pill" style="background-color: var(--quicksand); color: var(--royal-blue);">
                    Par mois
                </span>
            </div>
            <div class="card-body p-4 bg-white rounded-bottom">
                <canvas id="notificationsChart" height="120"></canvas>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">

    <script>
        const ctx = document.getElementById('notificationsChart').getContext('2d');
        const notificationsChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: @json($labels),
                datasets: [{
                    label: 'Réclamations',
                    data: @json($data),
                    backgroundColor: 'rgba(224, 197, 143, 0.7)', // --quicksand avec transparence
                    borderColor: 'rgba(60, 80, 125, 1)', // --sapphire
                    borderWidth: 1,
                    borderRadius: 4 // Barres légèrement arrondies
                }]
            },
            options: {
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(217, 200, 194, 0.3)' // --shellstone light
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                },
                plugins: {
                    legend: {
                        labels: {
                            color: 'var(--royal-blue)' // Couleur du texte
                        }
                    }
                }
            }
        });
    </script>
@endsection