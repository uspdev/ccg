<?php

namespace App\Ccg;

use App\Models\AlunosDispensas;
use App\Models\Curriculo;
use App\Models\DisciplinasLicenciatura;
use App\Models\DisciplinasLicenciaturasEquivalente;
use App\Models\DisciplinasObrigatoria;
use App\Models\DisciplinasObrigatoriasEquivalente;
use App\Models\DisciplinasOptativasEletiva;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Uspdev\Replicado\Graduacao;

class Aluno
{
    /**
     * Classe para obter informações sobre alunos de graduação
     */
    public static function getAluno(Request $request, $codpes)
    {
        /**
         * Médoto que retorna o nº USP do aluno a ser anlisado
         *
         * @param  object  $codpes
         * @return object $aluno
         */
        $gate = Core::getGate();
        if ($codpes === null and $gate == 'alunos') {
            // Se o aluno logou no sistema
            $aluno = Auth::user()->codpes;
        } elseif ($gate == 'secretaria' and $codpes === null) {
            // Se a secretaria logou no sistema e clicou em Créditos do Aluno
            // Esta situação serve somente para simular o link Meus Créditos
            // que aparece somente para o aluno de graduação logado
            $aluno = config('ccg.codpesAluno');
        } else {
            // Quando recebe um nº USP
            $aluno = $codpes;
        }

        return $aluno;
    }

    public static function getDadosAcademicos(Request $request, $codpes, $codcur = null, $codhab = null)
    {
        /**
         * Médoto que retorna os dados acadêmicos dos alunos de graduação
         *
         * Com dupla titulação (mais de uma habilitação ativa), analisa a habilitação pedida em
         * $codcur/$codhab ou na query string (?codcur=&codhab=); sem pedido, a primeira com
         * currículo cadastrado no CCG (ou a primeira, se nenhuma tiver).
         *
         * @param  object  $request
         * @param  int  $codpes
         * @return object $dadosAcademicos (inclui 'habilitacoes', todas as habilitações ativas)
         */
        // Verifica se o nº USP vem do formulário de busca ($request)
        // ou de uma chamada do sistema ($codpes)
        $codpes = ($codpes === null) ? $request->codpes : $codpes;
        // É aluno de graduação ATIVO da unidade?
        if (Graduacao::verifica($codpes, config('ccg.codUnd'))) {
            $habilitacoes = self::listarHabilitacoesAtivas($codpes);
            $curso = self::escolherHabilitacao(
                $habilitacoes,
                $codcur ?? $request->query('codcur'),
                $codhab ?? $request->query('codhab')
            );
            $programa = Graduacao::programa($codpes) ?: [];
            $dadosAcademicos = (object) [
                'codpes' => $curso['codpes'] ?? null,
                'nompes' => $curso['nompes'] ?? null,
                'codcur' => $curso['codcur'] ?? null,
                'nomcur' => $curso['nomcur'] ?? null,
                'codhab' => $curso['codhab'] ?? null,
                'nomhab' => $curso['nomhab'] ?? null,
                'dtainivin' => $curso['dtainivin'] ?? null,
                'codpgm' => $programa['codpgm'] ?? null,
                'habilitacoes' => $habilitacoes,
            ];
        } else {
            $msg = "O nº USP $codpes não pertence a um aluno ativo de Graduação nesta unidade.";
            $request->session()->flash('alert-danger', $msg);

            return redirect('/busca');
        }

        return $dadosAcademicos;
    }

    /**
     * Todas as habilitações ativas do aluno na unidade (dupla titulação tem mais de uma).
     *
     * O obterCursoAtivo do replicado devolve só uma (a primeira linha da consulta, sem ordem definida);
     * as demais vêm do listarAtivos, que devolve uma linha por habilitação, filtrado pelo nome e pelo nº USP.
     * Cada item tem codpes, nompes, codcur, nomcur, codhab, nomhab, dtainivin e
     * 'curriculo' (true se há currículo cadastrado no CCG para a habilitação e o ano de ingresso).
     */
    public static function listarHabilitacoesAtivas($codpes): array
    {
        // Consultado várias vezes por requisição: guarda no cache em memória (vale só para a requisição)
        return cache()->store('array')->rememberForever("ccg.habilitacoes.$codpes", function () use ($codpes) {
            // obterCursoAtivo retorna vazio quando o vínculo não está consolidado no replicado
            $curso = Graduacao::obterCursoAtivo($codpes);
            if (empty($curso)) {
                return [];
            }
            $campos = ['codpes', 'nompes', 'codcur', 'nomcur', 'codhab', 'nomhab', 'dtainivin'];
            $habilitacoes = [array_intersect_key($curso, array_flip($campos))];

            $ativos = Graduacao::listarAtivos(null, null, $curso['nompes']);
            foreach (is_array($ativos) ? $ativos : [] as $ativo) {
                if ($ativo['codpes'] != $codpes) {
                    continue;
                }
                $jaListada = collect($habilitacoes)->contains(
                    fn ($h) => $h['codcur'] == $ativo['codcur'] && $h['codhab'] == $ativo['codhab']
                );
                if (! $jaListada) {
                    $habilitacoes[] = array_merge(
                        array_intersect_key($ativo, array_flip($campos)),
                        ['codpes' => $curso['codpes'], 'nompes' => $curso['nompes']]
                    );
                }
            }

            foreach ($habilitacoes as &$habilitacao) {
                $habilitacao['curriculo'] = self::curriculoDaHabilitacao($habilitacao) !== null;
            }

            return $habilitacoes;
        });
    }

