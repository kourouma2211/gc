<div class="table-responsive">
    <table class="table" id="typeCourriers-table">
        <thead>
        <tr>
            <th>Libelle</th>
            <th colspan="3">Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach($typeCourriers as $typeCourrier)
            <tr>
                <td>{{ $typeCourrier->libelle }}</td>
                <td width="120">
                    {!! Form::open(['route' => ['typeCourriers.destroy', $typeCourrier->id], 'method' => 'delete']) !!}
                    <div class='btn-group'>
                        <a href="{{ route('typeCourriers.show', [$typeCourrier->id]) }}"
                           class='btn btn-default btn-xs'>
                            <i class="far fa-eye"></i>
                        </a>
                        <a href="{{ route('typeCourriers.edit', [$typeCourrier->id]) }}"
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
