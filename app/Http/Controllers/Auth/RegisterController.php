<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class RegisterController extends Controller
{
    use RegistersUsers;

    /**
     * Où rediriger l’utilisateur après l’inscription
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Constructeur
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Validation des données reçues
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    /**
     * Création d’un nouvel utilisateur
     */
    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],   // ✅ bien pris en charge
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }
}
