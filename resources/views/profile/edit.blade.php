@extends('vendor.adminlte-templates.layouts.app')

@section('title', 'Modifier Profil')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow-lg border-primary">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0"><i class="fas fa-user-edit"></i> Modifier Profil</h4>
                </div>

                <div class="card-body">
                    {{-- Message de succès --}}
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show">
                            {{ session('success') }}
                            <button type="button" class="close" data-dismiss="alert">&times;</button>
                        </div>
                    @endif

                    {{-- Formulaire --}}
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Nom --}}
                        <div class="form-group">
                            <label for="name">Nom complet</label>
                            <input type="text" name="name" id="name" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="form-group">
                            <label for="email">Adresse email</label>
                            <input type="email" name="email" id="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Mot de passe --}}
                        <div class="form-group">
                            <label for="password">Nouveau mot de passe</label>
                            <input type="password" name="password" id="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   placeholder="Laisser vide pour ne pas changer">
                            @error('password')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Confirmation mot de passe --}}
                        <div class="form-group">
                            <label for="password_confirmation">Confirmer mot de passe</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" 
                                   class="form-control" placeholder="Confirmer le mot de passe">
                        </div>

                        {{-- Photo de profil --}}
                        {{-- <div class="form-group">
                            <label for="photo_profil">Photo de profil</label>
                            <div class="mb-3">
                                <img id="photoPreview" 
                                     src="{{ $user->photo_profil ? asset('storage/'.$user->photo_profil) : asset('images/default-profile.png') }}" 
                                     alt="Aperçu Photo" class="img-thumbnail" width="120" style="object-fit:cover;">
                            </div>
                            <input type="file" name="photo_profil" id="photo_profil" 
                                   class="form-control-file @error('photo_profil') is-invalid @enderror" 
                                   accept="image/*" onchange="previewPhoto(event)">
                            @error('photo_profil')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div> --}}

                        {{-- Boutons --}}
                        <div class="form-group text-right">
                            <a href="{{ route('profile.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Annuler
                            </a>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-save"></i> Sauvegarder
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- Aperçu instantané photo --}}
{{-- <script>
    function previewPhoto(event) {
        const reader = new FileReader();
        reader.onload = function(){
            document.getElementById('photoPreview').src = reader.result;
        }
        reader.readAsDataURL(event.target.files[0]);
    }
</script> --}}
@endsection
