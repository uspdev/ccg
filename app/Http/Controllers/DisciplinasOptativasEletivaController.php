<?php

namespace App\Http\Controllers;

use App\Models\Curriculo;
use App\Models\DisciplinasLicenciatura;
use App\Models\DisciplinasObrigatoria;
use App\Models\DisciplinasOptativasEletiva;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controllers\HasMiddleware;
use Uspdev\Replicado\Graduacao;

class DisciplinasOptativasEletivaController extends Controller implements HasMiddleware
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
    public function create(Curriculo $curriculo)
    {
        $disciplinasObrigatorias = DisciplinasObrigatoria::where('id_crl', $curriculo->id)->orderBy('coddis', 'asc')->get();
        $disciplinasOptativasEletivas = DisciplinasOptativasEletiva::where('id_crl', $curriculo->id)->orderBy('coddis', 'asc')->get();
        $disciplinasLicenciaturas = DisciplinasLicenciatura::where('id_crl', $curriculo->id)->orderBy('coddis', 'asc')->get();

        $disciplinas = Graduacao::obterDisciplinas(config('ccg.arrCoddis'));

        foreach ($disciplinas as $key => $value) {
            foreach ($disciplinasOptativasEletivas as $disciplinaOptativasEletiva) {
                if ($disciplinaOptativasEletiva['coddis'] === $value['coddis']) {
                    unset($disciplinas[$key]);
                }
            }
            foreach ($disciplinasObrigatorias as $disciplinaObrigatoria) {
                if ($disciplinaObrigatoria['coddis'] === $value['coddis']) {
                    unset($disciplinas[$key]);
                }
            }
            foreach ($disciplinasLicenciaturas as $disciplinaLicenciatura) {
                if ($disciplinaLicenciatura['coddis'] === $value['coddis']) {
                    unset($disciplinas[$key]);
                }
            }
        }

        return view('disciplinasOptativasEletivas.create', compact(
            'curriculo',
            'disciplinas',
            'disciplinasOptativasEletivas'
        ));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @return Response
     */
    public function store(Request $request, Curriculo $curriculo)
    {
        // verifica se preencheu campo com várias disciplinas
        if (! $request->coddiselt) {
            if (! $request->lstcoddis) {
                $request->session()->flash('alert-danger', 'Selecione uma disciplina ou preencha a lista de disciplinas!');

                return redirect('/disciplinasOptativasEletivas/create/'.$curriculo->id);
            } else {
                // salva várias diciplinas
                $lstcoddis = rtrim(ltrim(str_replace(' ', '', strtoupper($request->lstcoddis))));
                $lstcoddis = preg_replace('/\r|\n/', '', $lstcoddis);
                $arrlstcoddis = explode(',', $lstcoddis);
                $arrlstcoddis = array_filter($arrlstcoddis);
                $disciplinas = Graduacao::obterDisciplinas(config('ccg.arrCoddis'));
                $arrdis = [];
                foreach ($disciplinas as $disciplina) {
                    array_push($arrdis, $disciplina['coddis']);
                }
                foreach ($arrlstcoddis as $coddis) {
                    // verifica se a disciplina existe para a unidade
                    if (in_array($coddis, $arrdis)) {
                        // verifica se a disciplina não está salva
                        if (DisciplinasOptativasEletiva::where(['id_crl' => $curriculo->id, 'coddis' => $coddis])->count() == 0) {
                            // salva a disciplina
                            $disciplinasObrigatoria = new DisciplinasOptativasEletiva;
                            $disciplinasObrigatoria->id_crl = $curriculo->id;
                            $disciplinasObrigatoria->coddis = $coddis;
                            $disciplinasObrigatoria->save();
                        }
                    }
                }
            }
        } else {
            // salva uma disciplina
            $disciplinasObrigatoria = new DisciplinasOptativasEletiva;
            $disciplinasObrigatoria->id_crl = $curriculo->id;
            $disciplinasObrigatoria->coddis = $request->coddiselt;
            $disciplinasObrigatoria->save();
        }
        $request->session()->flash('alert-success', 'Disciplina(s) Optativa(s) Eletiva(s) cadastrada(s) com sucesso!');

        return redirect('/disciplinasOptativasEletivas/create/'.$curriculo->id);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return Response
     */
    public function destroy(DisciplinasOptativasEletiva $disciplinasOptativasEletiva, Request $request)
    {
        $disciplinasOptativasEletiva->delete();
        $request->session()->flash('alert-danger', 'Disciplina Optativa Eletiva apagada!');

        return redirect('/curriculos/'.$disciplinasOptativasEletiva['id_crl']);
    }

    /**
     * Método estático para salvar disciplinas obrigatórias
     * a partir da grade curricular atual do JupiterWeb
     */
    public static function storeJupiter($disciplinasOptativasEletivas, Curriculo $curriculo)
    {
        if (! is_null($disciplinasOptativasEletivas)) {
            // salva várias diciplinas
            $arrlstcoddis = array_filter($disciplinasOptativasEletivas);
            $disciplinas = Graduacao::obterDisciplinas(config('ccg.arrCoddis'));
            $arrdis = [];
            foreach ($disciplinas as $disciplina) {
                array_push($arrdis, $disciplina['coddis']);
            }
            foreach ($arrlstcoddis as $coddis) {
                // verifica se a disciplina existe para a unidade
                if (in_array($coddis, $arrdis)) {
                    // verifica se a disciplina não está salva
                    if (DisciplinasOptativasEletiva::where(['id_crl' => $curriculo->id, 'coddis' => $coddis])->count() == 0) {
                        // salva a disciplina
                        $disciplinasOptativaLivre = new DisciplinasOptativasEletiva;
                        $disciplinasOptativaLivre->id_crl = $curriculo->id;
                        $disciplinasOptativaLivre->coddis = $coddis;
                        $disciplinasOptativaLivre->save();
                    }
                }
            }
        }
    }
}
