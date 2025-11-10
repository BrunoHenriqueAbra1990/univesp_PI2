<?php
    $date_time = date("Y-m-d");
    include "../conectar.php"; 

    $CpfCnpjPesquisar = $_GET['CpfCnpjPesquisar'];
    $Empresa          = $_GET['Empresa'];
    $Cotacao          = $_GET['Cotacao'];

    echo "<input type='hidden' id='CpfCnpjPesquisar' name='CpfCnpjPesquisar' value='$CpfCnpjPesquisar' />";

    $sql = "SELECT * FROM cotacao WHERE cod_empresa = '$Empresa' AND cod_cotacao = '$Cotacao' ";
    $query = $con->query($sql);
    while ($dado = $query->fetch_assoc()) {
        $id_cotacao     = $dado['id_cotacao'];
        $codigo_produto = $dado['codigo_produto'];
        $desc_produto   = $dado['desc_produto'];

        // valores default quando não existe em valores_cotacao
        $data_entrega     = "";
        $prazo_pagamento  = "";
        $marca            = "";
        $valor_unitario   = "";
        $icms             = "";
        $ipi              = "";
        $pis_cofins       = "";
        $frete            = "";
        $obs_produto      = "";
        $trib_ncm_nbs     = "";
        $trib_cclasstrib  = "";
        $porcentagem_ibs  = "";
        $porcentagem_cbs  = "";
?>
    <!-- CADA ITEM TEM SEU PRÓPRIO CONTAINER E DATA-ID -->
    <div class="form-row contorno_reto cotacao-row" data-id="<?php echo $id_cotacao; ?>">
        <div class="form-group col-md-4">
            <b>Descrição do Produto:</b>
            <input type="text" class="form-control" value="<?php echo htmlspecialchars($desc_produto); ?>" readonly style="font-size:12px">
        </div>

        <div class="form-row col-md-4">
            <div class="form-group col-md-4">
                <b>Data de Entrega:</b>
                <input type="date" class="form-control data_entrega" id="data_entrega_<?php echo $id_cotacao; ?>" value="<?php echo $data_entrega; ?>">
            </div>
            <div class="form-group col-md-4">
                <b>Prazo do Pagamento:</b>
                <input type="number" class="form-control prazo_pagamento" id="prazo_pagamento_<?php echo $id_cotacao; ?>" placeholder="( EM DIAS )" value="<?php echo $prazo_pagamento; ?>">
            </div>
            <div class="form-group col-md-4">
                <b>Marca:</b>
                <input type="text" class="form-control marca" id="marca_<?php echo $id_cotacao; ?>" value="<?php echo $marca; ?>">
            </div>
        </div>

        <div class="form-row col-md-4">
            <div class="form-group col-md-3">
                <b>Unitário:</b>
                <input class="dinheiro form-control valor_unitario" id="valor_unitario_<?php echo $id_cotacao; ?>" value="<?php echo $valor_unitario; ?>" placeholder="R$ 0,00" maxlength="12">
            </div>
            <div class="form-group col-md-3">
                <b>Icms:</b>
                <input class="dinheiro form-control icms" id="icms_<?php echo $id_cotacao; ?>" value="<?php echo $icms; ?>" placeholder="R$ 0,00" maxlength="12">
            </div>
            <div class="form-group col-md-3" style="display:none">
                <b>Ipi:</b>
                <input class="dinheiro form-control ipi" id="ipi_<?php echo $id_cotacao; ?>" value="<?php echo $ipi; ?>" placeholder="0,00 %" maxlength="12">
            </div>
            <div class="form-group col-md-3">
                <b>Pis/Cofins:</b>
                <input class="dinheiro form-control pis_cofins" id="pis_cofins_<?php echo $id_cotacao; ?>" value="<?php echo $pis_cofins; ?>" placeholder="R$ 0,00" maxlength="12">
            </div>
            <div class="form-group col-md-3">
                <b>Valor Frete:</b>
                <input class="dinheiro form-control frete" id="frete_<?php echo $id_cotacao; ?>" value="<?php echo $frete; ?>" placeholder="R$ 0,00" maxlength="12">
            </div>
        </div>

        <div class="form-row col-md-5">

<?php
        $verifica = "SELECT * FROM produtos WHERE codigo_produto = '$codigo_produto' ";
        $resultado = mysqli_query($con, $verifica);
        $rowProd = mysqli_fetch_assoc($resultado);
        if ($rowProd) {
            $unidade = $rowProd['unidade'];
            if ($unidade == 'SV') {
?>
            <div class="form-group col-md-3">
                <b>NBS:</b>
                <select class="col-md-12 form-control trib_ncm_nbs_nbs" id="trib_ncm_nbs_nbs_<?php echo $id_cotacao; ?>">
                    <option value="">-------</option>
                    <?php
                        $result_empresas = "SELECT * FROM tributo_nbs ORDER BY codigo_nbs";
                        $resultado_empresas = mysqli_query($con, $result_empresas);
                        while($row_empresas = mysqli_fetch_assoc($resultado_empresas)){ 
                    ?> 
                        <option value="<?php echo $row_empresas['codigo_nbs']; ?>">
                            <?php echo $row_empresas['codigo_nbs']; ?>
                        </option> 
                    <?php } ?>
                </select>
            </div>
			<input type="hidden" id="" name="" value="0" class="col-md-12 form-control trib_ncm_nbs_ncm" />
<?php
            } else {
?>
            <div class="form-group col-md-3">
                <b>NCM:</b>
                <select class="col-md-12 form-control trib_ncm_nbs_ncm" id="trib_ncm_nbs_ncm_<?php echo $id_cotacao; ?>">
                    <option value="">-------</option>
                    <?php
                        $result_empresas = "SELECT * FROM tributo_ncm ORDER BY codigo_ncm";
                        $resultado_empresas = mysqli_query($con, $result_empresas);
                        while($row_empresas = mysqli_fetch_assoc($resultado_empresas)){ 
                    ?> 
                        <option value="<?php echo $row_empresas['codigo_ncm']; ?>">
                            <?php echo $row_empresas['codigo_ncm']; ?>
                        </option> 
                    <?php } ?>
                </select>
            </div>
			<input type="hidden" id="" name="" value="0" class="col-md-12 form-control trib_ncm_nbs_nbs" />
<?php
            }
        }
?>

            <div class="form-group col-md-3">
                <b>cClassTrib:</b>
                <select class="col-md-12 form-control trib_cclasstrib" id="trib_cclasstrib_<?php echo $id_cotacao; ?>">
                    <option value="">-------</option>
                    <?php
                        $result_empresas = "SELECT * FROM tributo_cclasstrib ORDER BY cclasstrib_codigo";
                        $resultado_empresas = mysqli_query($con, $result_empresas);
                        while($row_empresas = mysqli_fetch_assoc($resultado_empresas)){ 
                    ?> 
                        <option value="<?php echo $row_empresas['cclasstrib_codigo']; ?>">
                            <?php echo $row_empresas['cclasstrib_codigo']; ?>
                        </option> 
                    <?php } ?>
                </select>
            </div>

            <div class="form-group col-md-2">
                <b>CST:</b>
                <select class="col-md-12 form-control trib_cst" id="trib_cst_<?php echo $id_cotacao; ?>">
                    <option value="">-------</option>
                    <?php
                        $result_empresas = "SELECT * FROM tributo_cst ORDER BY cst_ibs_cbs";
                        $resultado_empresas = mysqli_query($con, $result_empresas);
                        while($row_empresas = mysqli_fetch_assoc($resultado_empresas)){ 
                    ?> 
                        <option value="<?php echo $row_empresas['cst_ibs_cbs']; ?>">
                            <?php echo $row_empresas['cst_ibs_cbs']; ?>
                        </option> 
                    <?php } ?>
                </select>
            </div>

            <div class="form-group col-md-2">
                <b>% IBS:</b>
                <input class="dinheiro form-control cad_porc_ibs" id="cad_porc_ibs_<?php echo $id_cotacao; ?>" value="<?php echo $porcentagem_ibs; ?>" placeholder="0,00">
            </div>

            <div class="form-group col-md-2">
                <b>% CBS:</b>
                <input class="dinheiro form-control cad_porc_cbs" id="cad_porc_cbs_<?php echo $id_cotacao; ?>" value="<?php echo $porcentagem_cbs; ?>" placeholder="0,00">
            </div>
        </div>

        <div class="form-group col-md-6">
            <b>Observação:</b>
            <input type="text" class="form-control obs_produto" id="obs_produto_<?php echo $id_cotacao; ?>" value="<?php echo $obs_produto; ?>" style="font-size:12px">
        </div>

        <div class="form-row col-md-1" style="padding-top:4px">
            <button type="button" class="btn btn-warning col-md-4 btnAnexoCotacao" data-id="<?php echo $id_cotacao; ?>" onclick="uploadCotacao(this)">
                <i class='fas fa-paperclip fa-1x'></i>
            </button>
            <button type="button" class="btn btn-success col-md-8 btnSalvar" data-id="<?php echo $id_cotacao; ?>" onclick="salvarCotacao(this)">
                Salvar
            </button>
        </div>
    </div>
<?php
    } // fim while
