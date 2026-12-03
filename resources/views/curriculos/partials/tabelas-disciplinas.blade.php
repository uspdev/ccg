{{--
    Tabelas de disciplinas do currículo (obrigatórias, optativas eletivas e licenciaturas),
    com ações de equivalentes e de exclusão. Usado em curriculos.show e curriculos.edit.

    Variáveis: $disciplinasObrigatorias, $disciplinasOptativasEletivas, $disciplinasLicenciaturas
    Opcional:  $tabelaClasse (classes da tag <table>)
--}}
@php($tabelaClasse = $tabelaClasse ?? 'table table-bordered table-striped table-hover ccg-datatable')
<table class="{{ $tabelaClasse }}">
    <thead>
        <tr>
            <th><label>Diciplinas Obrigatórias</label></th>
            <th>&nbsp;</th>
        </tr>                     
        <tr>
            <th>Disciplinas</th>
            <th>Ações</th>
        </tr>                                          
    </thead>
    <tbody>                                                     
        @foreach ($disciplinasObrigatorias as $disciplinasObrigatoria)                   
            <tr>
                <td style="width: 70%;">{{ $disciplinasObrigatoria['coddis'] }} - 
                    {{ Uspdev\Replicado\Graduacao::nomeDisciplina($disciplinasObrigatoria['coddis']) }}</td>
                <td style="width: 30%;">   
                    {{-- Se existe disciplina equivalente cadastrada, mostra as equivalentes --}}
                    @if (App\Models\DisciplinasObrigatoriasEquivalente::where('id_dis_obr', $disciplinasObrigatoria->id)->get()->count() > 0)
                        <button type="button" class="btn btn-info btn-sm" title="Disciplinas Obrigatórias Equivalentes" 
                            onclick="location.href='/disciplinasObrEquivalentes/{{ $disciplinasObrigatoria->id }}';">
                            <span class="fas fa-eye"></span>
                        </button>
                    @endif
                    <button style="float: left; margin-right: 3px; margin-top: 1px;" type="button" class="btn btn-success btn-sm" 
                        title="Adicionar Disciplinas Obrigatórias Equivalentes" 
                        onclick="location.href='/disciplinasObrEquivalentes/create/{{ $disciplinasObrigatoria->id }}';">
                        <span class="fas fa-plus"></span>
                    </button>
                    {{-- Se não existe disciplina equivalente cadastrada, pode apagar --}}
                    @if (App\Models\DisciplinasObrigatoriasEquivalente::where('id_dis_obr', $disciplinasObrigatoria->id)->get()->count() == 0) 
                        <form style="float: left; margin-right: 3px;" role="form" method="POST" action="/disciplinasObrigatorias/{{ $disciplinasObrigatoria->id }}">
                            {{ csrf_field() }}
                            {{ method_field('delete') }}                                  
                            <button type="submit" class="btn btn-danger btn-sm" title="Apagar disciplina">
                                <span class="fas fa-trash"></span>
                            </button> 
                        </form>
                    {{-- Se não, exibe modal avisando --}} 
                    @else                                                                         
                        <button type="button" class="btn btn-danger btn-sm" title="Apagar disciplina" 
                            data-toggle="modal" data-target="#diciplinas{{ $disciplinasObrigatoria->id }}">
                            <span class="fas fa-trash"></span>
                        </button> 
                        {{-- Modais com as disciplinas equivalentes --}}                                
                        <div class="modal fade" id="diciplinas{{ $disciplinasObrigatoria->id }}">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header bg-danger text-white">
                                        <h4 class="modal-title">Esta Disciplina possui Equivalentes cadastradas!</h4>
                                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    </div>
                                    <div class="modal-body">
                                        <p>Disciplina Obrigatória: <strong>
                                            {{ $disciplinasObrigatoria->coddis }} - 
                                            {{ Uspdev\Replicado\Graduacao::nomeDisciplina($disciplinasObrigatoria->coddis) }}
                                        </strong></p>
                                        <p><strong>As Diciplinas abaixo serão automaticamente removidas junto com a Disciplina Obrigatória</strong></p>
                                        <p><strong>Equivalentes</strong>                                                        
                                        @foreach (App\Models\DisciplinasObrigatoriasEquivalente::where('id_dis_obr', $disciplinasObrigatoria->id)->get() as $obrigatoriaEquivalente)
                                            <br />{{ $obrigatoriaEquivalente['coddis'] }} - 
                                                {{ Uspdev\Replicado\Graduacao::nomeDisciplina($obrigatoriaEquivalente['coddis']) }}
                                        @endforeach
                                        </p>                                                                                                  
                                    </div>
                                    <form role="form" method="POST" action="/disciplinasObrigatorias/{{ $disciplinasObrigatoria->id }}">
                                        {{ csrf_field() }}
                                        {{ method_field('delete') }} 
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                                        <button type="submit" class="btn btn-danger">Apagar</button>
                                    </div>
                                    </form>
                                </div>
                            </div>
                        </div>                                
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
<br />
<table class="{{ $tabelaClasse }}">
    <thead>
        <tr>
            <th><label>Diciplinas Optativas Eletivas</label></th>
            <th>&nbsp;</th>
        </tr>                     
        <tr>
            <th>Disciplinas</th>
            <th>Ações</th>
        </tr>                                           
    </thead>
    <tbody>                                                      
        @foreach ($disciplinasOptativasEletivas as $disciplinasOptativasEletiva)                   
            <tr>
                <td style="width: 70%;">{{ $disciplinasOptativasEletiva['coddis'] }} - 
                    {{ Uspdev\Replicado\Graduacao::nomeDisciplina($disciplinasOptativasEletiva['coddis']) }}</td>
                <td style="width: 30%;">
                    <form role="form" method="POST" action="/disciplinasOptativasEletivas/{{ $disciplinasOptativasEletiva->id }}">
                    {{ csrf_field() }}
                    {{ method_field('delete') }}      
                    <button type="submit" class="btn btn-danger btn-sm" title="Apagar disciplina">
                        <span class="fas fa-trash"></span>
                    </button>     
                    </form>                                                                    
                </td>
            </tr>
        @endforeach
    </tbody>
