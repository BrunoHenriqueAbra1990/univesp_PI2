








	//EXCLUIR DE DIVERSOS LUGARES
	function excluir(id, parametro, registro_id) {
		var check = confirm("Deseja realmente excluir esse Registro.?");
		if (check === true) {
			console.log(id +' '+ parametro);
			$.ajax({
				url: 'bd/excluir_registro.php',
				method: 'POST',
				data: { ID: id, parametro: parametro }, // Seus parâmetros de atualização
				success: function(response) {
				  console.log(response);
					
					if(parametro === 'excluir_anexo_upload'){
						document.getElementById("div_proc_uploads").innerHTML = "<div class='alert alert-warning' role='alert'>Aguarde, carregando registros! <img src='../img/loading.gif' style='width:50px; heigth:50px'></img></div>";
						
						var CpfCnpjPesquisar 	= document.getElementById("CpfCnpjPesquisar").value;
						$.post('processa/div_proc_uploads.php?ID='+registro_id+'&Responsavel='+CpfCnpjPesquisar, function(retorna){
							$("#div_proc_uploads").html(retorna);
						});
					}
					
				},
				error: function(xhr, status, error) {
				  console.error('Erro na atualização dos dados:', error);
				}
			});
		}
	}







