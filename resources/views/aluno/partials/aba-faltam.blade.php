{{--
    Aba "Faltam": disciplinas obrigatórias, eletivas e licenciaturas que faltam.
    Usado em aluno.creditos (Meus créditos) e graduacao.busca (secretaria).

    Variáveis: $dadosAcademicos, $disciplinasObrigatoriasFaltam, $disciplinasOptativasEletivasFaltam, $disciplinasLicenciaturasFaltam
--}}
<div class="tab-pane" id="tab_3">
          		<div class="mb-3">
		<div class="card-header">
			<h3 class="card-title">{{ $dadosAcademicos->codpes }} - {{ $dadosAcademicos->nompes }}</h3>
		</div>
		<div class="card-body table-responsive">
			<h4>Disciplinas que Faltam</h4>
			<table style="width: 100%;" class="table table-bordered table-striped table-hover ccg-datatable">
				<thead>
					<tr>
						<th><label>Disciplinas Obrigatórias a concluir</label></th>
					</tr>                     
					<tr>
						<th>Disciplinas</th>
					</tr>                                          
				</thead>
				<tbody>                                                     
					@foreach ($disciplinasObrigatoriasFaltam as $disciplinaObrigatoriaFalta)                  
						<tr>
							<td style="width: 100%;">{{ $disciplinaObrigatoriaFalta }} - 
								{{ Uspdev\Replicado\Graduacao::nomeDisciplina($disciplinaObrigatoriaFalta) }}</td>
						</tr>
					@endforeach
				</tbody>
			</table>
			<br />
			<table style="width: 100%;" class="table table-bordered table-striped table-hover ccg-datatable">
				<thead>
					<tr>
						<th><label>Disciplinas Licenciaturas a concluir</label></th>
					</tr>                     
					<tr>
						<th>Disciplinas</th>
					</tr>                                          
				</thead>
				<tbody>                                                     
					@foreach ($disciplinasLicenciaturasFaltam as $disciplinaLicenciaturaFalta)                  
						<tr>
							<td style="width: 100%;">{{ $disciplinaLicenciaturaFalta }} - 
								{{ Uspdev\Replicado\Graduacao::nomeDisciplina($disciplinaLicenciaturaFalta) }}</td>
						</tr>
					@endforeach
				</tbody>
			</table>																		
		</div>					
          		</div>
</div>
