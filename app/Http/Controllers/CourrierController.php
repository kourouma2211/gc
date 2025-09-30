<?php

namespace App\Http\Controllers;

use App\Models\Courrier;
use App\Models\TypeCourrier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;


class CourrierController extends Controller
{
    public function create()
    {
        // Charger les types de courriers depuis la base
        $typesCourriers = TypeCourrier::pluck('libelle', 'id');
        // 'nom' correspond au champ dans ta table type_courriers (adapte si c’est un autre)

        return view('courriers.create', compact('typesCourriers'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'objet' => 'required|string|max:255',
            'reference' => 'required|string|unique:courriers',
            'description' => 'nullable|string',
            'date_reception' => 'nullable|date',
            'date_envoi' => 'nullable|date',
            'expediteur' => 'nullable|string|max:255',
            'destinataire' => 'nullable|string|max:255',
            'type_id' => 'required|exists:type_courriers,id',
            'fichier_joint' => 'nullable|file|mimes:pdf,doc,docx,jpg,png',
            'sens' => 'required|in:entrant,sortant',
            'statut' => 'required|in:en_attente,en_cours,traité,archivé',
        ]);

        // Ajout de l'utilisateur connecté
        $data['utilisateur_id'] = Auth::id();

        // Gestion du fichier joint
        if ($request->hasFile('fichier_joint')) {
            $filename = time() . '.' . $request->fichier_joint->extension();
            $request->fichier_joint->move(public_path('uploads/courriers'), $filename);
            $data['fichier_joint'] = $filename;
        }

        Courrier::create($data);

        return redirect()->route('courriers.index')
            ->with('success', 'Courrier créé avec succès ✅');
    }

    public function edit(Courrier $courrier)
    {
        $typesCourriers = TypeCourrier::pluck('libelle', 'id');

        return view('courriers.edit', compact('courrier', 'typesCourriers'));
    }

    public function update(Request $request, Courrier $courrier)
    {
        $data = $request->validate([
            'objet' => 'required|string|max:255',
            'reference' => 'required|string|unique:courriers,reference,' . $courrier->id,
            'description' => 'nullable|string',
            'date_reception' => 'nullable|date',
            'date_envoi' => 'nullable|date',
            'expediteur' => 'nullable|string|max:255',
            'destinataire' => 'nullable|string|max:255',
            'type_id' => 'required|exists:type_courriers,id',
            'fichier_joint' => 'nullable|file|mimes:pdf,doc,docx,jpg,png',
            'sens' => 'required|in:entrant,sortant',
            'statut' => 'required|in:en_attente,en_cours,traité,archivé',
        ]);

        $data['utilisateur_id'] = Auth::id();

        if ($request->hasFile('fichier_joint')) {
            $filename = time() . '.' . $request->fichier_joint->extension();
            $request->fichier_joint->move(public_path('uploads/courriers'), $filename);
            $data['fichier_joint'] = $filename;
        }

        $courrier->update($data);

        return redirect()->route('courriers.index')
            ->with('success', 'Courrier mis à jour avec succès ✅');
    }

    public function show(Courrier $courrier)
    {
        // Charger aussi le type de courrier pour l'afficher
        $courrier->load('typeCourrier');

        return view('courriers.show', compact('courrier'));
    }


    /**
     * Retourne les données pour DataTables (AJAX).
     */


    public function getData(Request $request)
    {
        if ($request->ajax()) {
            $courriers = Courrier::select(['id', 'reference', 'objet', 'expediteur', 'destinataire', 'date_reception', 'statut', 'sens']);

            return DataTables::of($courriers)
                ->addColumn('action', function ($row) {
                    $showUrl = route('courriers.show', $row->id);
                    $editUrl = route('courriers.edit', $row->id);
                  
                    return '
                <a href="' . $showUrl . '" class="btn btn-sm btn-primary"><i class="fas fa-eye"></i></a>
                <a href="' . $editUrl . '" class="btn btn-sm btn-info"><i class="fas fa-edit"></i></a>
                
            ';
                })

                ->editColumn('date_reception', function ($row) {
                    return $row->date_reception ? \Carbon\Carbon::parse($row->date_reception)->format('d/m/Y') : '';
                })
                ->editColumn('statut', function ($row) {
                    switch ($row->statut) {
                        case 'en_attente':
                            return '<span class="badge badge-warning"><i class="fas fa-clock"></i> En attente</span>';
                        case 'en_cours':
                            return '<span class="badge badge-info"><i class="fas fa-spinner fa-spin"></i> En cours</span>';
                        case 'traité':
                            return '<span class="badge badge-success"><i class="fas fa-check-circle"></i> Traité</span>';
                        case 'archivé':
                            return '<span class="badge badge-secondary"><i class="fas fa-archive"></i> Archivé</span>';
                        default:
                            return '<span class="badge badge-light">Inconnu</span>';
                    }
                })
                ->editColumn('sens', function ($row) {
                    if ($row->sens === 'entrant') {
                        return '<span class="badge badge-primary"><i class="fas fa-arrow-down"></i> Entrant</span>';
                    } elseif ($row->sens === 'sortant') {
                        return '<span class="badge badge-success"><i class="fas fa-arrow-up"></i> Sortant</span>';
                    }
                    return '<span class="badge badge-light">Non défini</span>';
                })
                ->rawColumns(['action', 'statut', 'sens']) // ⚠️ important pour le HTML
                ->make(true);
        }

        return response()->json(['error' => 'Invalid request'], 400);
    }


    public function index()
    {
        // Page qui contient le tableau DataTables
        return view('courriers.index');
    }
}
