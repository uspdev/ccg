<?php

namespace App\Http\Controllers;

use App\Ccg\Aluno;
use App\Models\AlunosDispensas;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;

class AlunosDispensasController extends Controller implements HasMiddleware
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
        // Se alguma disciplina foi selecionada
        if (isset($request->coddis)) {
            // Somente registro id_crl e codpes
            // Se existe registro, deleta
            $delete = AlunosDispensas::where(['id_crl' => $request->id_crl, 'codpes' => $request->codpes])->delete();
            // Salva as dispensas selecionadas
            $dispensas = new AlunosDispensas;
            $dispensas->id_crl = $request->id_crl;
            $dispensas->codpes = $request->codpes;
            $dispensas->coddis = implode(',', $request->coddis);
            $dispensas->save();
            // Se nenhuma disciplina foi selecionada, delete
        } else {
            $delete = AlunosDispensas::where(['id_crl' => $request->id_crl, 'codpes' => $request->codpes])->delete();
        }

        // Recalcula os créditos
        return redirect("/creditos/{$request->codpes}".Aluno::queryHabilitacao($request->id_crl));
    }

    /**
     * Display the specified resource.
     *
     * @return Response
     */
    public function show(AlunosDispensas $alunosDispensas)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @return Response
     */
    public function edit(AlunosDispensas $alunosDispensas)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @return Response
     */
    public function update(Request $request, AlunosDispensas $alunosDispensas)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @return Response
     */
    public function destroy(AlunosDispensas $alunosDispensas)
    {
        //
    }
}
