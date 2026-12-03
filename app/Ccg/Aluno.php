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

    public static function getDadosAcademicos(Request $request, $codpes)
    {
        /**
         * Médoto que retorna os dados acadêmicos dos alunos de graduação
         *
         * @param  object  $request
         * @param  int  $codpes
         * @return object $dadosAcademicos
         */
        // Verifica se o nº USP vem do formulário de busca ($request)
        // ou de uma chamada do sistema ($codpes)
        $codpes = ($codpes === null) ? $request->codpes : $codpes;
        // É aluno de graduação ATIVO da unidade?
        if (Graduacao::verifica($codpes, config('ccg.codUnd'))) {
            // Graduacao::curso retorna false quando o vínculo não está consolidado no replicado
            $curso = Graduacao::curso($codpes, config('ccg.codUnd')) ?: [];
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
            ];
        } else {
            $msg = "O nº USP $codpes não pertence a um aluno ativo de Graduação nesta unidade.";
            $request->session()->flash('alert-danger', $msg);

            return redirect('/busca');
        }

        return $dadosAcademicos;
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
        // Currículo do aluno
        $curriculo = Curriculo::where('codcur', self::getDadosAcademicos($request, $codpes)->codcur)
            ->where('codhab', self::getDadosAcademicos($request, $codpes)->codhab)
            ->whereYear('dtainicrl', substr(self::getDadosAcademicos($request, $codpes)->dtainivin, 0, 4))
            ->get();
        // Verifica se o aluno pertence a um currículo cadastrado
        if ($curriculo->isEmpty()) {
            $curriculoAluno = [];
        } else {
            // Dados do Currículo do Aluno
            $curriculoAluno = (object) [
                'id_crl' => $curriculo[0]->id,
                'numcredisoptelt' => $curriculo[0]->numcredisoptelt,
                'numcredisoptliv' => $curriculo[0]->numcredisoptliv,
                'dtainicrl' => substr($curriculo[0]->dtainicrl, 0, 4),
                'txtobs' => $curriculo[0]->txtobs,
                'numtotcredisoptelt' => $curriculo[0]->numtotcredisoptelt,
                'numtotcredisoptliv' => $curriculo[0]->numtotcredisoptliv,
            ];
        }

        return $curriculoAluno;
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
        $disciplinasConcluidasAE = Graduacao::creditosDisciplinasConcluidasAproveitamentoEstudosExterior($aluno, config('ccg.codUnd'));
        foreach ($disciplinasConcluidasAE as $disciplinaConcluida) {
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
        $disciplinasConcluidasAE = Graduacao::creditosDisciplinasConcluidasAproveitamentoEstudosExterior($aluno, config('ccg.codUnd'));
        foreach ($disciplinasConcluidasAE as $disciplinaConcluida) {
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
        // Busca os alunos da unidade
        $alunosUnidade = Graduacao::ativos(config('ccg.codUnd'));
        foreach ($alunosUnidade as $alunoUnidade) {
            $dadosAluno = Graduacao::curso($alunoUnidade['codpes'], config('ccg.codUnd'));
            // Ignora alunos cujo vínculo ainda não foi consolidado no replicado (curso retorna false)
            if ($dadosAluno === false) {
                continue;
            }
            if (($dadosAluno['codcurgrd'] == $curriculo['codcur']) and
                ($dadosAluno['codhab'] == $curriculo['codhab']) and
                (substr($dadosAluno['dtainivin'], 0, 4) == substr($curriculo['dtainicrl'], 0, 4))
            ) {
                array_push($alunosCurriculo, [
                    'codpes' => $dadosAluno['codpes'],
                    'nompes' => $dadosAluno['nompes'],
                ]);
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