?>

<input type="hidden" id="Empresa" value="<?php echo $Empresa; ?>">
<input type="hidden" id="Cotacao" value="<?php echo $Cotacao; ?>">

<script>
    // abre modal de upload para o item correto
    async function uploadCotacao(btn){
        const id = btn.getAttribute('data-id');
        const visualizaUploadModal = new bootstrap.Modal(document.getElementById("uploadModal"));
        visualizaUploadModal.show();
        document.getElementById("msgAlertaUploadAnexo").innerHTML = "";

        var CpfCnpjPesquisar = document.getElementById("CpfCnpjPesquisar").value;
        $.post('processa/div_proc_uploads.php?ID='+id+'&Responsavel='+CpfCnpjPesquisar, function(retorna){
            $("#div_proc_uploads").html(retorna);
        });
    }

    // delegação de evento: quando mudar o cClassTrib, carrega CST e percentuais
    $(document).on('change', '.trib_cclasstrib', function(){
        const $row = $(this).closest('.cotacao-row');
        const valor = $(this).val();
        if (!valor) return;

        const $percentual_ibs = $row.find('.cad_porc_ibs');
        const $percentual_cbs = $row.find('.cad_porc_cbs');
        const $cstSelect      = $row.find('.trib_cst');

        $.getJSON('../bd/lista_cclasstrib.php?search=', { cod_empresa: valor, ajax: 'true' }, function(j){
            var options = '';
            for (var i = 0; i < j.length; i++) {
                options += '<option value="' + j[i].cst_ibs_cbs + '">' + j[i].cst_ibs_cbs + '</option>';
            }
            $cstSelect.html(options).show();

            // item padrão
            const item = j[0];

            if (item && item.percentual_ibs != null) {
                $percentual_ibs.val(item.percentual_ibs);
            } else {
                $percentual_ibs.val('0,00');
            }

            if (item && item.percentual_cbs != null) {
                $percentual_cbs.val(item.percentual_cbs);
            } else {
                $percentual_cbs.val('0,00');
            }
        });
    });

    // salva apenas o item correspondente ao botão clicado
    function salvarCotacao(btn) {
        const $row = $(btn).closest('.cotacao-row');
        const id   = $(btn).data('id');

        var CpfCnpjPesquisar = $("#CpfCnpjPesquisar").val();
        var Empresa          = $("#Empresa").val();
        var Cotacao          = $("#Cotacao").val();

        var data_entrega     = $row.find('.data_entrega').val();
        var prazo_pagamento  = $row.find('.prazo_pagamento').val();
        var marca            = $row.find('.marca').val();
        var valor_unitario   = $row.find('.valor_unitario').val();
        var icms             = $row.find('.icms').val();
        var ipi              = $row.find('.ipi').val();
        var pis_cofins       = $row.find('.pis_cofins').val();
        var frete            = $row.find('.frete').val();
        var obs_produto      = $row.find('.obs_produto').val();
        var cad_porc_cbs     = $row.find('.cad_porc_cbs').val();
        var cad_porc_ibs     = $row.find('.cad_porc_ibs').val();
        var trib_cst     	 = $row.find('.trib_cst').val();
        var trib_cclasstrib	 = $row.find('.trib_cclasstrib').val();
        var trib_ncm_nbs_ncm = $row.find('.trib_ncm_nbs_ncm').val();
        var trib_ncm_nbs_nbs = $row.find('.trib_ncm_nbs_nbs').val();

        var parametro = "FORNECEDOR_COTACAO";

        $.ajax({
            url: 'bd/cadastrar_cotacao.php',
            method: 'POST',
            data: { 
                CpfCnpjPesquisar: CpfCnpjPesquisar, 
                Empresa:          Empresa,
                Cotacao:          Cotacao,
                data_entrega:     data_entrega,
                prazo_pagamento:  prazo_pagamento,
                marca:            marca,
                valor_unitario:   valor_unitario,
                icms:             icms,
                ipi:              ipi,
                pis_cofins:       pis_cofins,
                frete:            frete,
                obs_produto:      obs_produto,
                cad_porc_cbs:     cad_porc_cbs,
                cad_porc_ibs:     cad_porc_ibs,
                trib_cst:     	  trib_cst,
                trib_cclasstrib:  trib_cclasstrib,
                trib_ncm_nbs_ncm:  trib_ncm_nbs_ncm,
                trib_ncm_nbs_nbs:  trib_ncm_nbs_nbs,
                Id:               id,
                parametro:        parametro
            }, 
            success: function(response) {
                response = (response || '').toString().trim();
                console.log(response);
                if (parseInt(response) > 0){
                    alert('Valor cadastrado com sucesso!!!');
                } else {
                    // opcional: mostrar retorno do backend
                    // alert('Retorno: ' + response);
                }
            },
            error: function(xhr, status, error) {
                console.error('Erro na atualização dos dados:', error);
                alert('Erro ao salvar. Verifique o console.');
            }
        });
    }
</script>
