@extends('vendor.adminlte-templates.layouts.app')

@section('title', 'Modifier Courrier')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1><i class="fas fa-edit"></i> Modifier le Courrier</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="{{ route('courriers.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Retour
                    </a>
                </div>
            </div>
        </div>
    </section>

    <div class="content px-3">
        @include('adminlte-templates::common.errors')

        <div class="card shadow">
            {!! Form::model($courrier, ['route' => ['courriers.update', $courrier->id], 'method' => 'patch', 'files' => true]) !!}
            
            <div class="card-body">
                <div class="row">
                    <!-- Objet -->
                    <div class="form-group col-sm-6">
                        <label for="objet"><i class="fas fa-heading"></i> Objet</label>
                        {!! Form::text('objet', null, ['class' => 'form-control', 'required']) !!}
                    </div>

                    <!-- Référence -->
                    <div class="form-group col-sm-6">
                        <label for="reference"><i class="fas fa-hashtag"></i> Référence</label>
                        {!! Form::text('reference', null, ['class' => 'form-control', 'required']) !!}
                    </div>

                    <!-- Description -->
                    <div class="form-group col-sm-12">
                        <label for="description"><i class="fas fa-align-left"></i> Description</label>
                        {!! Form::textarea('description', null, ['class' => 'form-control', 'rows' => 3]) !!}
                    </div>

                    <!-- Dates -->
                    <div class="form-group col-sm-6">
                        <label for="date_reception"><i class="fas fa-calendar-alt"></i> Date Réception</label>
                        {!! Form::date('date_reception', null, ['class' => 'form-control']) !!}
                    </div>

                    <div class="form-group col-sm-6">
                        <label for="date_envoi"><i class="fas fa-calendar-check"></i> Date Envoi</label>
                        {!! Form::date('date_envoi', null, ['class' => 'form-control']) !!}
                    </div>

                    <!-- Expéditeur & Destinataire -->
                    <div class="form-group col-sm-6">
                        <label for="expediteur"><i class="fas fa-user"></i> Expéditeur</label>
                        {!! Form::text('expediteur', null, ['class' => 'form-control']) !!}
                    </div>

                    <div class="form-group col-sm-6">
                        <label for="destinataire"><i class="fas fa-user-friends"></i> Destinataire</label>
                        {!! Form::text('destinataire', null, ['class' => 'form-control']) !!}
                    </div>

                    <!-- Type de Courrier -->
                    <div class="form-group col-sm-6">
                        <label for="type_id"><i class="fas fa-tags"></i> Type de Courrier</label>
                        {!! Form::select('type_id', $typesCourriers, null, ['class' => 'form-control select2', 'required']) !!}
                    </div>

                    <!-- Sens -->
                    <div class="form-group col-sm-6">
                        <label for="sens"><i class="fas fa-exchange-alt"></i> Sens</label>
                        {!! Form::select('sens', ['entrant' => 'Entrant', 'sortant' => 'Sortant'], null, ['class' => 'form-control', 'required']) !!}
                    </div>

                    <!-- Statut -->
                    <div class="form-group col-sm-6">
                        <label for="statut"><i class="fas fa-tasks"></i> Statut</label>
                        {!! Form::select('statut', [
                            'en_attente' => 'En attente',
                            'en_cours' => 'En cours',
                            'traité' => 'Traité',
                            'archivé' => 'Archivé'
                        ], null, ['class' => 'form-control']) !!}
                    </div>

                    <!-- Fichier joint -->
                    <div class="form-group col-sm-6">
                        <label for="fichier_joint"><i class="fas fa-paperclip"></i> Fichier Joint</label>
                        <div class="custom-file">
                            {!! Form::file('fichier_joint', ['class' => 'custom-file-input']) !!}
                            {!! Form::label('fichier_joint', 'Choisir un fichier', ['class' => 'custom-file-label']) !!}
                        </div>
                        @if($courrier->fichier_joint)
                            <p class="mt-2">
                                <a href="{{ asset('uploads/courriers/'.$courrier->fichier_joint) }}" target="_blank" class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-eye"></i> Voir fichier actuel
                                </a>
                            </p>
                        @endif
                    </div>

                    <!-- Utilisateur connecté (caché) -->
                    {!! Form::hidden('utilisateur_id', Auth::id()) !!}
                </div>
            </div>

            <div class="card-footer text-right">
                {!! Form::submit('Mettre à jour', ['class' => 'btn btn-success']) !!}
                <a href="{{ route('courriers.index') }}" class="btn btn-secondary">Annuler</a>
            </div>

            {!! Form::close() !!}
        </div>
    </div>
@endsection
