<?php
	if(!isset($_SESSION)) { session_start(); }
	$id_usuario 		= $_SESSION['id_usuario'];
	$nivel 				= $_SESSION['nivel'];
	$usuario 			= $_SESSION['nome'];
	$date_time 			= date("Y-m-d");
	$cod_empresa 		= filter_input(INPUT_GET, "cod_empresa");
	$cod_cotacao 		= filter_input(INPUT_GET, "cod_cotacao");

	include "../conectar.php"; 	
	echo "<input type='hidden' value='$cod_empresa' id='edit_id' name='edit_id' />";
	echo "<input type='hidden' value='$cod_cotacao' id='edit_id' name='edit_id' />";
	
	
	$result = "Select * from cotacao where cod_empresa = '$cod_empresa' and cod_cotacao = '$cod_cotacao' ";
	$resultado = mysqli_query($con, $result);
	if(mysqli_num_rows($resultado) > 0) {
		while ($row = mysqli_fetch_assoc($resultado)) {
			$id_cotacao   = $row['id_cotacao'];
			$codigo_produto   = $row['codigo_produto'];
			$desc_produto   = $row['desc_produto'];
			
			echo "
			<div class='col-md-12 form-row contorno_reto'>
				<label class='col-md-12'> $codigo_produto - $desc_produto</label>
			";
				$sql_obs_anexos = "Select * FROM  cotacao_anexos where fk_id_cotacao = '$id_cotacao' ";
				$query_obs_anexos = $con->query($sql_obs_anexos);
				while ($dado_obs_anexos = $query_obs_anexos->fetch_assoc()) {
					$id_cotacao_anexos	= $dado_obs_anexos['id_cotacao_anexos'];
					$descricao		= $dado_obs_anexos['descricao'];
					$responsavel	= $dado_obs_anexos['responsavel'];
					echo "
						<div class='col-md-3 col-12 form-row  '>
							$descricao
						
							<a href='../ARQUIVOS/$id_cotacao/$descricao' target='_blank'>
								<img src='../ARQUIVOS/$id_cotacao/$descricao' style='width:180px; heigth:180px'></img>
							</a>
							<b class='col-md-12' >$responsavel</b>
						</div>
					";
				}
			echo "</div>";
		}
	}
?>