    /**
     * Escolhe a habilitação a analisar: a pedida (se estiver ativa); senão a primeira com currículo
     * cadastrado; senão a primeira.
     */
    public static function escolherHabilitacao(array $habilitacoes, $codcur = null, $codhab = null): array
    {
        if ($codhab) {
            foreach ($habilitacoes as $habilitacao) {
                if ($habilitacao['codhab'] == $codhab && (! $codcur || $habilitacao['codcur'] == $codcur)) {
                    return $habilitacao;
                }
            }
        }

        return collect($habilitacoes)->firstWhere('curriculo', true) ?? ($habilitacoes[0] ?? []);
    }

    /**
     * Currículo cadastrado no CCG para a habilitação (curso, habilitação e ano de ingresso).
     */
    public static function curriculoDaHabilitacao($habilitacao): ?Curriculo
    {
        return Curriculo::where('codcur', $habilitacao['codcur'])
            ->where('codhab', $habilitacao['codhab'])
            ->whereYear('dtainicrl', substr($habilitacao['dtainivin'], 0, 4))
            ->first();
    }

    /**
     * Query string que seleciona a habilitação do currículo (?codcur=&codhab=), para links e redirecionamentos.
     */
    public static function queryHabilitacao($id_crl): string
    {
        $curriculo = Curriculo::find($id_crl);

        return $curriculo ? '?'.http_build_query(['codcur' => $curriculo->codcur, 'codhab' => $curriculo->codhab]) : '';
    }

    public static function getCurriculo(Request $request, $codpes)
    {
        /**
         * Médoto que retorna os dados curriculares dos alunos de graduação
         *
         * @param  object  $request
         * @param  int  $codpes
         * @return object $dadosAcademicos
         */
        // Currículo do aluno (da habilitação escolhida em getDadosAcademicos)
        $curriculo = self::curriculoDaHabilitacao((array) self::getDadosAcademicos($request, $codpes));

        // Verifica se o aluno pertence a um currículo cadastrado
        return $curriculo ? self::dadosCurriculo($curriculo) : [];
    }