</table>  
<br />             
<table class="{{ $tabelaClasse }}">
    <thead>
        <tr>
            <th><label>Diciplinas Licenciaturas (Faculdade de Educação)</label></th>
            <th>&nbsp;</th>
        </tr>                     
        <tr>
            <th>Disciplinas</th>
            <th>Ações</th>
        </tr>                                           
    </thead>
    <tbody>                                                   
        @foreach ($disciplinasLicenciaturas as $disciplinasLicenciatura)                   
            <tr>
                <td style="width: 70%;">{{ $disciplinasLicenciatura['coddis'] }} - 
                    {{ Uspdev\Replicado\Graduacao::nomeDisciplina($disciplinasLicenciatura['coddis']) }}</td>
                <td style="width: 30%;">   
                    {{-- Se existe disciplina equivalente cadastrada, mostra as equivalentes --}}
                    @if (App\Models\DisciplinasLicenciaturasEquivalente::where('id_dis_lic', $disciplinasLicenciatura->id)->get()->count() > 0)
                        <button type="button" class="btn btn-info btn-sm" title="Disciplinas Licenciaturas Equivalentes" 
                            onclick="location.href='/disciplinasLicEquivalentes/{{ $disciplinasLicenciatura->id }}';">
                            <span class="fas fa-eye"></span>
                        </button>
                    @endif
                    <button style="float: left; margin-right: 3px; margin-top: 1px;" type="button" class="btn btn-success btn-sm" 
                        title="Adicionar Disciplinas Licenciaturas Equivalentes" 
                        onclick="location.href='/disciplinasLicEquivalentes/create/{{ $disciplinasLicenciatura->id }}';">
                        <span class="fas fa-plus"></span>
                    </button>
                    {{-- Se não existe disciplina equivalente cadastrada, pode apagar --}}
                    @if (App\Models\DisciplinasLicenciaturasEquivalente::where('id_dis_lic', $disciplinasLicenciatura->id)->get()->count() == 0) 
                        <form style="float: left; margin-right: 3px;" role="form" method="POST" action="/disciplinasLicenciaturas/{{ $disciplinasLicenciatura->id }}">
                            {{ csrf_field() }}
                            {{ method_field('delete') }}                                  
                            <button type="submit" class="btn btn-danger btn-sm" title="Apagar disciplina">
                                <span class="fas fa-trash"></span>
                            </button> 
                        </form>
                    {{-- Se não, exibe modal avisando --}} 
                    @else                                                                         
                        <button type="button" class="btn btn-danger btn-sm" title="Apagar disciplina" 
                            data-toggle="modal" data-target="#diciplinas{{ $disciplinasLicenciatura->id }}">
                            <span class="fas fa-trash"></span>
                        </button> 
                        {{-- Modais com as disciplinas equivalentes --}}                                
                        <div class="modal fade" id="diciplinas{{ $disciplinasLicenciatura->id }}">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header bg-danger text-white">
                                        <h4 class="modal-title">Esta Disciplina possui Equivalentes cadastradas!</h4>
                                        <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
                                    </div>
                                    <div class="modal-body">
                                        <p>Disciplina Licenciatura: <strong>
                                            {{ $disciplinasLicenciatura->coddis }} - 
                                            {{ Uspdev\Replicado\Graduacao::nomeDisciplina($disciplinasLicenciatura->coddis) }}
                                        </strong></p>
                                        <p><strong>As Diciplinas abaixo serão automaticamente removidas junto com a Disciplina Licenciatura</strong></p>
                                        <p><strong>Equivalentes</strong>                                                        
                                        @foreach (App\Models\DisciplinasLicenciaturasEquivalente::where('id_dis_lic', $disciplinasLicenciatura->id)->get() as $licenciaturaEquivalente)
                                            <br />{{ $licenciaturaEquivalente['coddis'] }} - 
                                                {{ Uspdev\Replicado\Graduacao::nomeDisciplina($licenciaturaEquivalente['coddis']) }}
                                        @endforeach
                                        </p>                                                                                                  
                                    </div>
                                    <form role="form" method="POST" action="/disciplinasLicenciaturas/{{ $disciplinasLicenciatura->id }}">
                                        {{ csrf_field() }}
                                        {{ method_field('delete') }} 
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
                                        <button type="submit" class="btn btn-danger">Apagar</button>
                                    </div>
                                    </form>
                                </div>
                            </div>
                        </div>                                
                    @endif
                </td>
            </tr>
        @endforeach
    </tbody>
</table>                                   
