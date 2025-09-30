<!-- Objet -->
<div class="form-group col-sm-6">
    <label for="objet"><i class="fas fa-heading"></i> Objet</label>
    {!! Form::text('objet', null, ['class' => 'form-control', 'placeholder' => 'Objet du courrier', 'required']) !!}
</div>

<!-- Référence -->
<div class="form-group col-sm-6">
    <label for="reference"><i class="fas fa-hashtag"></i> Référence</label>
    {!! Form::text('reference', null, ['class' => 'form-control', 'placeholder' => 'Référence unique', 'required']) !!}
</div>

<!-- Description -->
<div class="form-group col-sm-12">
    <label for="description"><i class="fas fa-align-left"></i> Description</label>
    {!! Form::textarea('description', null, ['class' => 'form-control', 'rows' => 3, 'placeholder' => 'Description ou résumé']) !!}
</div>

<!-- Date Réception -->
<div class="form-group col-sm-6">
    <label for="date_reception"><i class="fas fa-calendar-alt"></i> Date Réception</label>
    {!! Form::date('date_reception', null, ['class' => 'form-control']) !!}
</div>

<!-- Date Envoi -->
<div class="form-group col-sm-6">
    <label for="date_envoi"><i class="fas fa-calendar-check"></i> Date Envoi</label>
    {!! Form::date('date_envoi', null, ['class' => 'form-control']) !!}
</div>

<!-- Expéditeur -->
<div class="form-group col-sm-6">
    <label for="expediteur"><i class="fas fa-user"></i> Expéditeur</label>
    {!! Form::text('expediteur', null, ['class' => 'form-control', 'placeholder' => 'Nom expéditeur']) !!}
</div>

<!-- Destinataire -->
<div class="form-group col-sm-6">
    <label for="destinataire"><i class="fas fa-user-friends"></i> Destinataire</label>
    {!! Form::text('destinataire', null, ['class' => 'form-control', 'placeholder' => 'Nom destinataire']) !!}
</div>

<!-- Type de Courrier -->
<div class="form-group col-sm-6">
    <label for="type_id"><i class="fas fa-tags"></i> Type de Courrier</label>
    {!! Form::select('type_id', $typesCourriers, null, ['class' => 'form-control select2', 'placeholder' => 'Sélectionner un type', 'required']) !!}
</div>

<!-- Sens -->
<div class="form-group col-sm-6">
    <label for="sens"><i class="fas fa-exchange-alt"></i> Sens</label>
    {!! Form::select('sens', ['entrant' => 'Entrant', 'sortant' => 'Sortant'], null, ['class' => 'form-control', 'placeholder' => 'Choisir le sens', 'required']) !!}
</div>

<!-- Statut -->
<div class="form-group col-sm-6">
    <label for="statut"><i class="fas fa-tasks"></i> Statut</label>
    {!! Form::select('statut', [
        'en_attente' => 'En attente',
        'en_cours' => 'En cours',
        'traité' => 'Traité',
        'archivé' => 'Archivé'
    ], null, ['class' => 'form-control', 'placeholder' => 'Choisir le statut']) !!}
</div>

<!-- Fichier Joint -->
<div class="form-group col-sm-6">
    <label for="fichier_joint"><i class="fas fa-paperclip"></i> Fichier Joint</label>
    <div class="custom-file">
        {!! Form::file('fichier_joint', ['class' => 'custom-file-input', 'id' => 'fichier_joint']) !!}
        {!! Form::label('fichier_joint', 'Choisir un fichier', ['class' => 'custom-file-label']) !!}
    </div>
</div>

<!-- Utilisateur connecté (caché) -->
{!! Form::hidden('utilisateur_id', Auth::id()) !!}
