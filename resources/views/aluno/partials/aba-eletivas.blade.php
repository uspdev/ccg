{{--
    Aba "Eletivas disponíveis".
    Usado em aluno.creditos (Meus créditos) e graduacao.busca (secretaria).

    Variáveis: $dadosAcademicos, $disciplinasOptativasEletivasFaltam
--}}
<div class="tab-pane" id="tab_4">
          		<div class="mb-3">
		<div class="card-header">
			<h3 class="card-title">{{ $dadosAcademicos->codpes }} - {{ $dadosAcademicos->nompes }}</h3>
		</div>
		<div class="card-body table-responsive">
			<h4>Disciplinas Optativas Eletivas disponíveis</h4>
			<table style="width: 100%;" class="table table-bordered table-striped table-hover ccg-datatable">
				<thead>                   
					<tr>
						<th>Disciplinas</th>
						<th>Créditos/Aula</th>									
					</tr>                                          
				</thead>
				<tbody>                                                     
					@foreach ($disciplinasOptativasEletivasFaltam as $disciplinaOptativaEletivaFalta)                  
						<tr>
							<td style="width: 100%;">{{ $disciplinaOptativaEletivaFalta }} - 
								{{ Uspdev\Replicado\Graduacao::nomeDisciplina($disciplinaOptativaEletivaFalta) }}</td>
							<td>
								{{ Uspdev\Replicado\Graduacao::creditosDisciplina($disciplinaOptativaEletivaFalta) }}</td>											
						</tr>
					@endforeach
				</tbody>
			</table>																		
		</div>					
          		</div>
</div>
