@extends('layouts.app')

@section('title', config('app.name') . ' - Currículo ' . $curriculo['id'] . 
    ' - Disciplinas Licenciaturas Equivalentes - ' . $disciplinasLicenciatura['coddis'])

@section('content_header')
<h1>Curriculo {{ $curriculo['id'] }} - Adicionar Disciplinas Licenciaturas Equivalentes - {{ $disciplinasLicenciatura['coddis'] }}</h1>
@stop

@section('content')

    @include('flash')

    <div class="card mb-3">
        <form role="form" method="POST" action="/disciplinasLicEquivalentes/create/{{ $disciplinasLicenciatura['id'] }}">
                        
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
                                    <label>Adicionar Disciplina Licenciatura Equivalente - 
                                    {{ $disciplinasLicenciatura['coddis'] }} - 
                                    {{ Uspdev\Replicado\Graduacao::nomeDisciplina($disciplinasLicenciatura['coddis']) }}</label>
                                    <select class="form-control select2" style="width: 100%;" id="coddisliceqv" name="coddisliceqv" required>
                                        <option></option>                      
                                            @foreach ($disciplinas as $disciplina)
                                                <option value="{{ $disciplina['coddis'] }}">{{ $disciplina['coddis'] }} - {{ $disciplina['nomdis'] }}</option>
                                            @endforeach
                                    </select><br /><br />
                                    <label>Equivalência</label><br />
                                    <input type="radio" name="tipeqv" id="tipeqv" value="E" required>&nbsp;&nbsp;E<br />
                                    <input type="radio" name="tipeqv" id="tipeqv" value="OU">&nbsp;&nbsp;OU
                                </div>                                 
                            </th>
                        </tr>         
                        <tr>
                            <th><label>Diciplinas Licenciaturas Equivalentes</label></th>
                        </tr>                                                            
                        <tr>
                            <th>Disciplinas</th>
                        </tr>                                                     
                    </thead>                            
                    <tbody>                               
                        @foreach($disciplinasLicenciaturasEquivalentes as $disciplinasLicenciaturasEquivalente)
                            <tr>
                                <td>{{ $disciplinasLicenciaturasEquivalente['coddis'] }} - 
                                    {{ Uspdev\Replicado\Graduacao::nomeDisciplina($disciplinasLicenciaturasEquivalente['coddis']) }}
                                &nbsp;&nbsp;<strong>{{ $disciplinasLicenciaturasEquivalente['tipeqv'] }}</strong>
                            </td>
                            </tr>
                        @endforeach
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

            // DataTables
            $('.ccg-datatable').DataTable({
                language    	: {
                    url     : '//cdn.datatables.net/plug-ins/1.10.19/i18n/Portuguese-Brasil.json'
                },  
                paging      	: true,
                lengthChange	: true,
                searching   	: true,
                ordering    	: true,
                info        	: true,
                autoWidth   	: true,
                lengthMenu		: [
					[ 10, 25, 50, 100, -1 ],
					[ '10 linhas', '25 linhas', '50 linhas', '100 linhas', 'Mostar todos' ]
    			],
				pageLength  	: -1
            });
        })
    </script>

@stop