    /**
     * Analisa a situação do aluno no currículo: disciplinas concluídas e que faltam,
     * créditos em optativas, equivalentes das que faltam e dispensas.
     *
     * Usado pela tela de créditos, pelo PDF do aluno e pelo PDF de todos os alunos do currículo.
     *
     * @param  int  $aluno  nº USP
     * @param  object  $curriculoAluno  formato de getCurriculo()
     */
    public static function analisarCurriculo($aluno, $curriculoAluno): array
    {
        $id_crl = $curriculoAluno->id_crl;

        // Disciplinas do currículo
        $disciplinasObrigatorias = self::getDisciplinasObrigatorias($id_crl);
        $disciplinasOptativasEletivas = self::getDisciplinasOptativasEletivas($id_crl);
        $disciplinasLicenciaturas = self::getDisciplinasLicenciaturas($id_crl);
        // Disciplinas concluídas do aluno
        $disciplinasConcluidas = self::getDisciplinasConcluidas($aluno);
        // Obrigatórias concluídas (inclusive por equivalência) e que faltam
        $disciplinasObrigatoriasConcluidas = self::getDisciplinasObrigatoriasConcluidas($aluno, $id_crl);
        $disciplinasObrigatoriasFaltam = array_diff($disciplinasObrigatorias, $disciplinasObrigatoriasConcluidas);
        // Optativas eletivas concluídas e que faltam/disponíveis
        $disciplinasOptativasEletivasConcluidas = self::getDisciplinasOptativasEletivasConcluidas($aluno, $id_crl);
        $disciplinasOptativasEletivasFaltam = array_diff($disciplinasOptativasEletivas, $disciplinasOptativasEletivasConcluidas);
        // Créditos (aula e aula + trabalho) nas optativas eletivas concluídas
        $numcredisoptelt = self::getTotalCreditosDisciplinasOptativasEletivasConcluidas($aluno, $id_crl);
        $numtotcredisoptelt = self::getTotalCreditosAulasTrabalhosDisciplinasOptativasEletivasConcluidas($aluno, $id_crl);
        // Licenciaturas concluídas (inclusive por equivalência) e que faltam
        $disciplinasLicenciaturasConcluidas = self::getDisciplinasLicenciaturasConcluidas($aluno, $id_crl);
        $disciplinasLicenciaturasFaltam = array_diff($disciplinasLicenciaturas, $disciplinasLicenciaturasConcluidas);
        // Disciplinas exigidas no currículo
        $disciplinasCurriculo = array_merge($disciplinasObrigatorias, $disciplinasOptativasEletivasConcluidas, $disciplinasLicenciaturas);
        // Optativas livres concluídas (só se o currículo exige créditos em livres)
        if (($curriculoAluno->numcredisoptliv + $curriculoAluno->numtotcredisoptliv) == 0) {
            $disciplinasOptativasLivresConcluidas = [];
        } else {
            $disciplinasOptativasLivresConcluidas = array_diff($disciplinasConcluidas, $disciplinasCurriculo);
        }
        // Créditos (aula e aula + trabalho) nas optativas livres concluídas
        $numcredisoptliv = self::getTotalCreditosDisciplinasOptativasLivresConcluidas($aluno, $id_crl, $disciplinasOptativasLivresConcluidas);
        $numtotcredisoptliv = self::getTotalCreditosAulasTrabalhosDisciplinasOptativasLivresConcluidas($aluno, $id_crl, $disciplinasOptativasLivresConcluidas);
        // As views usam as disciplinas concluídas como vêm do replicado
        $disciplinasConcluidas = Graduacao::disciplinasConcluidas($aluno, config('ccg.codUnd'));

        // Equivalentes das obrigatórias e licenciaturas que faltam: [coddis => [[coddis_eqv, tipeqv], ...]]
        $disciplinasObrigatoriasEquivalentesFaltam = [];
        foreach ($disciplinasObrigatoriasFaltam as $coddis) {
            $id_dis_obr = DisciplinasObrigatoria::where(['id_crl' => $id_crl, 'coddis' => $coddis])->value('id');
            $equivalentes = DisciplinasObrigatoriasEquivalente::where('id_dis_obr', $id_dis_obr)->orderBy('coddis', 'asc')->get();
            foreach ($equivalentes as $equivalente) {
                $disciplinasObrigatoriasEquivalentesFaltam[$coddis][] = [$equivalente['coddis'], $equivalente['tipeqv']];
            }
        }
        $disciplinasLicenciaturasEquivalentesFaltam = [];
        foreach ($disciplinasLicenciaturasFaltam as $coddis) {
            $id_dis_lic = DisciplinasLicenciatura::where(['id_crl' => $id_crl, 'coddis' => $coddis])->value('id');
            $equivalentes = DisciplinasLicenciaturasEquivalente::where('id_dis_lic', $id_dis_lic)->orderBy('coddis', 'asc')->get();
            foreach ($equivalentes as $equivalente) {
                $disciplinasLicenciaturasEquivalentesFaltam[$coddis][] = [$equivalente['coddis'], $equivalente['tipeqv']];
            }
        }

        // Dispensas
        $dispensas = AlunosDispensas::where(['id_crl' => $id_crl, 'codpes' => $aluno])->get()->toArray();
        if (! empty($dispensas)) {
            $dispensas = explode(',', $dispensas[0]['coddis']);
        }

        return compact(
            'disciplinasConcluidas', 'disciplinasObrigatoriasConcluidas', 'disciplinasObrigatoriasFaltam',
            'disciplinasOptativasEletivasConcluidas', 'disciplinasOptativasEletivasFaltam', 'disciplinasOptativasLivresConcluidas',
            'numcredisoptelt', 'numtotcredisoptelt', 'numcredisoptliv', 'numtotcredisoptliv',
            'disciplinasLicenciaturasConcluidas', 'disciplinasLicenciaturasFaltam',
            'disciplinasObrigatoriasEquivalentesFaltam', 'disciplinasLicenciaturasEquivalentesFaltam', 'dispensas'
        );
    }

    /**
     * Dados do currículo no formato de getCurriculo(), a partir do model.
     */
    public static function dadosCurriculo(Curriculo $curriculo): object
    {
        return (object) [
            'id_crl' => $curriculo->id,
            'numcredisoptelt' => $curriculo->numcredisoptelt,
            'numcredisoptliv' => $curriculo->numcredisoptliv,
            'dtainicrl' => substr($curriculo->dtainicrl, 0, 4),
            'txtobs' => $curriculo->txtobs,
            'numtotcredisoptelt' => $curriculo->numtotcredisoptelt,
            'numtotcredisoptliv' => $curriculo->numtotcredisoptliv,
        ];
    }

    public static function getDisciplinasObrigatorias($id_crl)
    {
        /**
         * Médoto que retorna as disciplinas obrigatórias no currículo do aluno de graduação
         *
         * @param  int  $id_crl
         * @return array $disciplinasObrigatoriasCoddis
         */
        $disciplinasObrigatorias = DisciplinasObrigatoria::where('id_crl', $id_crl)
            ->orderBy('coddis', 'asc')
            ->get()
            ->toArray();
        $disciplinasObrigatoriasCoddis = [];
        foreach ($disciplinasObrigatorias as $disciplinaObrigatoria) {
            array_push($disciplinasObrigatoriasCoddis, $disciplinaObrigatoria['coddis']);
        }
        sort($disciplinasObrigatoriasCoddis);

        return $disciplinasObrigatoriasCoddis;
    }

