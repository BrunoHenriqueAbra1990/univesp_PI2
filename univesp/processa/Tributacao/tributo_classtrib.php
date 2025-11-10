<?php
	if(!isset($_SESSION)) { session_start(); }
	$id_usuario 		= $_SESSION['id_usuario'];
	$nivel 				= $_SESSION['nivel'];
	$usuario 			= $_SESSION['nome'];
	$ano_mes			= date("Y-m");
	$date 				= date("Y-m-d");
	$date_time 			= date("Y-m-d H:i:s");
	
	include "../../links_includes/script.php"; 
	include "../../conectar.php"; 

	$sql = " Select * from tributo_cclasstrib order by cclasstrib_codigo";
	$query = $con->query($sql);
?>

<style>
	#select_fixed tr td{
		font-size:10px;
	}
</style>

<div class="col-md-12  " >cClassTrib
	<table id="select_fixed" class="display table table-striped table-bordered table-hover ">
		<thead>
			<tr>
				<th> Ações					</th>
				<th> Código 				</th>
				<th> Descrição cClassTrib	</th>
				<th> CST					</th>
				<th> Descrição CST			</th>
				<th> % IBS					</th>
				<th> % CBS					</th>
			</tr>
		</thead>

		<tbody>
			<?php
				$valor_total = 0;
				while ($dado = $query->fetch_assoc()) {
					$id =  $dado['id_tributo_cclasstrib'];
			?>
			<tr>
				<td>
					<?php
						echo "<a onclick=\"visualizarRegistro('$id', 'cst')\" title=\"Visualizar Registro\" style=\"color:blue\"  id=\"btn_visualizar_registro\"><i class=\"far fa-eye fa-1x\"></i></a> &nbsp;";
						echo "<a onclick=\"editarRegistro('$id', 'cst')\" title=\"Editar Registro\" style=\"color:green\"  id=\"btn_editar_registro\"><i class=\"far fa-edit fa-1x\"></i></a> &nbsp;";
						echo "<a onclick=\"excluir('$id', 'excluir_cst')\" title=\"Excluir Registro\" style=\"color:red\"  id=\"btn_excluir_registro\"><i class=\"fas fa-trash-alt fa-1x\"></i></a> &nbsp;";
					?>
				</td>
				<td><?php echo $dado['cclasstrib_codigo']; ?></td>
				<td><?php echo $dado['descricao_cclasstrib'];?></td>
				<td><?php echo $dado['cst_ibs_cbs'];?></td>
				<td><?php echo $dado['descricao_cst_ibs_cbs'];?></td>
				<td><?php echo $dado['percentual_reducao_ibs'];?></td>
				<td><?php echo $dado['percentual_reducao_cbs'];?></td>
			</tr>
			<?php
				}
			?>
		</tbody>
		
		<tfoot>
			<tr class="print">
				<th><select><option value=""></option></select></th>
				<th><select><option value=""></option></select></th>
				<th><select><option value=""></option></select></th>
				<th><select><option value=""></option></select></th>
				<th><select><option value=""></option></select></th>
				<th><select><option value=""></option></select></th>
				<th><select><option value=""></option></select></th>
			</tr>
		</tfoot>
	</table>
</div>


<div id="container-botoes" >
	<a onclick="cadastrarRegistro('cClassTrib')" ><button class="button_redondo button1">+</button></a>
</div>
