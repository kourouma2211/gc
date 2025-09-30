@extends('vendor.adminlte-templates.layouts.app')

@section('title', 'Créer un nouveau courrier')

@section('content')
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-12">
                    <h1><i class="fas fa-envelope"></i> Nouveau Courrier</h1>
                </div>
            </div>
        </div>
    </section>

    <div class="content px-3">
        @include('adminlte-templates::common.errors')

        <div class="card shadow">
            {!! Form::open(['route' => 'courriers.store', 'files' => true]) !!}
                <div class="card-body">
                    <div class="row">
                        @include('courriers.fields')
                    </div>
                </div>

                <div class="card-footer text-right">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Enregistrer
                    </button>
                    <a href="{{ route('courriers.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Annuler
                    </a>
                </div>
            {!! Form::close() !!}
        </div>
    </div>
@endsection
