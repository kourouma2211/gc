<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateTypeCourrierRequest;
use App\Http\Requests\UpdateTypeCourrierRequest;
use App\Repositories\TypeCourrierRepository;
use App\Http\Controllers\AppBaseController;
use Illuminate\Http\Request;
use Flash;
use Response;

class TypeCourrierController extends AppBaseController
{
    /** @var TypeCourrierRepository $typeCourrierRepository*/
    private $typeCourrierRepository;

    public function __construct(TypeCourrierRepository $typeCourrierRepo)
    {
        $this->typeCourrierRepository = $typeCourrierRepo;
    }

    /**
     * Display a listing of the TypeCourrier.
     *
     * @param Request $request
     *
     * @return Response
     */
    public function index(Request $request)
    {
        $typeCourriers = $this->typeCourrierRepository->all();

        return view('type_courriers.index')
            ->with('typeCourriers', $typeCourriers);
    }

    /**
     * Show the form for creating a new TypeCourrier.
     *
     * @return Response
     */
    public function create()
    {
        return view('type_courriers.create');
    }

    /**
     * Store a newly created TypeCourrier in storage.
     *
     * @param CreateTypeCourrierRequest $request
     *
     * @return Response
     */
    public function store(CreateTypeCourrierRequest $request)
    {
        $input = $request->all();

        $typeCourrier = $this->typeCourrierRepository->create($input);

        Flash::success('Type Courrier saved successfully.');

        return redirect(route('typeCourriers.index'));
    }

    /**
     * Display the specified TypeCourrier.
     *
     * @param int $id
     *
     * @return Response
     */
    public function show($id)
    {
        $typeCourrier = $this->typeCourrierRepository->find($id);

        if (empty($typeCourrier)) {
            Flash::error('Type Courrier not found');

            return redirect(route('typeCourriers.index'));
        }

        return view('type_courriers.show')->with('typeCourrier', $typeCourrier);
    }

    /**
     * Show the form for editing the specified TypeCourrier.
     *
     * @param int $id
     *
     * @return Response
     */
    public function edit($id)
    {
        $typeCourrier = $this->typeCourrierRepository->find($id);

        if (empty($typeCourrier)) {
            Flash::error('Type Courrier not found');

            return redirect(route('typeCourriers.index'));
        }

        return view('type_courriers.edit')->with('typeCourrier', $typeCourrier);
    }

    /**
     * Update the specified TypeCourrier in storage.
     *
     * @param int $id
     * @param UpdateTypeCourrierRequest $request
     *
     * @return Response
     */
    public function update($id, UpdateTypeCourrierRequest $request)
    {
        $typeCourrier = $this->typeCourrierRepository->find($id);

        if (empty($typeCourrier)) {
            Flash::error('Type Courrier not found');

            return redirect(route('typeCourriers.index'));
        }

        $typeCourrier = $this->typeCourrierRepository->update($request->all(), $id);

        Flash::success('Type Courrier updated successfully.');

        return redirect(route('typeCourriers.index'));
    }

    /**
     * Remove the specified TypeCourrier from storage.
     *
     * @param int $id
     *
     * @throws \Exception
     *
     * @return Response
     */
    public function destroy($id)
    {
        $typeCourrier = $this->typeCourrierRepository->find($id);

        if (empty($typeCourrier)) {
            Flash::error('Type Courrier not found');

            return redirect(route('typeCourriers.index'));
        }

        $this->typeCourrierRepository->delete($id);

        Flash::success('Type Courrier deleted successfully.');

        return redirect(route('typeCourriers.index'));
    }
}
