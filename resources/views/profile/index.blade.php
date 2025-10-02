@extends('vendor.adminlte-templates.layouts.app')

@section('title', 'Mon Profil')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-lg border-primary">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-user"></i> Mon Profil</h4>
                </div>

                <div class="card-body text-center">
                    {{-- Photo de profil --}}
                    {{-- <div class="mb-3">
                        <img src="{{ $user->photo_profil ? asset('storage/'.$user->photo_profil) : asset('images/default-profile.png') }}" 
                             alt="Photo de profil" class="rounded-circle shadow" width="150" height="150" style="object-fit:cover;">
                    </div> --}}

                    {{-- Nom --}}
                    <h3 class="font-weight-bold text-dark">{{ $user->name }}</h3>
                    
                    {{-- Email --}}
                    <p class="text-muted">{{ $user->email }}</p>

                    <hr>

                    {{-- Actions --}}
                    <div class="d-flex justify-content-center mt-3">
                        <a href="{{ route('profile.edit') }}" class="btn btn-info mx-2">
                            <i class="fas fa-edit"></i> Modifier Profil
                        </a>

                        <form action="{{ route('logout') }}" method="POST" class="mx-2">
                            @csrf
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-sign-out-alt"></i> Déconnexion
                            </button>
                        </form>
                    </div>
                </div>

                <div class="card-footer text-center">
                    <small class="text-muted">Dernière mise à jour : {{ $user->updated_at->format('d/m/Y H:i') }}</small>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
