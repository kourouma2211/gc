@extends('vendor.adminlte-templates.layouts.app')

@section('title', 'Détail du Courrier')

@section('content')
<section class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1><i class="fas fa-envelope-open-text"></i> Détail du Courrier</h1>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('courriers.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Retour
                </a>
                <a href="{{ route('courriers.edit', $courrier->id) }}" class="btn btn-info">
                    <i class="fas fa-edit"></i> Modifier
                </a>
            </div>
        </div>
    </div>
</section>

<div class="content px-3">
    <div class="card shadow-lg">
        <div class="card-header bg-primary text-white">
            <h3 class="card-title"><i class="fas fa-info-circle"></i> Informations générales</h3>
        </div>
        <div class="card-body">
            <table class="table table-bordered table-striped">
                <tr>
                    <th style="width: 25%">Référence</th>
                    <td>{{ $courrier->reference }}</td>
                </tr>
                <tr>
                    <th>Objet</th>
                    <td>{{ $courrier->objet }}</td>
                </tr>
                <tr>
                    <th>Description</th>
                    <td>{{ $courrier->description ?? '—' }}</td>
                </tr>
                <tr>
                    <th>Date Réception</th>
                    <td>{{ $courrier->date_reception ? \Carbon\Carbon::parse($courrier->date_reception)->format('d/m/Y') : '—' }}</td>
                </tr>
                <tr>
                    <th>Date Envoi</th>
                    <td>{{ $courrier->date_envoi ? \Carbon\Carbon::parse($courrier->date_envoi)->format('d/m/Y') : '—' }}</td>
                </tr>
                <tr>
                    <th>Expéditeur</th>
                    <td>{{ $courrier->expediteur ?? '—' }}</td>
                </tr>
                <tr>
                    <th>Destinataire</th>
                    <td>{{ $courrier->destinataire ?? '—' }}</td>
                </tr>
                <tr>
                    <th>Type de Courrier</th>
                    <td>{{ $courrier->typeCourrier->libelle ?? '—' }}</td>
                </tr>
                <tr>
                    <th>Sens</th>
                    <td>
                        @if ($courrier->sens === 'entrant')
                            <span class="badge badge-primary"><i class="fas fa-arrow-down"></i> Entrant</span>
                        @elseif ($courrier->sens === 'sortant')
                            <span class="badge badge-success"><i class="fas fa-arrow-up"></i> Sortant</span>
                        @else
                            <span class="badge badge-light">Non défini</span>
                        @endif
                    </td>
                </tr>
                <tr>
                    <th>Statut</th>
                    <td>
                        @switch($courrier->statut)
                            @case('en_attente')
                                <span class="badge badge-warning"><i class="fas fa-clock"></i> En attente</span>
                                @break
                            @case('en_cours')
                                <span class="badge badge-info"><i class="fas fa-spinner fa-spin"></i> En cours</span>
                                @break
                            @case('traité')
                                <span class="badge badge-success"><i class="fas fa-check-circle"></i> Traité</span>
                                @break
                            @case('archivé')
                                <span class="badge badge-secondary"><i class="fas fa-archive"></i> Archivé</span>
                                @break
                            @default
                                <span class="badge badge-light">Inconnu</span>
                        @endswitch
                    </td>
                </tr>
                <tr>
                    <th>Fichier Jointk</th>
                    <td>
                        @if ($courrier->fichier_joint)
                            <a href="{{ asset('uploads/courriers/' . $courrier->fichier_joint) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-download"></i> Télécharger
                            </a>
                        @else
                            <span class="text-muted">Aucun fichier joint</span>
                        @endif
                    </td>
                </tr>
            </table>
        </div>
    </div>
</div>
@endsection