    public static function getDisciplinasOptativasEletivas($id_crl)
    {
        /**
         * Médoto que retorna as disciplinas optativas eletivas no currículo do aluno de graduação
         *
         * @param  int  $id_crl
         * @return array $disciplinasOptativasEletivasCoddis
         */
        $disciplinasOptativasEletivas = DisciplinasOptativasEletiva::where('id_crl', $id_crl)
            ->orderBy('coddis', 'asc')
            ->get()
            ->toArray();
        $disciplinasOptativasEletivasCoddis = [];
        foreach ($disciplinasOptativasEletivas as $disciplinaOptativaEletiva) {
            array_push($disciplinasOptativasEletivasCoddis, $disciplinaOptativaEletiva['coddis']);
        }
        sort($disciplinasOptativasEletivasCoddis);

        return $disciplinasOptativasEletivasCoddis;
    }

    public static function getDisciplinasLicenciaturas($id_crl)
    {
        /**
         * Médoto que retorna as disciplinas de licenciaturas no currículo do aluno de graduação
         *
         * @param  int  $id_crl
         * @return array $disciplinasLicenciaturasCoddis
         */
        $disciplinasLicenciaturas = DisciplinasLicenciatura::where('id_crl', $id_crl)
            ->orderBy('coddis', 'asc')
            ->get()
            ->toArray();
        $disciplinasLicenciaturasCoddis = [];
        foreach ($disciplinasLicenciaturas as $disciplinaLicenciatura) {
            array_push($disciplinasLicenciaturasCoddis, $disciplinaLicenciatura['coddis']);
        }
        sort($disciplinasLicenciaturasCoddis);

        return $disciplinasLicenciaturasCoddis;
    }

    public static function getDisciplinasObrigatoriasEquivalentes($id_crl)
    {
        /**
         * Médoto que retorna as disciplinas obrigatórias equivalentes no currículo do aluno de graduação
         *
         * @param  int  $id_crl
         * @return array $disciplinasObrigatoriasEquivalentes
         */
        $disciplinasObrigatoriasEquivalentes = [];
        $disciplinasObrigatorias = DisciplinasObrigatoria::where('id_crl', $id_crl)
            ->orderBy('coddis', 'asc')
            ->get()
            ->toArray();
        foreach ($disciplinasObrigatorias as $disciplinaObrigatoria) {
            // Consulta se tem equivalente
            $disciplinaObrigatoriaEquivalente = DisciplinasObrigatoriasEquivalente::where('id_dis_obr', $disciplinaObrigatoria['id'])
                ->orderBy('coddis', 'asc')
                ->get();
            // Se tem equivalentes
            if ($disciplinaObrigatoriaEquivalente->isEmpty() == false) {
                // Monta array com as equivalentes
                $y = 0;
                foreach ($disciplinaObrigatoriaEquivalente as $obrigatoriaEquivalente) {
                    $disciplinasObrigatoriasEquivalentes[$disciplinaObrigatoria['coddis']][$y] = $obrigatoriaEquivalente['coddis'];
                    $y++;
                }
            }
        }

        return $disciplinasObrigatoriasEquivalentes;
    }

    public static function getDisciplinasLicenciaturasEquivalentes($id_crl)
    {
        /**
         * Médoto que retorna as disciplinas de licenciaturas equivalentes no currículo do aluno de graduação
         *
         * @param  int  $id_crl
         * @return array $disciplinasLicenciaturasEquivalentes
         */
        $disciplinasLicenciaturasEquivalentes = [];
        $disciplinasLicenciaturas = DisciplinasLicenciatura::where('id_crl', $id_crl)
            ->orderBy('coddis', 'asc')
            ->get()
            ->toArray();
        foreach ($disciplinasLicenciaturas as $disciplinaLicenciatura) {
            // Consulta se tem equivalente
            $disciplinaLicenciaturaEquivalente = DisciplinasLicenciaturasEquivalente::where('id_dis_lic', $disciplinaLicenciatura['id'])
                ->orderBy('coddis', 'asc')
                ->get();
            // Se tem equivalentes
            if ($disciplinaLicenciaturaEquivalente->isEmpty() == false) {
                // Monta array com as equivalentes
                $y = 0;
                foreach ($disciplinaLicenciaturaEquivalente as $licenciaturaEquivalente) {
                    $disciplinasLicenciaturasEquivalentes[$disciplinaLicenciatura['coddis']][$y] = $licenciaturaEquivalente['coddis'];
                    $y++;
                }
            }
        }

        return $disciplinasLicenciaturasEquivalentes;
    }

