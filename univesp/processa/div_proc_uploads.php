<?php
	$date_time 			= date("Y-m-d");
	$ID 				= filter_input(INPUT_GET, "ID");
	$Responsavel		= filter_input(INPUT_GET, "Responsavel");

	include "../conectar.php"; 	
	echo "<input type='hidden' value='$ID' id='registro_id' name='registro_id' />";
	echo "<input type='hidden' value='$Responsavel' id='cnpj_Responsavel' name='cnpj_Responsavel' />";
?>
	
	
	<div class=" form-row col-md-12" id="conteudo_visualizar">
		<div class="form-row col-md-1"></div>
		<div class="form-row col-md-11 ">
			<label for="" class="col-md-12">Upload:</label>
			
			<input type="file" name="arquivo[]" id="upload_arquivos" multiple="multiple" class="form-control-file col-md-10 col-10" style="background-color:white">
			
			<button type="submit" name="btnSalvarUpload"  id="upload_anexos" class="btn btn-info col-md-2 col-2"  >+</button>
		</div>
	</div>
	
<?php
	echo "
	<div class='col-md-12 form-row contorno_reto'>";
		$sql_obs_anexos = "Select * FROM  cotacao_anexos where fk_id_cotacao = '$ID' and responsavel = '$Responsavel' ";
		$query_obs_anexos = $con->query($sql_obs_anexos);
		while ($dado_obs_anexos = $query_obs_anexos->fetch_assoc()) {
			$id_cotacao_anexos	= $dado_obs_anexos['id_cotacao_anexos'];
			$descricao		= $dado_obs_anexos['descricao'];
			$responsavel	= $dado_obs_anexos['responsavel'];
			echo "
				<div class='col-md-3 col-12 form-row  '>
					<a href='ARQUIVOS/$ID/$descricao' target='_blank'>
						<img src='ARQUIVOS/$ID/$descricao' style='width:180px; heigth:180px'></img>
					</a>
					<b>$responsavel</b>
			";
				
			if($Responsavel == $responsavel){
				echo "<a onclick=\"excluir('$id_cotacao_anexos', 'excluir_anexo_upload', '$ID')\" title=\"Excluir Registro\" style=\"color:red\"  id=\"btn_excluir_registro\"><i class=\"fas fa-trash-alt fa-1x\"></i></a> &nbsp;";
			}
			echo "
				</div>
			";
		}
	echo "</div>";
	
	
	
	
	
	
	