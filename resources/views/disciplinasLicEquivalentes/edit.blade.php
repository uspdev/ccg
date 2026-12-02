@extends('layouts.app')

@section('title', config('app.name') . ' - Currículo ' . $curriculo['id'] . 
    ' - Disciplinas Licenciaturas Equivalentes - ' . $disciplinaLicenciatura[0]['coddis'])

@section('content_header')
<h1>Curriculo {{ $curriculo['id'] }} - Editar Disciplina Licenciatura Equivalente - {{ $disciplinaLicenciatura[0]['coddis'] }}</h1>
@stop

@section('content')

    @include('flash')

    <div class="card mb-3">
        <form role="form" method="POST" action="/disciplinasLicEquivalentes/{{ $disciplinaLicenciaturaEquivalente[0]['id'] }}">
                        
            {{ csrf_field() }}   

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
                                <div class="form-group">
                                    <label>{{ $disciplinaLicenciaturaEquivalente[0]['coddis'] }} - 
                                    {{ Uspdev\Replicado\Graduacao::nomeDisciplina($disciplinaLicenciaturaEquivalente[0]['coddis']) }}</label>
                                    <label>Equivalência</label><br />
                                    @if ($disciplinaLicenciaturaEquivalente[0]['tipeqv'] == 'OU')
                                        <input type="radio" name="tipeqv" id="tipeqv" value="E" required>&nbsp;&nbsp;E<br />
                                        <input type="radio" name="tipeqv" id="tipeqv" value="OU" checked>&nbsp;&nbsp;OU
                                    @else
                                        <input type="radio" name="tipeqv" id="tipeqv" value="E" required checked>&nbsp;&nbsp;E<br />
                                        <input type="radio" name="tipeqv" id="tipeqv" value="OU">&nbsp;&nbsp;OU
                                    @endif
                                    <input type="hidden" name="id_dis_lic" id="id_dis_lic" value="{{ $disciplinaLicenciatura[0]['id'] }}">
                                    <input type="hidden" name="coddis" id="coddis" value="{{ $disciplinaLicenciaturaEquivalente[0]['coddis'] }}">
                                </div>                                        
                            </th>
                        </tr>                                                        
                    </thead>                            
                    <tbody>                               
                    </tbody>                          
                </table>               
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-primary btn-sm">Salvar</button>
                <button type="button" class="btn btn-info btn-sm" 
                    onclick='location.href="/curriculos/{{ $curriculo->id }}";' title="Ver Currículo">
                    <span class="fas fa-eye"></span>&nbsp;&nbsp;&nbsp;Ver Currículo
                </button>                 
            </div>   
        </form>
    </div>

@stop

@section('js')
    
    <script type="text/javascript">
        $(function () {
            //Initialize Select2 Elements
            $('.select2').select2({
                theme:          'bootstrap4',
                placeholder:    "Selecione",
                allowClear:     true
            });
            
            //Datepicker
            $('.ccg-datepicker').datepicker({
                format:         "dd/mm/yyyy",
                viewMode:       "years", 
                minViewMode:    "years",
                autoclose:      true
            });
    </script>

@stop