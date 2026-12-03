{{--
    Aba "Aluno": dados acadêmicos, foto (wsfoto) e currículo do aluno.
    Usado em aluno.creditos (Meus créditos) e graduacao.busca (secretaria).

    Variáveis: $dadosAcademicos, $curriculoAluno, $numcredisoptelt, $numcredisoptliv, $numtotcredisoptelt, $numtotcredisoptliv
--}}
<div class="tab-pane active" id="tab_1">
          		<div class="mb-3">
		<div class="card-header">
						
						@if( config('ccg.wsFoto') === true  )
            <img style="width: 100px; margin-bottom: 10px;" class="img-thumbnail rounded-circle" 
                src="data: image/jpeg; base64, {{ Uspdev\Wsfoto::obter($dadosAcademicos->codpes) }}" alt="{{ $dadosAcademicos->nompes }}" />
  			@endif
  			
  			<h3 class="card-title">{{ $dadosAcademicos->codpes }} - {{ $dadosAcademicos->nompes }}</h3>
		</div>
		<div class="card-body table-responsive p-0">
			@if (count($dadosAcademicos->habilitacoes ?? []) > 1)
				{{-- Dupla titulação: escolha da habilitação a analisar --}}
				<div class="alert alert-info m-2">
					<strong>Dupla titulação:</strong> o aluno tem {{ count($dadosAcademicos->habilitacoes) }} habilitações ativas. Analisando:
					<div class="btn-group btn-group-sm ml-2" role="group">
						@foreach ($dadosAcademicos->habilitacoes as $habilitacao)
							@php
								$selecionada = $habilitacao['codcur'] == $dadosAcademicos->codcur && $habilitacao['codhab'] == $dadosAcademicos->codhab;
								$base = ($gate ?? null) == 'alunos' ? url('creditos') : url('creditos/'.$dadosAcademicos->codpes);
							@endphp
							<a href="{{ $base }}?codcur={{ $habilitacao['codcur'] }}&codhab={{ $habilitacao['codhab'] }}"
								class="btn {{ $selecionada ? 'btn-primary' : 'btn-outline-primary' }}"
								title="{{ $habilitacao['curriculo'] ? 'Currículo cadastrado' : 'Sem currículo cadastrado no CCG para esta habilitação e ano de ingresso' }}">
								{{ $habilitacao['codhab'] }} - {{ $habilitacao['nomhab'] }}
								@unless ($habilitacao['curriculo'])
									<span class="fas fa-exclamation-triangle"></span>
								@endunless
							</a>
						@endforeach
					</div>
				</div>
			@endif
  			<table class="table table-hover" style="width: 50%;">
    			<tr>
      				<th>Curso</th>
      				<td>{{ $dadosAcademicos->codcur }} - {{ $dadosAcademicos->nomcur }}</td>
    			</tr>
    			<tr>
      				<th>Habilitação</td>
      				<td>{{ $dadosAcademicos->codhab }} - {{ $dadosAcademicos->nomhab }}</td>
    			</tr>
    			<tr>
      				<th>Ano de ingresso</td>
      				<td>{{ Carbon\Carbon::parse($dadosAcademicos->dtainivin)->format('Y') }}</td>
    			</tr>
    			<tr>
      				<th>Programa</td>
      				<td>{{ $dadosAcademicos->codpgm }}</td>
    			</tr>
    			@if (isset($curriculoAluno->id_crl))
							<tr>
      				<th colspan="2">
									<table class="table table-hover table-striped">
										<thead>
											<tr>
												<th style="border-bottom: 1px solid #000;">&nbsp;</th>
												<th style="border-bottom: 1px solid #000;">Necessários</th>
												<th style="border-bottom: 1px solid #000; border-right: 1px solid #000;">Cursados</th>
												<th style="border-bottom: 1px solid #000;">A concluir</th>												
											</tr>
										</thead>
										<tbody>
											<tr>
												<td>Créditos-aula em eletivas</td>
												<td>{{ $curriculoAluno->numcredisoptelt }}</td>
												<td style="border-right: 1px solid #000;">{{ $numcredisoptelt }}</td>
												<td>{{ (($curriculoAluno->numcredisoptelt - $numcredisoptelt) < 0) ? 0 : $curriculoAluno->numcredisoptelt - $numcredisoptelt }}</td>
											</tr>	
											<tr>
												<td>Créditos totais em eletivas</td>
												<td>{{ $curriculoAluno->numtotcredisoptelt }}</td>
												<td style="border-right: 1px solid #000;">{{ $numtotcredisoptelt }}</td>
												<td>{{ (($curriculoAluno->numtotcredisoptelt - $numtotcredisoptelt) < 0) ? 0 : $curriculoAluno->numtotcredisoptelt - $numtotcredisoptelt }}</td>
											</tr>											
											<tr>
												<td>Créditos-aula em livres</td>
												<td>{{ $curriculoAluno->numcredisoptliv }}</td>
												<td style="border-right: 1px solid #000;">{{ $numcredisoptliv }}</td>
												<td>{{ (($curriculoAluno->numcredisoptliv - $numcredisoptliv) < 0) ? 0 : $curriculoAluno->numcredisoptliv - $numcredisoptliv }}</td>
											</tr>
											<tr>
												<td>Créditos totais em livres</td>
												<td>{{ $curriculoAluno->numtotcredisoptliv }}</td>
												<td style="border-right: 1px solid #000;">{{ $numtotcredisoptliv }}</td>
												<td>{{ (($curriculoAluno->numtotcredisoptliv - $numtotcredisoptliv) < 0) ? 0 : $curriculoAluno->numtotcredisoptliv - $numtotcredisoptliv }}</td>
											</tr>																																													
										</tbody>
									</table>
								</td>
    			</tr>
							@endif															
  			</table>
		</div>
          		</div>
</div>
