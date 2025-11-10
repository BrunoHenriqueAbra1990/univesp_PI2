<?php 
	include_once "../conectar.php";

if(isset($_REQUEST['cod_empresa'])){
	$cod_empresa = $_REQUEST['cod_empresa'];
	
	$result_sub_cat = "SELECT cst_ibs_cbs, percentual_reducao_ibs, percentual_reducao_cbs 
		FROM tributo_cclasstrib WHERE cclasstrib_codigo = '$cod_empresa' ";
	$resultado_sub_cat = mysqli_query($con, $result_sub_cat);
	if(mysqli_num_rows($resultado_sub_cat) > 0) {
		while ($row_sub_cat = mysqli_fetch_assoc($resultado_sub_cat) ) {
			$sub_categorias_post[] = array(
				'cst_ibs_cbs'	=> $row_sub_cat['cst_ibs_cbs'],
				'percentual_ibs'	=> number_format( $row_sub_cat['percentual_reducao_ibs'], 2, ',', ''),
				'percentual_cbs'	=> number_format( $row_sub_cat['percentual_reducao_cbs'], 2, ',', ''),
			);
		}
	}
	else {
		$sub_categorias_post[] = array(
			'cst_ibs_cbs'   => '',
			'percentual_ibs'   	=> '0',
			'percentual_cbs'   	=> '0',
		);
	}
	echo(json_encode($sub_categorias_post));
}