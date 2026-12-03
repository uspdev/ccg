@extends('layouts.app')

@section('title', config('app.name') . ' - Meus créditos')

@section('content_header')
    <h1>Meus créditos</h1>
@stop

@section('content')

    @can($gate)

    @include('flash')

    <div class="mb-3">
        <ul class="nav nav-tabs">
            <li class="nav-item"><a class="nav-link active" href="#tab_1" data-toggle="tab">Aluno</a></li>
            <li class="nav-item"><a class="nav-link" href="#tab_2" data-toggle="tab">Créditos</a></li>
            <li class="nav-item"><a class="nav-link" href="#tab_3" data-toggle="tab">Faltam</a></li>
			<li class="nav-item"><a class="nav-link" href="#tab_4" data-toggle="tab">Eletivas disponíveis</a></li>
		@can('secretaria')
			<li class="nav-item"><a class="nav-link" href="#tab_5" data-toggle="tab"><span class="far fa-fw fa-file-pdf"></span>PDF</a></li>
        @endcan
		</ul>
        <div class="tab-content border border-top-0 p-3">
            @include('aluno.partials.aba-aluno')
              
            <div class="tab-pane" id="tab_2">
          		<div class="mb-3">
            		<div class="card-header">
              			<h3 class="card-title">{{ $dadosAcademicos->codpes }} - {{ $dadosAcademicos->nompes }}</h3> 
            		</div>
            		<div class="card-body table-responsive">
						<h4>Disciplinas Concluídas</h4> 
						<table style="width: 100%;" class="table table-bordered table-striped table-hover" id="disciplinasObrigatorias">
							<thead>
								<tr>
									<th><label>Diciplinas Obrigatórias</label></th>
									<th>&nbsp;</th>
								</tr>                     
								<tr>
									<th>Disciplinas</th>
									<th>Créditos/Aula</th>
								</tr>                                          
							</thead>
							<tbody>                                                     
								@foreach ($disciplinasObrigatoriasConcluidas as $disciplinaConcluida)                  
									@if ( (!in_array($disciplinaConcluida, $disciplinasOptativasLivresConcluidas)) and 
										(!in_array($disciplinaConcluida, $disciplinasOptativasEletivasConcluidas)) )
										<tr>
											<td style="width: 70%;">{{ $disciplinaConcluida }} - 
												{{ Uspdev\Replicado\Graduacao::nomeDisciplina($disciplinaConcluida) }}</td>
											<td style="width: 30%;">{{ Uspdev\Replicado\Graduacao::creditosDisciplina($disciplinaConcluida) }}</td>
										</tr>
									@endif
								@endforeach
							</tbody>
							<tfoot>
								<tr>
									<th style="text-align: right;">Total de créditos</th>
									<th></th>
								</tr>
							</tfoot>							
						</table>
						<br />
					@can('secretaria')
						<form id="dispensas" role="form" method="post" action="/dispensas">
						{{ csrf_field() }} 
					@endcan
						<table style="width: 100%;" class="table table-bordered table-striped table-hover" id="disciplinasOptativasEletivas">
							<thead>
								<tr>
									<th><label>Disciplinas Optativas Eletivas</label></th>
									<th>&nbsp;</th>
									<th>&nbsp;</th>
								</tr>                     
								<tr>
									<th>								
								@can('secretaria')	
									Dispensa&nbsp;&nbsp;|&nbsp;&nbsp;
								@endcan	
									Disciplinas</th>
									<th>Créditos/Aula</th>
									<th>Créditos/Trabalhos</th>									
								</tr>                                          
							</thead>
							<tbody>                                                     
								@foreach ($disciplinasConcluidas as $disciplinaConcluida)                  
									@if (in_array($disciplinaConcluida['coddis'], $disciplinasOptativasEletivasConcluidas))
										<tr>
											<td style="width: 70%;" 
												id="td{{ $disciplinaConcluida['coddis'] }}">	
												@php 
													if (in_array($disciplinaConcluida['coddis'], $dispensas)) {
														$checked = 'checked';
														$creaul = 0;
														$cretrb = 0;														
													} else {
														$checked = '';
														$creaul = $disciplinaConcluida['creaul'];
														$cretrb = $disciplinaConcluida['cretrb'];														
													}	
												@endphp	
											@can('secretaria')	
												<input type="checkbox" name="coddis[]" id="input{{ $disciplinaConcluida['coddis'] }}" 
													title="Marque para dispensar o aluno desta disciplina" value="{{ $disciplinaConcluida['coddis'] }}"
													{{ $checked }}>
												&nbsp;&nbsp;
											@endcan	
												{{ $disciplinaConcluida['coddis'] }} - 
												{{ Uspdev\Replicado\Graduacao::nomeDisciplina($disciplinaConcluida['coddis']) }}</td>
											<td style="width: 15%;">{{ $creaul }}</td>
											<td style="width: 15%;">{{ $cretrb }}</td>
										</tr>
									@endif
								@endforeach
							</tbody>
							<tfoot>
								<tr>
									<th style="text-align: right;">
									@can('secretaria')
										<input type="hidden" class="form-control" id="id_crl" name="id_crl" value="{{ $curriculoAluno->id_crl }}">
										<input type="hidden" class="form-control" id="codpes" name="codpes" value="{{ $dadosAcademicos->codpes }}">
										<button type="button" class="btn btn-primary"
											onclick="document.getElementById('dispensas').submit();"
											title="Recalcular os créditos considerando as dispensas">Recalcular</button>
										&nbsp;&nbsp;
										Total de créditos
									@endcan
									</th>
									<th></th>
									<th></th>
								</tr>
							</tfoot>
						</table>
					@can('secretaria')			
						</form>
					@endcan	
						<br />
						<table style="width: 100%;" class="table table-bordered table-striped table-hover" id="disciplinasLicenciaturas">
							<thead>
								<tr>
									<th><label>Disciplinas Licenciaturas</label></th>
									<th>&nbsp;</th>
								</tr>                     
								<tr>
									<th>Disciplinas</th>
									<th>Créditos/Aula</th>
								</tr>                                          
							</thead>
							<tbody>                                                     
								@foreach ($disciplinasLicenciaturasConcluidas as $disciplinaConcluida)                  
									@if (in_array($disciplinaConcluida, $disciplinasLicenciaturasConcluidas))
										<tr>
											<td style="width: 70%;">{{ $disciplinaConcluida }} - 
												{{ Uspdev\Replicado\Graduacao::nomeDisciplina($disciplinaConcluida) }}</td>
											<td style="width: 30%;">{{ Uspdev\Replicado\Graduacao::creditosDisciplina($disciplinaConcluida) }}</td>
										</tr>
									@endif
								@endforeach
							</tbody>
							<tfoot>
								<tr>
									<th style="text-align: right;">Total de créditos</th>
									<th></th>
								</tr>
							</tfoot>
						</table>												
						<br />
						<table style="width: 100%;" class="table table-bordered table-striped table-hover" id="disciplinasOptativasLivres">
							<thead>
								<tr>
									<th><label>Disciplinas Optativas Livres</label></th>
									<th>&nbsp;</th>
									<th>&nbsp;</th>
								</tr>                     
								<tr>
									<th>Disciplinas</th>
									<th>Créditos/Aula</th>
									<th>Créditos/Trabalhos</th>									
								</tr>                                          
							</thead>
							<tbody>                                                     
								@foreach ($disciplinasConcluidas as $disciplinaConcluida)                  
									@if (in_array($disciplinaConcluida['coddis'], $disciplinasOptativasLivresConcluidas))
										@if (App\Ccg\Aluno::getConcluiuEquivalente($disciplinaConcluida['coddis'], $curriculoAluno->id_crl, 'Obrigatoria') == 0 and
											App\Ccg\Aluno::getConcluiuEquivalente($disciplinaConcluida['coddis'], $curriculoAluno->id_crl, 'Licenciatura') == 0
										)
											<tr>
												<td style="width: 70%;">{{ $disciplinaConcluida['coddis'] }} - 
													{{ Uspdev\Replicado\Graduacao::nomeDisciplina($disciplinaConcluida['coddis']) }}</td>
												<td style="width: 15%;">{{ $disciplinaConcluida['creaul'] }}</td>
												<td style="width: 15%;">{{ $disciplinaConcluida['cretrb'] }}</td>												
											</tr>
										@endif
									@endif
								@endforeach
							</tbody>
							<tfoot>
								<tr>
									<th style="text-align: right;">Total de créditos</th>
									<th></th>
									<th></th>
								</tr>
							</tfoot>
						</table>	
            		</div>					
          		</div>
            </div>
              
            @include('aluno.partials.aba-faltam')

            @include('aluno.partials.aba-eletivas')


			<div class="tab-pane" id="tab_5">
          		<div class="mb-3">
            		<div class="card-header">			
						<h3 class="card-title">{{ $dadosAcademicos->codpes }} - {{ $dadosAcademicos->nompes }}</h3>
            		</div>
            		<div class="card-body table-responsive">
						<form id="observacoes" role="form" method="POST" action="/creditos">
							{{ csrf_field() }}
							<div class="form-group">
								<label>Observações do Currículo</label>
								<textarea id="txtobscur" name="txtobscur" class="form-control" rows="3" maxlength="500" 
									placeholder="Digite aqui" disabled>{{ $curriculoAluno->txtobs }}</textarea>							
							</div>							
							<div class="form-group">
								<label>Observações do Aluno</label>
								@if (isset(App\Models\AlunosObservacoes::where(['id_crl' => $curriculoAluno->id_crl, 'codpes' => $dadosAcademicos->codpes])->first()->txtobs))	
									<textarea id="txtobs" name="txtobs" class="form-control" rows="3" 
										placeholder="Digite aqui">{{ App\Models\AlunosObservacoes::where([
												'id_crl' => $curriculoAluno->id_crl, 
												'codpes' => $dadosAcademicos->codpes
											])->first()->txtobs }}</textarea>
								@else
									<textarea id="txtobs" name="txtobs" class="form-control" rows="3" maxlength="500" 
										placeholder="Digite aqui"></textarea>
								@endif
								<input type="hidden" class="form-control" id="id_crl" name="id_crl" value="{{ $curriculoAluno->id_crl }}">
								<input type="hidden" class="form-control" id="codpes" name="codpes" value="{{ $dadosAcademicos->codpes }}">
							</div>
							<button type="button" class="btn btn-primary btn-sm"
								onclick="document.getElementById('observacoes').submit();">
								Gerar PDF <span class="far fa-fw fa-file-pdf"></span></button>
						</form>
            		</div>					
          		</div>
            </div>			

        </div>
    </div>

    @endcan

@stop

@section('js')
    @include('partials.js-padrao')
    @include('aluno.partials.js-tabelas-creditos')
@stop
