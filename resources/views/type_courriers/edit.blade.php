@extends('vendor.adminlte-templates.layouts.app')

@section('title', 'Modification d\'un nouveau type de courrier')


@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1>Edit Type Courrier</h1>
                </div>
            </div>
        </div>
    </section>

    <div class="content px-3">

        @include('adminlte-templates::common.errors')

        <div class="card">

            {!! Form::model($typeCourrier, ['route' => ['typeCourriers.update', $typeCourrier->id], 'method' => 'patch']) !!}

            <div class="card-body">
                <div class="row">
                    @include('type_courriers.fields')
                </div>
            </div>

            <div class="card-footer">
                {!! Form::submit('Save', ['class' => 'btn btn-primary']) !!}
                <a href="{{ route('typeCourriers.index') }}" class="btn btn-default">Cancel</a>
            </div>

            {!! Form::close() !!}

        </div>
    </div>
@endsection