    public static function getDisciplinasConcluidas($aluno)
    {
        /**
         * Médoto que retorna as disciplinas concluídas do aluno de graduação
         *
         * @param  int  $aluno
         * @return array $disciplinasConcluidasCoddis
         */
        $disciplinasConcluidas = Graduacao::disciplinasConcluidas($aluno, config('ccg.codUnd'));
        $disciplinasConcluidasCoddis = [];
        foreach ($disciplinasConcluidas as $disciplinaConcluida) {
            array_push($disciplinasConcluidasCoddis, $disciplinaConcluida['coddis']);
        }
        sort($disciplinasConcluidasCoddis);

        return $disciplinasConcluidasCoddis;
    }

    public static function getDisciplinasObrigatoriasConcluidas($aluno, $id_crl)
    {
        /**
         * Médoto que retorna as disciplinas obrigatorias concluídas do aluno de graduação
         *
         * @param  int  $aluno
         * @param  int  $id_crl
         * @return array $disciplinasObrigatoriasConcluidas
         */
        $disciplinasObrigatoriasRs = DisciplinasObrigatoria::where('id_crl', $id_crl)
            ->orderBy('coddis', 'asc')
            ->get()
            ->toArray();
        $disciplinasConcluidasRs = Graduacao::disciplinasConcluidas($aluno, config('ccg.codUnd'));
        $disObr = [];
        $disCon = [];
        $disObrCon = [];
        foreach ($disciplinasObrigatoriasRs as $disciplinaObrigatoriaRs) {
            array_push($disObr, $disciplinaObrigatoriaRs['coddis']);
        }
        $lin = 1;
        foreach ($disciplinasConcluidasRs as $disciplinaConcluidaRs) {
            array_push($disCon, $disciplinaConcluidaRs['coddis']);
            foreach ($disObr as $dObr) {
                if ($disciplinaConcluidaRs['coddis'] == $dObr) {
                    array_push($disObrCon, $dObr);
                    // echo "$lin $dObr concluida<br />";
                    $lin++;
                }
            }
        }
        $disObrFal = array_diff($disObr, $disObrCon);
        foreach ($disObrFal as $dObrFal) {
            $disObrFalId = DisciplinasObrigatoria::select('id')
                ->where(['id_crl' => $id_crl, 'coddis' => $dObrFal])
                ->get()
                ->toArray();
            $dObrFalId = $disObrFalId[0]['id'];
            $disciplinasObrigatoriasEquivalentes = DisciplinasObrigatoriasEquivalente::where('id_dis_obr', $dObrFalId)
                ->with('disciplinasObrigatorias')
                ->get()
                ->toArray();
            if (count($disciplinasObrigatoriasEquivalentes) > 0) {
                $eqvTip = '';
                $eqvDis = '';
                $eqvSts = 'não';
                foreach ($disciplinasObrigatoriasEquivalentes as $disciplinaEquivalente) {
                    if ($disciplinaEquivalente['tipeqv'] == 'OU') {
                        $eqvTip = 'OU';
                    } else {
                        $eqvTip = 'E';
                    }
                    $eqvDis .= $disciplinaEquivalente['coddis'];
                    // equivalencia OU
                    if ((in_array($disciplinaEquivalente['coddis'], $disCon)) and ($eqvTip == 'OU')) {
                        $eqvDis .= ' ';
                        $eqvSts = '';
                        array_push($disObrCon, $dObrFal);
                        unset($disObrFal[array_search($dObrFal, $disObrFal)]);
                        // equivalencia E
                    } elseif ($eqvTip == 'E') {
                        $eqvDis .= ' ';
                    }
                }
                // equivalencia E
                $arrEqvE = [];
                $disObrOK = '';
                if ($eqvTip == 'E') {
                    $arrEqvE = explode(' ', trim($eqvDis));
                    foreach ($arrEqvE as $eqvE) {
                        if (in_array($eqvE, $disCon)) {
                            $disObrOK .= 'OK ';
                            // echo "$eqvE<br />";
                        } else {
                            $disObrOK .= '* ';
                        }
                    }
                    // Cumpriu toda equivalencia E?
                    if (! in_array('*', explode(' ', trim($disObrOK)))) {
                        array_push($disObrCon, $dObrFal);
                        unset($disObrFal[array_search($dObrFal, $disObrFal)]);
                    }
                }
                // dd($disObrOK);
                if ($eqvSts == '') {
                    // echo "$lin $dObrFal $eqvSts concluida através de equivalência do tipo $eqvTip com $eqvDis<br />";
                } else {
                    // echo "$lin $dObrFal <strong>$eqvSts concluida</strong> e tem equivalência do tipo $eqvTip com $eqvDis<br />";
                }
            } else {
                // echo "$lin $dObrFal <strong>não concluida</strong> e não tem equivalência<br />";
            }
            $lin++;
        }
        sort($disObrCon);

        return $disObrCon;
    }

