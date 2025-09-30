<!-- Objet Field -->
<div class="col-sm-12">
    {!! Form::label('objet', 'Objet:') !!}
    <p>{{ $courrier->objet }}</p>
</div>

<!-- Referencestring Field -->
<div class="col-sm-12">
    {!! Form::label('referencestring', 'Referencestring:') !!}
    <p>{{ $courrier->referencestring }}</p>
</div>

<!-- Description Field -->
<div class="col-sm-12">
    {!! Form::label('description', 'Description:') !!}
    <p>{{ $courrier->description }}</p>
</div>

<!-- Date Reception Field -->
<div class="col-sm-12">
    {!! Form::label('date_reception', 'Date Reception:') !!}
    <p>{{ $courrier->date_reception }}</p>
</div>

<!-- Date Envoi Field -->
<div class="col-sm-12">
    {!! Form::label('date_envoi', 'Date Envoi:') !!}
    <p>{{ $courrier->date_envoi }}</p>
</div>

<!-- Expediteur Field -->
<div class="col-sm-12">
    {!! Form::label('expediteur', 'Expediteur:') !!}
    <p>{{ $courrier->expediteur }}</p>
</div>

<!-- Destinataire Field -->
<div class="col-sm-12">
    {!! Form::label('destinataire', 'Destinataire:') !!}
    <p>{{ $courrier->destinataire }}</p>
</div>

<!-- Type Id Field -->
<div class="col-sm-12">
    {!! Form::label('type_id', 'Type Id:') !!}
    <p>{{ $courrier->type_id }}</p>
</div>

<!-- Fichier Joint Field -->
<div class="col-sm-12">
    {!! Form::label('fichier_joint', 'Fichier Joint:') !!}
    <p>{{ $courrier->fichier_joint }}</p>
</div>

<!-- Sens Field -->
<div class="col-sm-12">
    {!! Form::label('sens', 'Sens:') !!}
    <p>{{ $courrier->sens }}</p>
</div>

<!-- Statut Field -->
<div class="col-sm-12">
    {!! Form::label('statut', 'Statut:') !!}
    <p>{{ $courrier->statut }}</p>
</div>

<!-- Utilisateur Id Field -->
<div class="col-sm-12">
    {!! Form::label('utilisateur_id', 'Utilisateur Id:') !!}
    <p>{{ $courrier->utilisateur_id }}</p>
</div>

<!-- Created At Field -->
<div class="col-sm-12">
    {!! Form::label('created_at', 'Created At:') !!}
    <p>{{ $courrier->created_at }}</p>
</div>

<!-- Updated At Field -->
<div class="col-sm-12">
    {!! Form::label('updated_at', 'Updated At:') !!}
    <p>{{ $courrier->updated_at }}</p>
</div>

