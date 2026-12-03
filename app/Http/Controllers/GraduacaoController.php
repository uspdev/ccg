<?php

namespace App\Http\Controllers;

use App\Ccg\Aluno;
use App\Ccg\Core;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Uspdev\Replicado\Graduacao;

class GraduacaoController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('auth', except: ['index']),
        ];
    }

    public function search()
    {
        /**
         * Médoto que retorna o formulário de busca de aluno
         */
        return view('graduacao.busca');
    }

    public function searchAlunos($parteNome)
    {
        /**
         * Médoto que retorna o response/ajax com alunos ativos de graduação filtrando por parte do nome
         * e preenche o campo Nº USP com o codpes
         *
         * @param  string  $parteNome
         * @return response $alunos
         */
        $alunos = Graduacao::listarAtivos(null, null, $parteNome);

        return response($alunos);
    }

    public function dadosAcademicos(Request $request)
    {
        /**
         * Médoto que retorna os dados acadêmicos do aluno
         *
         * @param  object  $request
         * @return object $dadosAcademicos
         */
        return self::creditos($request, 'graduacao.busca', false, $request->codpes);
    }

    public function aluno(Request $request)
    {
        /**
         * Médoto que retorna os créditos do aluno dada uma rota creditos/nº usp
         *
         * @param  object  $request
         * @return view 'graduacao.busca'
         */
        $codpes = $request->route()->aluno;

        return self::creditos($request, 'graduacao.busca', false, $codpes);
    }

    public static function creditos(Request $request, $view = 'aluno.creditos', $verPdf = false, $codpes = null)
    {
        /**
         * Médoto que retorna os creditos e disciplinas que faltam do aluno de graduação
         *
         * @param  object  $request
         * @param  string  $view
         * @param  int  $codpes
         * @return view $view
         */
        // Obtém o nº USP do aluno a ser analisado
        $aluno = Aluno::getAluno($request, $codpes);
        // Verifica se o aluno está ativo na unidade
        if (Graduacao::verifica($aluno, config('ccg.codUnd')) === false) {
            // Se não for aluno ativo de graduação na unidade
            $msg = "O nº USP $aluno não pertence a um aluno ativo de Graduação nesta unidade.";
            $request->session()->flash('alert-danger', $msg);

            return redirect('/busca');
        }
        // Verifica se o vínculo do aluno com curso/habilitação está consolidado no replicado
        // (obterCursoAtivo retorna vazio quando o aluno está em LOCALIZAPESSOA mas não em VINCULOPESSOAUSP)
        if (empty(Graduacao::obterCursoAtivo($aluno))) {
            $msg = "Não foi possível obter o curso/habilitação do nº USP $aluno no replicado. Tente novamente mais tarde.";
            $request->session()->flash('alert-danger', $msg);

            return redirect('/busca');
        }
        // Obtém os dados acadêmicos
        $dadosAcademicos = Aluno::getDadosAcademicos($request, $aluno);
        // Obtém o currículo do aluno
        $curriculoAluno = Aluno::getCurriculo($request, $aluno);
        // Verifica se o aluno pertence a um currículo cadastrado
        if (empty($curriculoAluno)) {
            $nompes = $dadosAcademicos->nompes;
            $ano = substr($dadosAcademicos->dtainivin, 0, 4);
            $msg = "O aluno $aluno - $nompes não pertence a um currículo cadastrado neste sistema "
                ."(curso {$dadosAcademicos->codcur}, habilitação {$dadosAcademicos->codhab} - {$dadosAcademicos->nomhab}, ingresso em $ano).";
            $request->session()->flash('alert-danger', $msg);

            return redirect('/busca');
        }
        // Analisa as disciplinas e os créditos do aluno no currículo
        $analise = Aluno::analisarCurriculo($aluno, $curriculoAluno);

        // Obtém o gate para chavear o perfil entre secretaria e aluno
        $gate = Core::getGate();

        $dados = array_merge($analise, compact('gate', 'dadosAcademicos', 'curriculoAluno'));

        if ($verPdf == true) {
            $pdf = \PDF::loadView($view, $dados);

            return $pdf->download(config('app.name').$codpes.'.pdf');
        } else {
            return view($view, $dados);
        }
    }

    public function pdf(Request $request)
    {
        /**
         * @param  object  $request
         * @return view $view
         */
        $codpes = $request->route()->aluno;

        return self::creditos($request, 'aluno.pdf', true, $codpes);
    }
}