    public static function getDisciplinasOptativasEletivasConcluidas($aluno, $id_crl)
    {
        /**
         * Médoto que retorna as disciplinas optativas eletivas concluídas do aluno de graduação
         *
         * @param  int  $aluno
         * @param  int  $id_crl
         * @return array $disciplinasOptativasEletivasConcluidas
         */
        $disciplinasOptativasEletivasRs = DisciplinasOptativasEletiva::where('id_crl', $id_crl)
            ->orderBy('coddis', 'asc')
            ->get()
            ->toArray();
        $disciplinasOptativasEletivasConcluidas = [];
        $disciplinasConcluidasRs = Graduacao::disciplinasConcluidas($aluno, config('ccg.codUnd'));
        foreach ($disciplinasConcluidasRs as $disciplinaConcluida) {
            foreach ($disciplinasOptativasEletivasRs as $disciplinaOptativaEletiva) {
                if ($disciplinaConcluida['coddis'] == $disciplinaOptativaEletiva['coddis']) {
                    array_push($disciplinasOptativasEletivasConcluidas, $disciplinaConcluida['coddis']);
                }
            }
        }

        return $disciplinasOptativasEletivasConcluidas;
    }

    public static function getTotalCreditosDisciplinasOptativasEletivasConcluidas($aluno, $id_crl)
    {
        /**
         * Médoto que retorna o total de créditos nas disciplinas optativas eletivas concluídas do aluno de graduação
         *
         * @param  int  $aluno
         * @param  int  $id_crl
         * @return int $numcredisoptelt
         */
        $disciplinasOptativasEletivasRs = DisciplinasOptativasEletiva::where('id_crl', $id_crl)
            ->orderBy('coddis', 'asc')
            ->get()
            ->toArray();
        $numcredisoptelt = 0;
        $disciplinasConcluidasRs = Graduacao::disciplinasConcluidas($aluno, config('ccg.codUnd'));
        $dispensas = AlunosDispensas::where(['id_crl' => $id_crl, 'codpes' => $aluno])->get()->toArray();
        if (! empty($dispensas)) {
            $dispensas = explode(',', $dispensas[0]['coddis']);
        }
        foreach ($disciplinasConcluidasRs as $disciplinaConcluida) {
            foreach ($disciplinasOptativasEletivasRs as $disciplinaOptativaEletiva) {
                if ($disciplinaConcluida['coddis'] == $disciplinaOptativaEletiva['coddis']) {
                    if (! in_array($disciplinaConcluida['coddis'], $dispensas)) {
                        // Total de Créditos Concluídos Optativas Eletivas
                        $numcredisoptelt += $disciplinaConcluida['creaul'];
                    }
                }
            }
        }

        return $numcredisoptelt;
    }

    public static function getTotalCreditosAulasTrabalhosDisciplinasOptativasEletivasConcluidas($aluno, $id_crl)
    {
        /**
         * Médoto que retorna o total de créditos (aulas + trabalhos) nas disciplinas optativas eletivas concluídas do aluno de graduação
         *
         * @param  int  $aluno
         * @param  int  $id_crl
         * @return int $numtotcredisoptelt
         */
        $disciplinasOptativasEletivasRs = DisciplinasOptativasEletiva::where('id_crl', $id_crl)
            ->orderBy('coddis', 'asc')
            ->get()
            ->toArray();
        $numtotcredisoptelt = 0;
        $disciplinasConcluidasRs = Graduacao::disciplinasConcluidas($aluno, config('ccg.codUnd'));
        $dispensas = AlunosDispensas::where(['id_crl' => $id_crl, 'codpes' => $aluno])->get()->toArray();
        if (! empty($dispensas)) {
            $dispensas = explode(',', $dispensas[0]['coddis']);
        }
        foreach ($disciplinasConcluidasRs as $disciplinaConcluida) {
            foreach ($disciplinasOptativasEletivasRs as $disciplinaOptativaEletiva) {
                if ($disciplinaConcluida['coddis'] == $disciplinaOptativaEletiva['coddis']) {
                    if (! in_array($disciplinaConcluida['coddis'], $dispensas)) {
                        // Total de Créditos Concluídos Optativas Eletivas
                        $numtotcredisoptelt += $disciplinaConcluida['creaul'] + $disciplinaConcluida['cretrb'];
                    }
                }
            }
        }

        return $numtotcredisoptelt;
    }

