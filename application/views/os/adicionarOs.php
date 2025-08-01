<link rel="stylesheet" href="<?php echo base_url(); ?>assets/js/jquery-ui/css/smoothness/jquery-ui-1.9.2.custom.css" />
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery-ui/js/jquery-ui-1.9.2.custom.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/js/jquery.validate.js"></script>

<link rel="stylesheet" href="<?php echo base_url() ?>assets/trumbowyg/ui/trumbowyg.css">
<script type="text/javascript" src="<?php echo base_url() ?>assets/trumbowyg/trumbowyg.js"></script>
<script type="text/javascript" src="<?php echo base_url() ?>assets/trumbowyg/langs/pt_br.js"></script>

<link rel="stylesheet" href="<?php echo base_url(); ?>assets/css/custom.css" />

<div class="row-fluid" style="margin-top:0">
    <div class="span12">
        <div class="widget-box">
            <div class="widget-title">
                <h5>Cadastro de OS</h5>
            </div>
            <div class="widget-content nopadding tab-content">
                <div class="span12" id="divProdutosServicos" style=" margin-left: 0">

                    <ul class="nav nav-tabs">
                        <li class="active" id="tabDetalhes"><a href="#tab1" data-toggle="tab">Detalhes da OS</a></li>
                    </ul>
                    <div class="tab-content">
                        <div class="tab-pane active" id="tab1">
                            <div class="span12" id="divCadastrarOs">
                                <?php if ($custom_error == true) { ?>
                                    <div class="span12 alert alert-danger" id="divInfo" style="padding: 1%;">Dados incompletos, verifique os campos com asterisco ou se selecionou corretamente cliente, responsável e garantia.<br />Ou se tem um cliente e um termo de garantia cadastrado.</div>
                                <?php } ?>
                                <form action="<?php echo current_url(); ?>" method="post" id="formOs">
                                    <div class="span12" style="padding: 1%">
                                        
                                        <div class="span6">
                                            <label for="cliente">Cliente<span class="required">*</span></label>
                                            <input id="cliente" class="span12" type="text" name="cliente" value="" placeholder="Pesquise e selecione o cliente"/>
                                            <input id="clientes_id" class="span12" type="hidden" name="clientes_id" value="" />
                                        </div>
                                        <div class="span6">
                                            <label for="tecnico">Técnico / Responsável<span class="required">*</span></label>
                                            <input id="tecnico" class="span12" type="text" name="tecnico" value="<?= $this->session->userdata('nome_admin'); ?>" placeholder="Pesquise e selecione o técnico"/>
                                            <input id="usuarios_id" class="span12" type="hidden" name="usuarios_id" value="<?= $this->session->userdata('id_admin'); ?>" />
                                        </div>
                                    </div>
                                    
                                    <div class="span12" style="padding: 1%; margin-left: 0">
                                        <div class="span4">
                                            <label for="marca">Marca</label>
                                            <input id="marca" class="span12" type="text" name="marca" value="" />
                                        </div>
                                        <div class="span4">
                                            <label for="modelo">Modelo</label>
                                            <input id="modelo" class="span12" type="text" name="modelo" value="" />
                                        </div>
                                        <div class="span4">
                                            <label for="imei">Serial/IMEI</label>
                                            <input id="imei" class="span12" type="text" name="imei" value="" />
                                        </div>
                                    </div>
                                    <div class="span12" style="padding: 1%; margin-left: 0">
                                        <div class="span3">
                                            <label for="status">Status<span class="required">*</span></label>
                                            <select class="span12" name="status" id="status">
                                                <option value="Orçamento">Orçamento</option>
                                                <option value="Aberto">Aberto</option>
                                                <option value="Em Andamento">Em Andamento</option>
                                                <option value="Finalizado">Finalizado</option>
                                                <option value="Cancelado">Cancelado</option>
                                                <option value="Aguardando Peças">Aguardando Peças</option>
                                                <option value="Aprovado">Aprovado</option>
                                            </select>
                                        </div>
                                        <div class="span3">
                                            <label for="dataInicial">Data Inicial<span class="required">*</span></label>
                                            <input id="dataInicial" autocomplete="off" class="span12 datepicker" type="text" name="dataInicial" value="<?php echo date('d/m/Y'); ?>" />
                                        </div>
                                        <div class="span3">
                                            <label for="dataFinal">Data Final<span class="required">*</span></label>
                                            <input id="dataFinal" autocomplete="off" class="span12 datepicker" type="text" name="dataFinal" value="<?php echo date('d/m/Y', strtotime('+7 days')); ?>" />
                                        </div>
                                        <div class="span3">
                                            <label for="garantia">Garantia (dias)</label>
                                            <input id="garantia" type="number" placeholder="Status s/g inserir nº/0" min="0" max="9999" class="span12" name="garantia" value="0" /> <?php echo form_error('garantia'); ?>
                                            <label for="termoGarantia">Termo Garantia</label>
                                            <input id="termoGarantia" class="span12" type="text" name="termoGarantia" value="" placeholder="Pesquise e selecione o termo"/>
                                            <input id="garantias_id" class="span12" type="hidden" name="garantias_id" value="" />
                                        </div>
                                    </div>
                                    <div class="span12" style="padding: 1%; margin-left: 0;">
                                        <div class="span12" style="margin-left: 0; margin-bottom: 10px;">
                                            <label for="categoria">Categoria do Equipamento<span class="required">*</span></label>
                                            <select class="span12" name="categoria" id="categoria">
                                                <option value="">-- Selecione uma categoria --</option>
                                                <?php foreach ($categorias as $cat) : ?>
                                                    <option value="<?php echo $cat; ?>"><?php echo $cat; ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>

                                    <div id="checklistContainer" class="span12" style="padding: 1%; margin-left: 0; display: none;">
                                        <div class="widget-box">
                                            <div class="widget-title"><h5>Checklist de Entrada</h5></div>
                                            <div class="widget-content" id="checklistItems">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="span6" style="padding: 1%; margin-left: 0">
                                        <label for="descricaoProduto"><h4>Descrição Produto/Serviço</h4></label>
                                        <textarea class="span12 editor" name="descricaoProduto" id="descricaoProduto" cols="30" rows="5"></textarea>
                                    </div>
                                    <div class="span6" style="padding: 1%; margin-left: 0">
                                        <label for="defeito"><h4>Defeito</h4></label>
                                        <textarea class="span12 editor" name="defeito" id="defeito" cols="30" rows="5"></textarea>
                                    </div>
                                    <div class="span6" style="padding: 1%; margin-left: 0">
                                        <label for="observacoes"><h4>Observações</h4></label>
                                        <textarea class="span12 editor" name="observacoes" id="observacoes" cols="30" rows="5"></textarea>
                                    </div>
                                    <div class="span6" style="padding: 1%; margin-left: 0">
                                        <label for="laudoTecnico"><h4>Laudo Técnico</h4></label>
                                        <textarea class="span12 editor" name="laudoTecnico" id="laudoTecnico" cols="30" rows="5"></textarea>
                                    </div>
                                    <div class="span12" style="padding: 1%; margin-left: 0">
                                        <div class="span6 offset3" style="display:flex">
                                            <button class="button btn btn-success" id="btnContinuar"><span class="button__icon"><i class='bx bx-chevrons-right'></i></span><span class="button__text2">Continuar</span></button>
                                            <a href="<?php echo base_url() ?>index.php/os" class="button btn btn-mini btn-warning" style="max-width: 160px"><span class="button__icon"><i class="bx bx-undo"></i></span><span class="button__text2">Voltar</span></a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
