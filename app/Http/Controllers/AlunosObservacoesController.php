<?php

namespace App\Http\Controllers;

use App\Ccg\Aluno;
use App\Models\AlunosObservacoes;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;

class AlunosObservacoesController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return ['auth'];
    }

    /**
     * Display a listing of the resource.
     *
     * @return Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request)
    {
        // Somente um registro, pk composta por id_crl e codpes
        // Se existe o registro
        $observacoes = AlunosObservacoes::where(['id_crl' => $request->id_crl, 'codpes' => $request->codpes])->first();
        // Se existe o registro
        if (! empty($observacoes)) {
            // Se existe e $request->txtobs está vazio
            if (empty(trim($request->txtobs))) {
                // delete
                $observacoes->delete();
                // Se existe e $request->txtobs foi alterado
            } elseif ($observacoes->txtobs != $request->txtobs) {
                // update
                $observacoes->id_crl = $request->id_crl;
                $observacoes->codpes = $request->codpes;
                $observacoes->txtobs = $request->txtobs;
                $observacoes->save();
            }
            // Se não existe
        } else {
            // store
            if (! empty(trim($request->txtobs))) {
                $observacoes = new AlunosObservacoes;
                $observacoes->id_crl = $request->id_crl;
                $observacoes->codpes = $request->codpes;
                $observacoes->txtobs = $request->txtobs;
                $observacoes->save();
            }
        }

        return redirect("/creditos/{$request->codpes}/pdf".Aluno::queryHabilitacao($request->id_crl));
    }

    /**
     * Display the specified resource.
     *
     * @return Response
     */
    public function show(AlunosObservacoes $alunosObservacoes)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return Response
     */
    public function edit(AlunosObservacoes $alunosObservacoes)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @return Response
     */
    public function update(Request $request, AlunosObservacoes $alunosObservacoes)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return Response
     */
    public function destroy(AlunosObservacoes $alunosObservacoes)
    {
        //
    }
}
