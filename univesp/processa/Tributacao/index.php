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

?>
	<div class="col-md-12 form-row botoes_principais ">
		<button class="btn btn-default btn-xs col-md-3" id="" onclick="Mudarestado('listarCst')">			CST 		</button>&nbsp;
		<button class="btn btn-default btn-xs col-md-3" id="" onclick="Mudarestado('listarCclassTrib')">	cClassTrib 	</button>&nbsp;
		<button class="btn btn-default btn-xs col-md-3" id="" onclick="Mudarestado('listarNcm')">			NCM 		</button>&nbsp;
		<button class="btn btn-default btn-xs col-md-2" id="" onclick="Mudarestado('listarNbs')">			NBS 		</button>&nbsp;
	</div>

	<div class="form-row col-md-12" id="sub_sub_conteudo">
		<div class="form-group col-md-12 contorno_reto" id="listarCst" style='display: none;'> 
			<!-- /processa/Tributacao/tributo_cst.php -->
		</div>
		
		<div class="form-group col-md-12 contorno_reto" id="listarCclassTrib" style='display: none;'> 
			<!-- /processa/Tributacao/tributo_classtrib.php -->
		</div>
		
		<div class="form-group col-md-12 contorno_reto" id="listarNcm" style='display: none;'> 
			<!-- /processa/Tributacao/tributo_ncm.php -->
		</div>
		
		<div class="form-group col-md-12 contorno_reto" id="listarNbs" style='display: none;'> 
			<!-- /processa/Tributacao/tributo_nbs.php -->
		</div>
	</div>

