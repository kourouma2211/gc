<div class="table-responsive">
    <table class="table" id="courriers-table">
        <thead>
        <tr>
            <th>Objet</th>
        <th>Referencestring</th>
        <th>Description</th>
        <th>Date Reception</th>
        <th>Date Envoi</th>
        <th>Expediteur</th>
        <th>Destinataire</th>
        <th>Type Id</th>
        <th>Fichier Joint</th>
        <th>Sens</th>
        <th>Statut</th>
        <th>Utilisateur Id</th>
            <th colspan="3">Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach($courriers as $courrier)
            <tr>
                <td>{{ $courrier->objet }}</td>
            <td>{{ $courrier->referencestring }}</td>
            <td>{{ $courrier->description }}</td>
            <td>{{ $courrier->date_reception }}</td>
            <td>{{ $courrier->date_envoi }}</td>
            <td>{{ $courrier->expediteur }}</td>
            <td>{{ $courrier->destinataire }}</td>
            <td>{{ $courrier->type_id }}</td>
            <td>{{ $courrier->fichier_joint }}</td>
            <td>{{ $courrier->sens }}</td>
            <td>{{ $courrier->statut }}</td>
            <td>{{ $courrier->utilisateur_id }}</td>
                <td width="120">
                    {!! Form::open(['route' => ['courriers.destroy', $courrier->id], 'method' => 'delete']) !!}
                    <div class='btn-group'>
                        <a href="{{ route('courriers.show', [$courrier->id]) }}"
                           class='btn btn-default btn-xs'>
                            <i class="far fa-eye"></i>
                        </a>
                        <a href="{{ route('courriers.edit', [$courrier->id]) }}"
                           class='btn btn-default btn-xs'>
                            <i class="far fa-edit"></i>
                        </a>
                        {!! Form::button('<i class="far fa-trash-alt"></i>', ['type' => 'submit', 'class' => 'btn btn-danger btn-xs', 'onclick' => "return confirm('Are you sure?')"]) !!}
                    </div>
                    {!! Form::close() !!}
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
