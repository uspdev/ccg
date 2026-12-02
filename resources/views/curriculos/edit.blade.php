@extends('layouts.app')

@section('title', config('app.name') . ' - Currículos - Editar Currículo ' . $curriculo['id'])

@section('content_header')
    <h1>Editar Currículo {{ $curriculo['id'] }}</h1>
@stop

@section('content')

    @include('flash')

    <div class="card mb-3">
        <form role="form" method="POST" action="/curriculos/{{ $curriculo['id'] }}">
            {{ csrf_field() }}
            {{ method_field('patch') }}
            <div class="card-body">
                <div class="form-group">
                    <label>Curso</label>
                    <select class="form-control select2" style="width: 100%;" id="codcur" name="codcur" required>                   
                        @foreach ($cursos as $curso)
                            @if ($curso['codcur'] == $curriculo['codcur'])
                                <option value="{{ $curso['codcur'] }}" selected>{{ $curso['codcur'] }} - {{ $curso['nomcur'] }}</option>
                            @else 
                                <option value="{{ $curso['codcur'] }}">{{ $curso['codcur'] }} - {{ $curso['nomcur'] }}</option>
                            @endif
                        @endforeach
                    </select>
                </div>              
                <div class="form-group">
                    <label>Habilitação</label>
                    <select class="form-control select2" style="width: 100%;" id="codhab" name="codhab" required>
                        @foreach ($cursosHabilitacoes as $habilitacao)
                            @if ($habilitacao['codhab'] == $curriculo['codhab'] and $habilitacao['codcur'] == $curriculo['codcur'])
                                <option value="{{ $habilitacao['codhab'] }}" selected>{{ $habilitacao['codcur'] }} - {{ $habilitacao['codhab'] }} - {{ $habilitacao['nomhab'] }}</option>
                            @else 
                                <option value="{{ $habilitacao['codhab'] }}">{{ $habilitacao['codcur'] }} - {{ $habilitacao['codhab'] }} - {{ $habilitacao['nomhab'] }}</option>
                            @endif
                        @endforeach
                    </select>
                </div> 
                <div class="form-group">
                    <label for="numcredisoptelt">Nº de créditos (aula) exigidos em displinas optativas eletivas</label>
                    <input class="form-control" id="numcredisoptelt" name="numcredisoptelt" pattern="\d*" 
                        value="{{ $curriculo['numcredisoptelt'] }}" placeholder="Nº de créditos (aula) exigidos em displinas optativas eletivas" 
                        type="text" required>
                </div>
                <div class="form-group">
                    <label for="numtotcredisoptelt">Nº de créditos totais (aula + trabalho) exigidos em displinas optativas eletivas</label>
                    <input class="form-control" id="numtotcredisoptelt" name="numtotcredisoptelt" pattern="\d*" 
                        value="{{ $curriculo['numtotcredisoptelt'] }}" placeholder="Nº de créditos totais (aula + trabalho) exigidos em displinas optativas eletivas" 
                        type="text" required>
                </div>                
                <div class="form-group">
                    <label for="numcredisoptliv">Nº de créditos (aula) exigidos em displinas optativas livres</label>
                    <input class="form-control" id="numcredisoptliv" name="numcredisoptliv"  pattern="\d*" 
                        value="{{ $curriculo['numcredisoptliv'] }}" placeholder="Nº de créditos (aula) exigidos em displinas optativas livres" 
                        type="text" required>
                </div>
                <div class="form-group">
                    <label for="numtotcredisoptliv">Nº de créditos totais (aula + trabalho) exigidos em displinas optativas livres</label>
                    <input class="form-control" id="numtotcredisoptliv" name="numtotcredisoptliv"  pattern="\d*" 
                        value="{{ $curriculo['numtotcredisoptliv'] }}" placeholder="Nº de créditos totais (aula + trabalho) exigidos em displinas optativas livres" 
                        type="text" required>
                </div>                
                <div class="form-group">
                    <label for="dtainicrl">Ano de ingresso</label>
                    <div class="input-group">
                        <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-calendar-alt"></i></span></div>
                        <input id="dtainicrl" name="dtainicrl" class="form-control ccg-datepicker" 
                            value="{{ Carbon\Carbon::parse($curriculo['dtainicrl'])->format('d/m/Y') }}"
                            data-inputmask="'alias': 'dd/mm/yyyy'" data-mask="" type="text" required>
                    </div>
                </div>
                <div class="form-group">
                    <label>Observações</label>
                        <textarea id="txtobs" name="txtobs" class="form-control" rows="3" 
                            placeholder="Digite aqui">{{ $curriculo['txtobs'] }}</textarea>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary btn-sm">Salvar</button>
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
                <button type="button" class="btn btn-success btn-sm" title="Adicionar Adicionar Disciplina Licenciaturas (Faculdade de Educação)" 
                    onclick="location.href='/disciplinasLicenciaturas/create/{{ $curriculo['id'] }}';">
                    <span class="fas fa-plus"></span>&nbsp;Adicionar Disciplina Licenciaturas (Faculdade de Educação)
                </button>                 
            </div>   
        </form> 
        <div class="card-body table-responsive">                     
            @include('curriculos.partials.tabelas-disciplinas', ['tabelaClasse' => 'table table-hover table-striped ccg-datatable'])
        </div>                    
    </div>

@stop

@section('js')
    @include('partials.js-padrao')
@stop