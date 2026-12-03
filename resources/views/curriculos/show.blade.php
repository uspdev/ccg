@extends('layouts.app')

@section('title', config('app.name') . ' - Currículo ' . $curriculo['id'])

@section('content_header')
<h1>Currículo {{ $curriculo['id'] }}</h1>
@stop

@section('content')

    @include('flash')
    
    <div class="mb-3">
        <ul class="nav nav-tabs">
            <li class="nav-item">
                <a class="nav-link active" href="#tab_1" data-toggle="tab">Currículo</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#tab_2" data-toggle="tab" onclick="location.href='/curriculos/{{ $curriculo['id'] }}/alunos';">Alunos</a>
            </li>
        </ul>
        <div class="tab-content border border-top-0 p-3">
            <div class="tab-pane active" id="tab_1">
                <div class="mb-3">
                    <div class="card-body table-responsive p-0">
                        <table class="table">
                            <tr>
                                <th style="width: 30%;">Curso</th>
                                <td style="width: 70%;">{{ $curriculo['codcur'] }} - {{ Uspdev\Replicado\Graduacao::nomeCurso($curriculo['codcur']) }}</td>
                            </tr>
                            <tr>
                                <th>Habilitação</td>
                                <td>{{ $curriculo['codhab'] }} - 
                                    {{ Uspdev\Replicado\Graduacao::nomeHabilitacao($curriculo['codhab'], $curriculo['codcur']) }}</td>
                            </tr>
                            <tr>
                                <th>Nº de créditos (aula) exigidos em displinas optativas eletivas</td>
                                <td>{{ $curriculo['numcredisoptelt'] }}</td>
                            </tr>
                            <tr>
                                <th>Nº de créditos totais (aula + trabalho) exigidos em displinas optativas eletivas</td>
                                <td>{{ $curriculo['numtotcredisoptelt'] }}</td>
                            </tr>                            
                            <tr>
                                <th>Nº de créditos (aula) exigidos em displinas optativas livres</td>
                                <td>{{ $curriculo['numcredisoptliv'] }}</td>
                            </tr>  
                            <tr>
                                <th>Nº de créditos totais (aula + trabalho) exigidos em displinas optativas livres</td>
                                <td>{{ $curriculo['numtotcredisoptliv'] }}</td>
                            </tr>                                                                     
                            <tr>
                                <th>Ano de ingresso</td>
                                <td>{{ Carbon\Carbon::parse($curriculo['dtainicrl'])->format('Y') }}</td>
                            </tr>
                            <tr>
                                <th>Observações</td>
                                <td>{!! nl2br(e($curriculo['txtobs'])) !!}</td>
                            </tr>                              
                        </table>            
                        <div class="card-body table-responsive">
                            <button type="button" class="btn btn-primary btn-sm" title="Editar" 
                                onclick="location.href='/curriculos/{{ $curriculo['id'] }}/edit';">
                                <span class="fas fa-pencil-alt"></span>&nbsp;&nbsp;&nbsp;Editar Currículo
                            </button>
                            <button type="button" class="btn btn-success btn-sm" title="Grade Curricular atual (Jupiter)"
                                onclick="location.href='/curriculos/{{ $curriculo['id'] }}/gradeCurricularJupiter';">
                                <span class="fas fa-plus"></span>&nbsp;Grade Curricular (Jupiter)
                            </button>
                            <button type="button" class="btn btn-success btn-sm" title="Adicionar Disciplina Obrigatória" 
                                onclick="location.href='/disciplinasObrigatorias/create/{{ $curriculo['id'] }}';">
                                <span class="fas fa-plus"></span>&nbsp;Adicionar Disciplina Obrigatória
                            </button>  
                            <button type="button" class="btn btn-success btn-sm" title="Adicionar Disciplina Optativa Eletiva" 
                                onclick="location.href='/disciplinasOptativasEletivas/create/{{ $curriculo['id'] }}';">
                                <span class="fas fa-plus"></span>&nbsp;Adicionar Disciplina Optativa Eletiva
                            </button>  
                            <button type="button" class="btn btn-success btn-sm" title="Adicionar Disciplina Licenciaturas (Faculdade de Educação)" 
                                onclick="location.href='/disciplinasLicenciaturas/create/{{ $curriculo['id'] }}';">
                                <span class="fas fa-plus"></span>&nbsp;Adicionar Disciplina Licenciaturas (Faculdade de Educação)
                            </button>
                        </div>              
                        @include('curriculos.partials.tabelas-disciplinas')
                    </div>
                </div>
            </div>
            <div class="tab-pane" id="tab_2">
          		<div class="mb-3">
                    <table class="table">
                        <tr>
                            <th style="width: 30%;">Curso</th>
                            <td style="width: 70%;">{{ $curriculo['codcur'] }} - {{ Uspdev\Replicado\Graduacao::nomeCurso($curriculo['codcur']) }}</td>
                        </tr>
                        <tr>
                            <th>Habilitação</td>
                            <td>{{ $curriculo['codhab'] }} - 
                                {{ Uspdev\Replicado\Graduacao::nomeHabilitacao($curriculo['codhab'], $curriculo['codcur']) }}</td>
                        </tr>
                        <tr>
                            <th>Nº de créditos (aula) exigidos em displinas optativas eletivas</td>
                            <td>{{ $curriculo['numcredisoptelt'] }}</td>
                        </tr>
                        <tr>
                            <th>Nº de créditos (aula) exigidos em displinas optativas livres</td>
                            <td>{{ $curriculo['numcredisoptliv'] }}</td>
                        </tr>                                         
                        <tr>
                            <th>Ano de ingresso</td>
                            <td>{{ Carbon\Carbon::parse($curriculo['dtainicrl'])->format('Y') }}</td>
                        </tr> 
                    </table>
                    @if (! empty($alunosCurriculo))
                        <div class="mb-3">
                            <a href="{{ route('curriculos.alunos.pdf', $curriculo['id']) }}" class="btn btn-primary"
                                title="Gera um PDF com a tabela-resumo e a análise de cada aluno; pode demorar alguns minutos">
                                <span class="fas fa-file-pdf"></span>&nbsp;PDF com a situação de todos os alunos
                            </a>
                        </div>
                    @endif
                    <br />
                    <table class="table table-bordered table-striped table-hover ccg-datatable" style="width: 100%;">
                        <thead>                  
                            <tr>
                                <th style="width: 70%;">Nome</th>
                                <th style="width: 30%;">Ações</th>
                            </tr>                                          
                        </thead>
                        <tbody>                         
                        @isset ($alunosCurriculo)
                            @foreach ($alunosCurriculo as $aluno)
                            <tr>
                                <td>{{ $aluno['nompes'] }}</td>
                                <td>
                                    <button type="button" class="btn btn-success btn-sm" title="Analisar Currículo"
                                        onclick="location.href='/creditos/{{ $aluno['codpes'] }}?codcur={{ $curriculo['codcur'] }}&codhab={{ $curriculo['codhab'] }}';">
                                        <span class="fas fa-check"></span>
                                    </button>                                
                                </td>
                            </tr> 
                            @endforeach
                        @endisset
                        </tbody>
                    </table>
          		</div>
            </div>
        </div>
    </div>

@stop

@section('js')
    @include('partials.js-padrao')

    <script type="text/javascript">
        @if (substr(request()->path(), -6, 6) == 'alunos')
            /* Active tab-pane */ 
            $(document).ready(function(){
                activaTab('tab_2');
            });
        @else
            $(document).ready(function(){
                activaTab('tab_1');
            });
        @endif

        function activaTab(tab){
            $('.nav-tabs a[href="#' + tab + '"]').tab('show');
        };

    </script>

@stop