    public static function getDisciplinasLicenciaturasConcluidas($aluno, $id_crl)
    {
        /**
         * Médoto que retorna as disciplinas licenciaturas concluídas do aluno de graduação
         *
         * @param  int  $aluno
         * @param  int  $id_crl
         * @return array $disciplinasLicenciaturasConcluidas
         */
        $disciplinasLicenciaturasRs = DisciplinasLicenciatura::where('id_crl', $id_crl)
            ->orderBy('coddis', 'asc')
            ->get()
            ->toArray();
        $disciplinasConcluidasRs = Graduacao::disciplinasConcluidas($aluno, config('ccg.codUnd'));
        $disLic = [];
        $disCon = [];
        $disLicCon = [];
        foreach ($disciplinasLicenciaturasRs as $disciplinaLicenciaturaRs) {
            array_push($disLic, $disciplinaLicenciaturaRs['coddis']);
        }
        $lin = 1;
        foreach ($disciplinasConcluidasRs as $disciplinaConcluidaRs) {
            array_push($disCon, $disciplinaConcluidaRs['coddis']);
            foreach ($disLic as $dLic) {
                if ($disciplinaConcluidaRs['coddis'] == $dLic) {
                    array_push($disLicCon, $dLic);
                    // echo "$lin $dLic concluida<br />";
                    $lin++;
                }
            }
        }
        $disLicFal = array_diff($disLic, $disLicCon);
        foreach ($disLicFal as $dLicFal) {
            $disLicFalId = DisciplinasLicenciatura::select('id')
                ->where(['id_crl' => $id_crl, 'coddis' => $dLicFal])
                ->get()
                ->toArray();
            $dLicFalId = $disLicFalId[0]['id'];
            $disciplinasLicenciaturasEquivalentes = DisciplinasLicenciaturasEquivalente::where('id_dis_lic', $dLicFalId)
                ->with('disciplinasLicenciaturas')
                ->get()
                ->toArray();
            if (count($disciplinasLicenciaturasEquivalentes) > 0) {
                $eqvTip = '';
                $eqvDis = '';
                $eqvSts = 'não';
                foreach ($disciplinasLicenciaturasEquivalentes as $disciplinaEquivalente) {
                    if ($disciplinaEquivalente['tipeqv'] == 'OU') {
                        $eqvTip = 'OU';
                    } else {
                        $eqvTip = 'E';
                    }
                    $eqvDis .= $disciplinaEquivalente['coddis'];
                    // equivalencia OU
                    if ((in_array($disciplinaEquivalente['coddis'], $disCon)) and ($eqvTip == 'OU')) {
                        $eqvDis .= ' ';
                        $eqvSts = '';
                        array_push($disLicCon, $dLicFal);
                        unset($disLicFal[array_search($dLicFal, $disLicFal)]);
                        // equivalencia E
                    } elseif ($eqvTip == 'E') {
                        $eqvDis .= ' ';
                    }
                }
                // equivalencia E
                $arrEqvE = [];
                $disLicOK = '';
                if ($eqvTip == 'E') {
                    $arrEqvE = explode(' ', trim($eqvDis));
                    foreach ($arrEqvE as $eqvE) {
                        if (in_array($eqvE, $disCon)) {
                            $disLicOK .= 'OK ';
                            // echo "$eqvE<br />";
                        } else {
                            $disLicOK .= '* ';
                        }
                    }
                    // Cumpriu toda equivalencia E?
                    if (! in_array('*', explode(' ', trim($disLicOK)))) {
                        array_push($disLicCon, $dLicFal);
                        unset($disLicFal[array_search($dLicFal, $disLicFal)]);
                    }
                }
                // dd($disLicOK);
                if ($eqvSts == '') {
                    // echo "$lin $dLicFal $eqvSts concluida através de equivalência do tipo $eqvTip com $eqvDis<br />";
                } else {
                    // echo "$lin $dLicFal <strong>$eqvSts concluida</strong> e tem equivalência do tipo $eqvTip com $eqvDis<br />";
                }
            } else {
                // echo "$lin $dLicFal <strong>não concluida</strong> e não tem equivalência<br />";
            }
            $lin++;
        }
        sort($disLicCon);

        return $disLicCon;
    }

    public static function getTotalCreditosDisciplinasOptativasLivresConcluidas($aluno, $id_crl, $disciplinasOptativasLivresConcluidas)
    {
        /**
         * Médoto que retorna o total de créditos nas disciplinas optativas livres concluídas do aluno de graduação
         *
         * @param  int  $aluno
         * @param  int  $id_crl
         * @param  array  $disciplinasOptativasLivresConcluidas
         * @return int $numcredisoptliv
         */
        $numcredisoptliv = 0;
        $disciplinasConcluidasRs = Graduacao::disciplinasConcluidas($aluno, config('ccg.codUnd'));
        $dispensas = AlunosDispensas::where(['id_crl' => $id_crl, 'codpes' => $aluno])->get()->toArray();
        if (! empty($dispensas)) {
            $dispensas = explode(',', $dispensas[0]['coddis']);
        }
        foreach ($disciplinasConcluidasRs as $disciplinaConcluida) {
            foreach ($disciplinasOptativasLivresConcluidas as $disciplinaOptativaLivre) {
                if ($disciplinaConcluida['coddis'] == $disciplinaOptativaLivre) {
                    // Verificar se é equivalente
                    if (self::getConcluiuEquivalente($disciplinaConcluida['coddis'], $id_crl, 'Obrigatoria') == 0 and
                        self::getConcluiuEquivalente($disciplinaConcluida['coddis'], $id_crl, 'Licenciatura') == 0) {
                        if (! in_array($disciplinaConcluida['coddis'], $dispensas)) {
                            // Total de Créditos Concluídos Optativas Livres
                            $numcredisoptliv += $disciplinaConcluida['creaul'];
                        }
                    }
                }
            }
        }
        // Créditos atribuídos em disciplinas livres cursadas no exterior
        // (só considera retorno em array: o modo fake do replicado não tem dados para este método)
        $disciplinasConcluidasAE = Graduacao::creditosDisciplinasConcluidasAproveitamentoEstudosExterior($aluno, config('ccg.codUnd'));
        foreach (is_array($disciplinasConcluidasAE) ? $disciplinasConcluidasAE : [] as $disciplinaConcluida) {
            $numcredisoptliv += $disciplinaConcluida['creaulatb'];
        }

        return $numcredisoptliv;
    }

