<?php
	include "../conectar.php";
	date_default_timezone_set('America/Sao_Paulo');
	$data_time		= date("d/m/Y H:i");
	$date_time		= date("Y-m-d H:i:s");
	$data			= date("Y-m-d");
	include "../links_includes/gravar_log.php";

	$dados = filter_input_array(INPUT_POST, FILTER_DEFAULT);


	if (empty($dados['registro_id'])) {
		$retorna = ['status' => false, 'msg' => "<div class='alert alert-danger' role='alert'>Erro: Não foi possível encontrar o registro desta venda</div>"];
	}
	else {
		$porcentagem	= '%';
		$registro_id	= $dados['registro_id'];
		$cnpj_Responsavel	= $dados['cnpj_Responsavel'];

		$diretorio1 = '../ARQUIVOS/'.$registro_id.'/';
		
		if (!file_exists($diretorio1)) {
		  mkdir($diretorio1, 0777, true);
		}
		
		// ANEXOS MÚLTIPLOS DE ARQUIVOS
		$arquivo = $_FILES['arquivo'];
		
		for ($cont = 0; $cont < count($arquivo['name']); $cont++) {
			$arquivo_name = $arquivo['name'][$cont];
			$arquivo_temp = $arquivo['tmp_name'][$cont];
			
			$arquivo_novo = str_replace($porcentagem, '', $arquivo_name); // Remova o caractere '%' do nome do arquivo
			
			$destino = "../ARQUIVOS/" .$registro_id. "/" . $arquivo_novo;
			
			if (move_uploaded_file($arquivo_temp, $destino)) {
				//$_SESSION['msg'] = "<p style='color:green;'>Upload realizado com sucesso</p>";
			} else {
				//$_SESSION['msg'] = "<p style='color:red;'>Erro ao realizar upload</p>";
			}
			
			if(!empty($arquivo_novo)){
				$result_registros = "INSERT INTO cotacao_anexos 
					( fk_id_cotacao, descricao, responsavel, data_hora, cod_empresa, cod_cotacao ) 
				VALUES ( '$registro_id', '$arquivo_novo', '$cnpj_Responsavel', '$date_time', '', '' )";
				$resultado_registros = mysqli_query($con, $result_registros);
				logMsgBD( "$cnpj_Responsavel $result_registros", 'info' );
				$anexoInserido = mysqli_insert_id($con);
				
				$registro =  mysqli_error($con);
				if(!empty($registro)){
					$pagina = "bd/upload_anexo.php - Upload de Anexos";
					include_once "../../../../Email/email_erros.php";
					
					$retorna = ['status' => false, 'msg' => "<div class='alert alert-danger' role='alert'><b>Erro: Não foi possível realizar o Upload!</b></div>"];
				}else{
					logMsg( "$cnpj_Responsavel Anexou o ARQUIVO: $arquivo_novo, no registro ID: $anexoInserido, em $data_time. ", 'info' );
					
					$retorna = ['status' => true, 'msg' => "<div class='alert alert-success' role='alert'><b>Upload realizado com sucesso!</b></div>"];
				}
			}
		}
	}
	echo json_encode($retorna);
