<?php

namespace App\Http\Controllers;

use App\Models\Courrier;

use App\Models\TypeCourrier;
use Illuminate\Http\Request;

use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // Statistiques simples
        $courriers = Courrier::count();
        $types = TypeCourrier::count();
        

        // Courriers par mois
        $courriersParMois = array_fill(1, 12, 0); // tableau de 12 mois initialisés à 0
        $stats = Courrier::selectRaw('MONTH(date_reception) as mois, COUNT(*) as total')
            ->groupBy('mois')
            ->pluck('total', 'mois')
            ->toArray();

        foreach ($stats as $mois => $total) {
            $courriersParMois[$mois] = $total;
        }

        // Statistiques entrants vs sortants
        $entrant = Courrier::where('sens', 'entrant')->count();
        $sortant = Courrier::where('sens', 'sortant')->count();

        return view('home', compact(
            'courriers',
            'types',
            
            'courriersParMois',
            'entrant',
            'sortant'
        ));
    }
}