    public static function getTotalCreditosAulasTrabalhosDisciplinasOptativasLivresConcluidas($aluno, $id_crl, $disciplinasOptativasLivresConcluidas)
    {
        /**
         * Médoto que retorna o total de créditos (aulas + trabalhos) nas disciplinas optativas livres concluídas do aluno de graduação
         *
         * @param  int  $aluno
         * @param  int  $id_crl
         * @param  array  $disciplinasOptativasLivresConcluidas
         * @return int $numtotcredisoptliv
         */
        $numtotcredisoptliv = 0;
        $disciplinasConcluidasRs = Graduacao::disciplinasConcluidas($aluno, config('ccg.codUnd'));
        $dispensas = AlunosDispensas::where(['id_crl' => $id_crl, 'codpes' => $aluno])->get()->toArray();
        if (! empty($dispensas)) {
            $dispensas = explode(',', $dispensas[0]['coddis']);
        }
        foreach ($disciplinasConcluidasRs as $disciplinaConcluida) {
            foreach ($disciplinasOptativasLivresConcluidas as $disciplinaOptativaLivre) {
                if ($disciplinaConcluida['coddis'] == $disciplinaOptativaLivre) {
                    // Verificar se é equivalente
                    if (self::getConcluiuEquivalente($disciplinaConcluida['coddis'], $id_crl, 'Obrigatoria') == 0 and
                        self::getConcluiuEquivalente($disciplinaConcluida['coddis'], $id_crl, 'Licenciatura') == 0) {
                        if (! in_array($disciplinaConcluida['coddis'], $dispensas)) {
                            // Total de Créditos Concluídos Optativas Livres
                            $numtotcredisoptliv += $disciplinaConcluida['creaul'] + $disciplinaConcluida['cretrb'];
                        }
                    }
                }
            }
        }
        // Créditos atribuídos em disciplinas livres cursadas no exterior
        // (só considera retorno em array: o modo fake do replicado não tem dados para este método)
        $disciplinasConcluidasAE = Graduacao::creditosDisciplinasConcluidasAproveitamentoEstudosExterior($aluno, config('ccg.codUnd'));
        foreach (is_array($disciplinasConcluidasAE) ? $disciplinasConcluidasAE : [] as $disciplinaConcluida) {
            $numtotcredisoptliv += $disciplinaConcluida['creaulatb'];
        }

        return $numtotcredisoptliv;
    }

    public static function getAlunosCurriculo($curriculo)
    {
        /**
         * Médoto que retorna os alunos de um currículo
         *
         * @param  array  $curriculo
         * @return array $alunosCurriculo
         */
        $alunosCurriculo = [];
        // Alunos ativos da unidade no curso e ano de ingresso do currículo (uma única consulta;
        // só retorna alunos com vínculo consolidado em VINCULOPESSOAUSP)
        $alunosCurso = Graduacao::listarAtivos($curriculo['codcur'], substr($curriculo['dtainicrl'], 0, 4));
        foreach ($alunosCurso as $aluno) {
            if ($aluno['codhab'] == $curriculo['codhab']) {
                $alunosCurriculo[] = [
                    'codpes' => $aluno['codpes'],
                    'nompes' => $aluno['nompes'],
                ];
            }
        }

        return $alunosCurriculo;
    }

    public static function getConcluiuEquivalente($coddis, $id_crl, $table)
    {
        /**
         * Médoto que verifica se concluiu a disciplina equivalente
         * Retorna 1 se foi concluida
         *
         * @param  string  $coddis
         * @param  int  $id_crl
         * @param  string  $table  values 'Obrigatoria' or 'Licenciatura'
         * @return int $consulta
         */
        $id_dis = ($table == 'Obrigatoria') ? 'obr' : 'lic';
        $consulta = DB::table("Disciplinas{$table}sEquivalentes")
            ->join("Disciplinas{$table}s", "Disciplinas{$table}sEquivalentes.id_dis_{$id_dis}", '=', "Disciplinas{$table}s.id")
            ->where([
                "Disciplinas{$table}sEquivalentes.coddis" => $coddis,
                "Disciplinas{$table}s.id_crl" => $id_crl,
            ])
            ->get()->count();

        return $consulta;
    }
}
