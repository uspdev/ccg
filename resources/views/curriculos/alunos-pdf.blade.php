@can('secretaria')
<html>
    <head>
        <meta charset="UTF-8">
        @include('aluno.partials.pdf-estilo')
        <style type="text/css">
            .resumo { width: 100%; border-collapse: collapse; font-size: 11px; }
            .resumo th, .resumo td { border: 1px solid #000; padding: 3px; vertical-align: top; }
            .resumo th { background-color: #eee; }
            .resumo .numero { text-align: center; }
            .resumo .concluiu { background-color: #dff0d8; }
            .nova-pagina { page-break-before: always; }
        </style>
    </head>
    <body>
        <header>
            <img src="{{ public_path('/images/logoUnd.png') }}" width="300px">
        </header>

        <main>
            <h1 align="center">Situação dos alunos do currículo</h1>
            <table width="100%">
                <tr>
                    <td width="15%">Curso:</td>
                    <td width="85%">{{ $curriculo->codcur }} - {{ Uspdev\Replicado\Graduacao::nomeCurso($curriculo->codcur) }}</td>
                </tr>
                <tr>
                    <td>Habilitação:</td>
                    <td>{{ $curriculo->codhab }} - {{ Uspdev\Replicado\Graduacao::nomeHabilitacao($curriculo->codhab, $curriculo->codcur) }}</td>
                </tr>
                <tr>
                    <td>Ano de ingresso:</td>
                    <td>{{ $curriculoAluno->dtainicrl }}</td>
                </tr>
                <tr>
                    <td>Alunos ativos:</td>
                    <td>{{ count($alunos) }}
                        ({{ collect($alunos)->where('concluiu', true)->count() }} com todas as exigências do currículo cumpridas)</td>
                </tr>
            </table>
            <br />
            <table class="resumo">
                <thead>
                    <tr>
                        <th rowspan="2">Nº USP</th>
                        <th rowspan="2">Nome</th>
                        <th rowspan="2">Obrigatórias a concluir</th>
                        <th rowspan="2">Licenciaturas a concluir</th>
                        <th colspan="2">Eletivas a concluir</th>
                        <th colspan="2">Livres a concluir</th>
                    </tr>
                    <tr>
                        <th>Créd. aula</th>
                        <th>Créd. totais</th>
                        <th>Créd. aula</th>
                        <th>Créd. totais</th>
                    </tr>
                </thead>
                <tbody>
                @forelse ($alunos as $aluno)
                    <tr @class(['concluiu' => $aluno['concluiu']])>
                        <td>{{ $aluno['dadosAcademicos']->codpes }}</td>
                        <td>{{ $aluno['dadosAcademicos']->nompes }}</td>
                        <td>{{ implode(', ', $aluno['disciplinasObrigatoriasFaltam']) ?: '-' }}</td>
                        <td>{{ implode(', ', $aluno['disciplinasLicenciaturasFaltam']) ?: '-' }}</td>
                        <td class="numero">{{ $aluno['creditosFaltam']['numcredisoptelt'] }}</td>
                        <td class="numero">{{ $aluno['creditosFaltam']['numtotcredisoptelt'] }}</td>
                        <td class="numero">{{ $aluno['creditosFaltam']['numcredisoptliv'] }}</td>
                        <td class="numero">{{ $aluno['creditosFaltam']['numtotcredisoptliv'] }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8">Nenhum aluno ativo neste currículo.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
            <p>Em destaque, os alunos com todas as exigências do currículo cumpridas.</p>
            <p>Serviço de Graduação, {{ Carbon\Carbon::parse(now())->isoFormat('D \d\e MMMM \d\e Y') }}.</p>
        </main>

        @foreach ($alunos as $aluno)
            <div class="nova-pagina">
                @include('aluno.partials.pdf-analise', $aluno)
            </div>
        @endforeach
    </body>
</html>
@endcan
