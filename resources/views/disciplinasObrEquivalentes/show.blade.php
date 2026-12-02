@extends('layouts.app')

@section('title', config('app.name') . ' - Currículo ' . $curriculo['id'] . 
    ' - Disciplinas Obrigatórias Equivalentes - ' . $disciplinasObrigatoria['coddis'])

@section('content_header')
<h1>Curriculo {{ $curriculo['id'] }} - Disciplinas Obrigatórias Equivalentes - {{ $disciplinasObrigatoria['coddis'] }}</h1>
@stop

@section('content')

    @include('flash')

    <div class="card mb-3">
        <div class="card-body">
            <table class="table">
                <tr>
                    <th>Curso</th>
                    <td>{{ $curriculo['codcur'] }} - {{ Uspdev\Replicado\Graduacao::nomeCurso($curriculo['codcur']) }}</td>
                </tr>
                <tr>
                    <th>Habilitação</td>
                    <td>{{ $curriculo['codhab'] }} - 
                        {{ Uspdev\Replicado\Graduacao::nomeHabilitacao($curriculo['codhab'], $curriculo['codcur']) }}</td>
                </tr>                                     
                <tr>
                    <th>Ano de ingresso</td>
                    <td>{{ Carbon\Carbon::parse($curriculo['dtainicrl'])->format('Y') }}</td>
                </tr>  
            </table>
            <table class="table table-bordered table-striped table-hover ccg-datatable">
                <thead>           
                    <tr>
                        <th>
                            <label>Disciplina Obrigatória - 
                            {{ $disciplinasObrigatoria['coddis'] }} - 
                            {{ Uspdev\Replicado\Graduacao::nomeDisciplina($disciplinasObrigatoria['coddis']) }}</label>    
                            &nbsp;&nbsp;&nbsp;&nbsp;
                            <button type="button" class="btn btn-success btn-sm" title="Adicionar Disciplina Obrigatória Equivalente" 
                                onclick="location.href='/disciplinasObrEquivalentes/create/{{ $disciplinasObrigatoria->id }}';">
                                <span class="fas fa-plus"></span>&nbsp;&nbsp;&nbsp;Adicionar Disciplina Obrigatória Equivalente
                            </button>                             
                        </th>
                        <th>&nbsp;</th>
                    </tr>         
                    <tr>
                        <th><label>Diciplinas Obrigatórias Equivalentes</label></th>
                        <th>&nbsp;</th>
                    </tr>                                                          
                    <tr>
                        <th>Disciplinas</th>
                        <th>Ações</th>
                    </tr>                                                     
                </thead>                            
                <tbody>                               
                    @foreach($disciplinasObrigatoriasEquivalentes as $disciplinasObrigatoriasEquivalente)
                        <tr>
                            <td>{{ $disciplinasObrigatoriasEquivalente['coddis'] }} - 
                                {{ Uspdev\Replicado\Graduacao::nomeDisciplina($disciplinasObrigatoriasEquivalente['coddis']) }}
                                &nbsp;&nbsp;<strong>{{ $disciplinasObrigatoriasEquivalente['tipeqv'] }}</strong>
                            </td>
                            <td>    
                                <form role="form" method="POST" action="/disciplinasObrEquivalentes/{{ $disciplinasObrigatoriasEquivalente->id }}">
                                    {{ csrf_field() }}
                                    {{ method_field('delete') }}                                  
                                    <button type="button" class="btn btn-primary btn-sm" title="Editar" 
                                        onclick="location.href='/disciplinasObrEquivalentes/{{ $disciplinasObrigatoriasEquivalente->id }}/edit';">
                                        <span class="fas fa-pencil-alt"></span>
                                    </button>                                    
                                    <button type="submit" class="btn btn-danger btn-sm" title="Apagar disciplina">
                                        <span class="fas fa-trash"></span>
                                    </button> 
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>                          
            </table>               
        </div>
        <div class="card-footer">
            <button type="button" class="btn btn-info btn-sm" 
                onclick='location.href="/curriculos/{{ $curriculo->id }}";' title="Ver Currículo">
                <span class="fas fa-eye"></span>&nbsp;&nbsp;&nbsp;Ver Currículo
            </button>                 
        </div>   
    </div>

@stop

@section('js')
    @include('partials.js-padrao')
@stop