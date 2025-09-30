@extends('vendor.adminlte-templates.layouts.app')

@section('title', 'Gestion des Courriers')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-3 align-items-center">
                <div class="col-sm-6">
                    <h2 class="font-weight-bold text-dark">
                        <i class="fas fa-envelope-open-text text-primary"></i> Liste des Courriers
                    </h2>
                    <p class="text-muted mb-0">Visualisez, modifiez ou supprimez vos courriers en un clic</p>
                </div>
                <div class="col-sm-6 text-right">
                    <a class="btn btn-success shadow" href="{{ route('courriers.create') }}">
                        <i class="fas fa-plus-circle"></i> Nouveau Courrier
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div class="content px-3">
        <div class="card shadow-lg border-0">
            <div class="card-header bg-primary text-white">
                <h3 class="card-title"><i class="fas fa-table"></i> Tableau des Courriers</h3>
            </div>
            <div class="card-body">
                <table id="courriersTable" class="table table-hover table-bordered table-striped">
                    <thead class="thead-dark">
                        <tr>
                            <th>#</th>
                            <th>Référence</th>
                            <th>Objet</th>
                            <th>Expéditeur</th>
                            <th>Destinataire</th>
                            <th>Date Réception</th>
                            <th>Sens</th>
                            <th>Statut</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- DataTables remplira ici --}}
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('third_party_stylesheets')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css"/>
@endpush

@push('third_party_scripts')
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>
    <script>
        $(function () {
            $('#courriersTable').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ route('courriers.data') }}',
                language: { url: '//cdn.datatables.net/plug-ins/1.13.4/i18n/fr-FR.json' },
                order: [[0, 'desc']],
                pageLength: 10,
                columns: [
                    { data: 'id', name: 'id', className: 'text-center' },
                    { data: 'reference', name: 'reference' },
                    { data: 'objet', name: 'objet' },
                    { data: 'expediteur', name: 'expediteur' },
                    { data: 'destinataire', name: 'destinataire' },
                    { data: 'date_reception', name: 'date_reception', className: 'text-center' },
                    { data: 'sens', name: 'sens', className: 'text-center', orderable: false, searchable: false },
                    { data: 'statut', name: 'statut', className: 'text-center', orderable: false, searchable: false },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ]
            });
        });
    </script>
@endpush