$(document).ready(function() {
    $("#cliente").autocomplete({
        source: "<?php echo base_url(); ?>index.php/os/autoCompleteCliente",
        minLength: 1,
        select: function(event, ui) {
            $("#clientes_id").val(ui.item.id);
        },
        change: function (event, ui) {
            if(!ui.item){
                $("#clientes_id").val("");
            }
        }
    });
    $("#tecnico").autocomplete({
        source: "<?php echo base_url(); ?>index.php/os/autoCompleteUsuario",
        minLength: 1,
        select: function(event, ui) {
            $("#usuarios_id").val(ui.item.id);
        }
    });
    $("#termoGarantia").autocomplete({
        source: "<?php echo base_url(); ?>index.php/os/autoCompleteTermoGarantia",
        minLength: 1,
        select: function(event, ui) {
            $("#garantias_id").val(ui.item.id);
        }
    });

    $("#formOs").validate({
        ignore: [], // Adicionado para validar campos ocultos
        rules: {
            cliente: { required: true },
            clientes_id: { required: true },
            tecnico: { required: true },
            usuarios_id: { required: true },
            dataInicial: { required: true },
            dataFinal: { required: true },
            categoria: { required: true }
        },
        messages: {
            cliente: { required: 'Campo Requerido.' },
            clientes_id: { required: 'Por favor, selecione um cliente da lista.' },
            tecnico: { required: 'Campo Requerido.' },
            usuarios_id: { required: 'Por favor, selecione um técnico da lista.' },
            dataInicial: { required: 'Campo Requerido.' },
            dataFinal: { required: 'Campo Requerido.' },
            categoria: { required: 'Por favor, selecione uma categoria.'}
        },
        errorClass: "help-inline",
        errorElement: "span",
        highlight: function(element, errorClass, validClass) {
            $(element).parents('.control-group').addClass('error');
        },
        unhighlight: function(element, errorClass, validClass) {
            $(element).parents('.control-group').removeClass('error');
            $(element).parents('.control-group').addClass('success');
        }
    });
    $(".datepicker").datepicker({
        dateFormat: 'dd/mm/yy'
    });
    $('.editor').trumbowyg({
        lang: 'pt_br',
        semantic: { 'strikethrough': 's', }
    });

    $('#categoria').on('change', function() {
        const categoria = $(this).val();
        const checklistContainer = $('#checklistContainer');
        const checklistItems = $('#checklistItems');

        if (categoria) {
            checklistContainer.slideDown();
            checklistItems.html('<p class="text-center">Carregando...</p>');

            $.ajax({
                url: '<?php echo base_url(); ?>index.php/os/getChecklistByCategoria',
                type: 'GET',
                data: { categoria: categoria },
                dataType: 'json',
                success: function(data) {
                    checklistItems.empty(); 
                    if (data.length > 0) {
                        let rowHtml = '<div class="row-fluid">';
                        let count = 0;
                        $.each(data, function(index, item) {
                            if (count > 0 && count % 4 === 0) {
                                rowHtml += '</div><div class="row-fluid" style="margin-top: 10px;">';
                            }
                            
                            let optionsHtml = '';
                            const options = item.opcoes.split(',');
                            $.each(options, function(i, opt) {
                                optionsHtml += `<option value="${opt.trim()}">${opt.trim()}</option>`;
                            });

                            rowHtml += `
                                <div class="span3">
                                    <label for="checklist_${item.id}">${item.nome_item}</label>
                                    <select name="checklist[${item.id}]" id="checklist_${item.id}" class="span12">
                                        ${optionsHtml}
                                    </select>
                                </div>
                            `;
                            count++;
                        });
                        rowHtml += '</div>';
                        checklistItems.html(rowHtml);
                    } else {
                        checklistItems.html('<p class="text-center">Nenhum item de checklist encontrado para esta categoria.</p>');
                    }
                },
                error: function() {
                    checklistItems.html('<p class="text-center" style="color: red;">Erro ao carregar o checklist.</p>');
                }
            });

        } else {
            checklistContainer.slideUp();
            checklistItems.html('');
        }
    });
});
</script>