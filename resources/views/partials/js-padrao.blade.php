{{--
    Inicialização padrão dos componentes JS das telas do ccg:
    Select2 (.select2), seletor de ano (.ccg-datepicker) e DataTables (.ccg-datatable).
    Usar dentro de @section('js'): @include('partials.js-padrao')

    As classes ccg-* evitam a auto-inicialização feita pelo script.js do laravel-usp-theme
    (que trata .datatable e .datepicker com outras opções).
--}}
<script type="text/javascript">
    $(function () {
        // Select2
        $('.select2').select2({
            theme:          'bootstrap4',
            placeholder:    "Selecione",
            allowClear:     true
        });

        // Seletor de ano
        $('.ccg-datepicker').datepicker({
            format:         "dd/mm/yyyy",
            viewMode:       "years",
            minViewMode:    "years",
            autoclose:      true
        });

        // DataTables
        $('.ccg-datatable').DataTable({
            language: {
                url: '//cdn.datatables.net/plug-ins/1.10.19/i18n/Portuguese-Brasil.json'
            },
            paging:         true,
            lengthChange:   true,
            searching:      true,
            ordering:       true,
            info:           true,
            autoWidth:      true,
            lengthMenu: [
                [ 10, 25, 50, 100, -1 ],
                [ '10 linhas', '25 linhas', '50 linhas', '100 linhas', 'Mostrar todos' ]
            ],
            pageLength:     -1
        });
    });
</script>
