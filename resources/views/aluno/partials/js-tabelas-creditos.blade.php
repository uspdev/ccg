{{--
    DataTables das tabelas da aba "Créditos" (por id), com totalização de créditos no rodapé.
    Usado em aluno.creditos e graduacao.busca, dentro de @section('js').
--}}
<script type="text/javascript">
    $(function () {
			// Total de créditos
			$('#disciplinasObrigatorias').dataTable( {
				"footerCallback" : function(tfoot, data, start, end, display){
					var api = this.api();
					$(api.column(1).footer()).html(
						api.column(1).data().reduce(function(a, b){
							a = parseInt(a);
							b = parseInt(b);
							return a + b;
						}, 0)
					);
				},
				language    	: {
                    url     : '//cdn.datatables.net/plug-ins/1.10.19/i18n/Portuguese-Brasil.json'
                },
                lengthMenu		: [
					[ 10, 25, 50, 100, -1 ],
					[ '10 linhas', '25 linhas', '50 linhas', '100 linhas', 'Mostar todos' ]
    			],				  
				pageLength  	: -1
			});
			
			$('#disciplinasOptativasLivres').dataTable( {
				"footerCallback" : function(tfoot, data, start, end, display){
					var api = this.api();
					$(api.column(1).footer()).html(
						api.column(1).data().reduce(function(a, b){
							a = parseInt(a);
							b = parseInt(b);
							return a + b;
						}, 0)
					);
					$(api.column(2).footer()).html(
						api.column(2).data().reduce(function(a, b){
							a = parseInt(a);
							b = parseInt(b);
							return a + b;
						}, 0)
					);
				},
				language    	: {
                    url     : '//cdn.datatables.net/plug-ins/1.10.19/i18n/Portuguese-Brasil.json'
                }, 
                lengthMenu		: [
					[ 10, 25, 50, 100, -1 ],
					[ '10 linhas', '25 linhas', '50 linhas', '100 linhas', 'Mostar todos' ]
    			],				 
				pageLength  	: -1
			});			

			$('#disciplinasOptativasEletivas').dataTable( {
				"footerCallback" : function(tfoot, data, start, end, display){
					var api = this.api();
					$(api.column(1).footer()).html(
						api.column(1).data().reduce(function(a, b){
							a = parseInt(a);
							b = parseInt(b);
							return a + b;
						}, 0)
					);
					$(api.column(2).footer()).html(
						api.column(2).data().reduce(function(a, b){
							a = parseInt(a);
							b = parseInt(b);
							return a + b;
						}, 0)
					);
				},
				language    	: {
                    url     : '//cdn.datatables.net/plug-ins/1.10.19/i18n/Portuguese-Brasil.json'
                },  
                lengthMenu		: [
					[ 10, 25, 50, 100, -1 ],
					[ '10 linhas', '25 linhas', '50 linhas', '100 linhas', 'Mostar todos' ]
    			],				
				pageLength  	: -1
			});				
			
			$('#disciplinasLicenciaturas').dataTable( {
				"footerCallback" : function(tfoot, data, start, end, display){
					var api = this.api();
					$(api.column(1).footer()).html(
						api.column(1).data().reduce(function(a, b){
							a = parseInt(a);
							b = parseInt(b);
							return a + b;
						}, 0)
					);
				},
				language    	: {
                    url     : '//cdn.datatables.net/plug-ins/1.10.19/i18n/Portuguese-Brasil.json'
                }, 
				lengthMenu		: [
					[ 10, 25, 50, 100, -1 ],
					[ '10 linhas', '25 linhas', '50 linhas', '100 linhas', 'Mostar todos' ]
    			], 
				pageLength  	: -1
			});				
    });
</script>
