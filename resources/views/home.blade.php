@extends('vendor.adminlte-templates.layouts.app')

@section('title', 'Tableau de Bord')

@section('content')
    <div class="container-fluid">
        <div class="row mb-4">
            <!-- Profil utilisateur -->
           {{--  <div class="col-12 col-md-4 mb-3">
                <div class="card card-primary card-outline shadow">
                    <div class="card-body box-profile text-center">

                        
                        <img class="profile-user-img img-fluid img-circle mb-3"
                            src="{{ Auth::user()->photo_profil ? asset('storage/' . Auth::user()->photo_profil) : asset('images/default-avatar.png') }}"
                            alt="Photo de Profil" style="width:120px;height:120px;object-fit:cover;">

                        <h3 class="profile-username">{{ Auth::user()->name }}</h3>
                        <p class="text-muted">{{ Auth::user()->email }}</p>

                        <a href="{{ route('profile.index') }}" class="btn btn-primary btn-block">
                            <b>Voir Profil</b>
                        </a>
                    </div>
                </div>
            </div> --}}

            <!-- Statistiques rapides -->
            <div class="col-12 col-md-8">
                <div class="row">
                    <div class="col-12 col-sm-6 col-lg-6 mb-3">
                        <div class="small-box bg-info">
                            <div class="inner">
                                <h3>{{ $courriers }}</h3>
                                <p>Courriers</p>
                            </div>
                            <div class="icon"><i class="fas fa-envelope"></i></div>
                            <a href="{{ route('courriers.index') }}" class="small-box-footer">Voir <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>

                    <div class="col-12 col-sm-6 col-lg-6 mb-3">
                        <div class="small-box bg-success">
                            <div class="inner">
                                <h3>{{ $types }}</h3>
                                <p>Types de Courriers</p>
                            </div>
                            <div class="icon"><i class="fas fa-tags"></i></div>
                            <a href="{{ route('typeCourriers.index') }}" class="small-box-footer">Voir <i
                                    class="fas fa-arrow-circle-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Graphiques -->
        <div class="row">
            <!-- Graphique en barres -->
            <div class="col-12 col-md-6 mb-3">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title"><i class="fas fa-chart-bar"></i> Courriers par Mois</h3>
                    </div>
                    <div class="card-body">
                        <canvas id="courriersChart" height="200"></canvas>
                    </div>
                </div>
            </div>

            <!-- Graphique en lignes -->
            <div class="col-12 col-md-6 mb-3">
                <div class="card shadow">
                    <div class="card-header bg-success text-white">
                        <h3 class="card-title"><i class="fas fa-chart-line"></i> Entrants vs Sortants</h3>
                    </div>
                    <div class="card-body">
                        <canvas id="lineChart" height="200"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tableau DataTables -->
        <div class="row">
            <div class="col-12 mb-3">
                <div class="card shadow">
                    <div class="card-header bg-dark text-white">
                        <h3 class="card-title"><i class="fas fa-table"></i> Derniers Courriers</h3>
                    </div>
                    <div class="card-body">
                        <table id="courriersTable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Référence</th>
                                    <th>Objet</th>
                                    <th>Expéditeur</th>
                                    <th>Destinataire</th>
                                    <th>Date Réception</th>
                                    <th>Sens</th>
                                    <th>Statut</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('third_party_scripts')
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css" />
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>

    <script>
        // Graphique barres
        new Chart(document.getElementById('courriersChart'), {
            type: 'bar',
            data: {
                labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc'],
                datasets: [{
                    label: 'Courriers',
                    data: @json(array_values($courriersParMois)),
                    backgroundColor: 'rgba(54, 162, 235, 0.7)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Graphique lignes
        new Chart(document.getElementById('lineChart'), {
            type: 'line',
            data: {
                labels: ['Jan', 'Fév', 'Mar', 'Avr', 'Mai', 'Juin', 'Juil', 'Août', 'Sep', 'Oct', 'Nov', 'Déc'],
                datasets: [{
                        label: 'Entrants',
                        data: [{{ $entrant }}, {{ $entrant }}, {{ $entrant }},
                            {{ $entrant }}, {{ $entrant }}, {{ $entrant }},
                            {{ $entrant }}, {{ $entrant }}, {{ $entrant }},
                            {{ $entrant }}, {{ $entrant }}, {{ $entrant }}
                        ],
                        borderColor: 'rgba(75, 192, 192, 1)',
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        fill: true,
                        tension: 0.3
                    },
                    {
                        label: 'Sortants',
                        data: [{{ $sortant }}, {{ $sortant }}, {{ $sortant }},
                            {{ $sortant }}, {{ $sortant }}, {{ $sortant }},
                            {{ $sortant }}, {{ $sortant }}, {{ $sortant }},
                            {{ $sortant }}, {{ $sortant }}, {{ $sortant }}
                        ],
                        borderColor: 'rgba(255, 99, 132, 1)',
                        backgroundColor: 'rgba(255, 99, 132, 0.2)',
                        fill: true,
                        tension: 0.3
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    mode: 'index',
                    intersect: false
                }
            }
        });

        // DataTables AJAX
        $(function() {
            $('#courriersTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('courriers.data') }}',
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'reference',
                        name: 'reference'
                    },
                    {
                        data: 'objet',
                        name: 'objet'
                    },
                    {
                        data: 'expediteur',
                        name: 'expediteur'
                    },
                    {
                        data: 'destinataire',
                        name: 'destinataire'
                    },
                    {
                        data: 'date_reception',
                        name: 'date_reception'
                    },
                    {
                        data: 'sens',
                        name: 'sens',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'statut',
                        name: 'statut',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ]
            });
        });
    </script>
@endpush
