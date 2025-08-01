<link rel="stylesheet" href="<?= base_url(); ?>assets/js/jquery-ui/css/smoothness/jquery-ui-1.9.2.custom.css" />
<script type="text/javascript" src="<?= base_url(); ?>assets/js/jquery-ui/js/jquery-ui-1.9.2.custom.js"></script>
<script src="https://suporteloja.shop/assets/js/maskmoney.js"></script>
<script src="https://suporteloja.shop/assets/js/sweetalert2.all.min.js"></script>

<style>
    .total-section { border-top: 1px solid #ddd; padding-top: 15px; margin-top: 15px; }
    #lista_pagamentos .pagamento-item { display: flex; justify-content: space-between; align-items: center; padding: 5px; border-bottom: 1px solid #eee; }
    .resumo-venda span { font-weight: bold; }

    /* Estilo para garantir o alinhamento da linha do cliente */
    .linha-alinhada {
        display: flex;
        align-items: center;
    }
    .linha-alinhada .controls {
        display: flex;
        align-items: center;
        gap: 5px; /* Espaço entre o input e o botão */
    }
    .linha-alinhada .controls > * {
        margin-bottom: 0 !important; /* Remove margens que atrapalham o alinhamento */
    }
</style>

<div id="content-header">
    <div id="breadcrumb">
        <a href="<?= site_url('mapos'); ?>" title="Dashboard" class="tip-bottom"><i class="icon-home"></i> Início</a>
        <a href="<?= site_url('vendas'); ?>" class="tip-bottom" title="Vendas">Vendas</a>
        <a href="#" class="current">Venda Balcão</a>
    </div>
</div>

<div class="container-fluid">
    <div class="row-fluid">
        <div class="span7">
            <div class="widget-box">
                <div class="widget-title"><span class="icon"><i class="icon-barcode"></i></span><h5>Adicionar Produto</h5></div>
                <div class="widget-content">
                    <form id="formAddProduto" class="form-horizontal">
                        <div class="control-group"><label for="produto_search" class="control-label">Produto</label><div class="controls"><input type="text" id="produto_search" class="span11" placeholder="Digite o nome ou código do produto..." /><input type="hidden" id="produto_id"><input type="hidden" id="produto_estoque"></div></div>
                        <div class="control-group"><label for="preco" class="control-label">Preço (R$)</label><div class="controls"><input type="text" id="preco" class="span4 money" /></div></div>
                        <div class="control-group"><label for="quantidade" class="control-label">Quantidade</label><div class="controls"><input type="number" id="quantidade" value="1" min="1" class="span4" /></div></div>
                        <div class="form-actions" style="background: none; border: none; margin: 0; padding-top: 15px;"><button type="submit" class="btn btn-success">Adicionar</button></div>
                    </form>
                </div>
            </div>
        </div>

        <div class="span5">
            <div class="widget-box">
                <div class="widget-title"><span class="icon"><i class="icon-shopping-cart"></i></span><h5>Resumo da Venda</h5></div>
                <div class="widget-content">
                    <form action="<?= site_url('VendasBalcao/salvar'); ?>" method="post" id="formVenda" class="form-horizontal">
                        <input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>" id="csrf_token">
                        
                        <div class="control-group linha-alinhada">
                            <label for="cliente" class="control-label" style="text-align: left; width: 60px; margin-right: 10px;">Cliente:</label>
                            <div class="controls" style="margin-left: 80px;">
                                <input type="text" id="cliente" class="span10" placeholder="Digite o nome do cliente..." value="Consumidor Final">
                                <input type="hidden" name="clientes_id" id="clientes_id" value="41">
                                <a href="#modalAddCliente" data-toggle="modal" class="btn btn-success tip-bottom" title="Adicionar Novo Cliente"><i class="icon-plus icon-white"></i></a>
                            </div>
                        </div>

                        <div id="cart_items_wrapper" style="max-height: 250px; overflow-y: auto; margin-bottom: 15px;">
                            <table class="table table-condensed" id="tabelaCarrinho"><tbody id="itens_carrinho"><tr><td colspan="3" style="text-align:center;">Carrinho Vazio</td></tr></tbody></table>
                        </div>
                        <div class="total-section resumo-venda">
                             <div style="display: flex; justify-content: space-between; margin-bottom: 10px;"><span>Subtotal:</span><span id="subtotal_display">R$ 0,00</span></div>
                            <div style="display: flex; justify-content: space-between; align-items: flex-end;"><span>Desconto:</span><div style="display: flex; gap: 5px; width: 70%;"><input type="text" id="desconto" name="desconto" class="span5 money" value="0,00" style="margin-bottom:0;"><select name="tipoDesconto" id="tipoDesconto" class="span4" style="margin-bottom:0;"><option value="real">R$</option><option value="porcento">%</option></select><button type="button" id="btnAplicarDesconto" class="btn btn-info span3" style="margin-bottom:0;">Aplicar</button></div></div>
                            <hr>
                            <div style="display: flex; justify-content: space-between; font-size: 1.2em;"><span>TOTAL A PAGAR:</span><span id="total_final">R$ 0,00</span><input type="hidden" name="valorTotal" id="valorTotal_input"></div>
                        </div>
                        <div class="total-section">
                            <h4>Adicionar Pagamentos</h4>
                            <div id="add_payment_wrapper" style="display: flex; gap: 10px;">
                                <div style="flex-grow: 1;"><label>Forma de Pgto</label><select id="forma_pagamento_add" class="span12"><option value="Dinheiro">Dinheiro</option><option value="Pix">Pix</option><option value="Cartão de Crédito">Cartão de Crédito</option><option value="Cartão de Débito">Cartão de Débito</option></select></div>
                                <div style="flex-grow: 1;"><label>Valor</label><input type="text" id="valor_pagamento_add" class="span12 money" placeholder="R$"></div>
                                <div><label>&nbsp;</label><button type="button" id="btnAdicionarPagamento" class="btn btn-info">Adicionar</button></div>
                            </div>
                            <hr>
                            <h5>Pagamentos Adicionados</h5>
                            <div id="lista_pagamentos"></div>
                            <div id="pagamentos_hidden_inputs"></div>
                            <div class="resumo-venda">
                                <div style="display: flex; justify-content: space-between; margin-top: 10px;"><span>Total Pago:</span><span id="total_pago_display">R$ 0,00</span></div>
                                <div style="display: flex; justify-content: space-between; margin-top: 5px; color: red;"><span>Valor Restante:</span><span id="total_restante_display">R$ 0,00</span></div>
                                <div id="troco_wrapper" style="display: none; justify-content: space-between; margin-top: 5px; color: green;"><span>Troco a devolver:</span><span id="troco_display">R$ 0,00</span></div>
                            </div>
                        </div>
                         <div class="total-section">
                            <label>Garantia</label>
                            <input type="text" name="garantia" class="span12" placeholder="Ex: 30 Dias, 90 Dias...">
                         </div>
                        <div class="form-actions">
                            <div class="span12"><div class="span6 offset3" style="display:flex; justify-content: center;"><button type="submit" id="btnFinalizarVenda" class="btn btn-success" disabled><i class="icon-ok icon-white"></i> Finalizar Venda</button><a href="#" id="btnLimparTudo" class="btn btn-danger"><i class="icon-remove icon-white"></i> Cancelar</a></div></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="modalAddCliente" class="modal hide fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <form id="formAddClienteRapido">
    <div class="modal-header">
      <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
      <h3 id="myModalLabel">Adicionar Novo Cliente</h3>
    </div>
    <div class="modal-body">
        <div class="control-group"><label for="nomeClienteRapido" class="control-label">Nome<span class="required">*</span></label><div class="controls"><input id="nomeClienteRapido" type="text" name="nomeCliente" required /></div></div>
        <div class="control-group"><label for="documentoRapido" class="control-label">CPF/CNPJ</label><div class="controls"><input id="documentoRapido" type="text" name="documento" /></div></div>
        <div class="control-group"><label for="telefoneRapido" class="control-label">Telefone</label><div class="controls"><input id="telefoneRapido" type="text" name="telefone" /></div></div>
        <div class="control-group"><label for="emailRapido" class="control-label">Email</label><div class="controls"><input id="emailRapido" type="text" name="email" /></div></div>
        <hr>
        <div class="control-group"><label for="cepRapido" class="control-label">CEP</label><div class="controls"><input id="cepRapido" type="text" name="cep" /></div></div>
        <div class="control-group"><label for="ruaRapida" class="control-label">Rua</label><div class="controls"><input id="ruaRapida" type="text" name="rua" /></div></div>
        <div class="control-group"><label for="numeroRapido" class="control-label">Número</label><div class="controls"><input id="numeroRapido" type="text" name="numero" /></div></div>
        <div class="control-group"><label for="bairroRapido" class="control-label">Bairro</label><div class="controls"><input id="bairroRapido" type="text" name="bairro" /></div></div>
        <div class="control-group"><label for="cidadeRapida" class="control-label">Cidade</label><div class="controls"><input id="cidadeRapida" type="text" name="cidade" /></div></div>
        <div class="control-group"><label for="estadoRapido" class="control-label">Estado</label><div class="controls"><input id="estadoRapido" type="text" name="estado" /></div></div>
    </div>
    <div class="modal-footer" style="display:flex; justify-content: flex-end;">
      <button class="btn" data-dismiss="modal" aria-hidden="true">Cancelar</button>
      <button type="submit" class="btn btn-success" id="btnSalvarClienteRapido">Salvar</button>
    </div>
  </form>
</div>
<script type="text/javascript">
$(document).ready(function() {
    $(".money").maskMoney({decimal:",", thousands:"."});

    $("#produto_search").autocomplete({
        source: "<?= site_url('VendasBalcao/autoCompleteProduto'); ?>",
        minLength: 2,
        select: function(event, ui) {
            $("#produto_id").val(ui.item.id);
            $("#preco").val(ui.item.preco).maskMoney('mask');
            $("#produto_estoque").val(ui.item.estoque);
            $("#quantidade").focus();
        }
    });

    // Autocomplete do cliente com melhorias
    $("#cliente").autocomplete({
        source: "<?= site_url('VendasBalcao/autoCompleteCliente'); ?>",
        minLength: 1,
        select: function(event, ui) {
            if(ui.item.id){
                $("#clientes_id").val(ui.item.id);
            }
        },
        // Adicionado para resetar para Consumidor Final se o campo for limpo
        change: function(event, ui) {
            if (!ui.item) {
                $("#cliente").val('Consumidor Final');
                $("#clientes_id").val('41'); // ID padrão do Consumidor Final
            }
        }
    });

    $('#formAddProduto').on('submit', function(e){
        e.preventDefault();
        const id = $("#produto_id").val();
        const nome = $("#produto_search").val().split(' | ')[0];
        const preco = parseFloat($("#preco").val().replace(/\./g, '').replace(',', '.'));
        const qtd = parseInt($("#quantidade").val());
        const estoque = parseInt($("#produto_estoque").val());

        if(!id) { alert('Por favor, selecione um produto da lista de sugestões.'); return; }
        if(qtd > estoque) { alert('Estoque insuficiente. Disponível: ' + estoque); return; }
        if ($('#item_' + id).length > 0) { alert('Este produto já está no carrinho.'); return; }

        const subtotal = (preco * qtd);
        const linha = `<tr id="item_${id}" class="item-carrinho" data-subtotal="${subtotal}"><td><input type="hidden" name="produtos[${id}][id]" value="${id}"><input type="hidden" name="produtos[${id}][qtd]" value="${qtd}">${nome}</td><td style="text-align:right;">${qtd} x R$ ${preco.toFixed(2).replace('.',',')}</td><td style="text-align:center;"><a href="#" class="btn btn-mini btn-danger remover_item"><i class="icon-remove icon-white"></i></a></td></tr>`;

        if ($('.item-carrinho').length === 0) { $('#itens_carrinho').html(''); }
        $('#itens_carrinho').append(linha);
        
        limparCamposBusca();
        atualizarTotalProdutos();
    });

    $(document).on('click', '.remover_item', function(e){
        e.preventDefault();
        $(this).closest('tr').remove();
        if ($('.item-carrinho').length === 0) { $('#itens_carrinho').html('<tr><td colspan="3" style="text-align:center;">Carrinho Vazio</td></tr>'); }
        atualizarTotalProdutos();
    });
    
    $('#btnAplicarDesconto').on('click', function() {
        atualizarTotalProdutos();
    });
    
    $('#btnLimparTudo').on('click', function(e) {
        e.preventDefault();
        limparTudo();
    });

    var paymentIndex = 0;

    $('#btnAdicionarPagamento').on('click', function() {
        let forma = $('#forma_pagamento_add').val();
        let valorStr = $('#valor_pagamento_add').val();
        let valor = parseFloat(valorStr.replace(/\./g, '').replace(',', '.')) || 0;
        let totalAPagar = parseFloat($('#valorTotal_input').val()) || 0;
        let totalPago = 0;
        $('.pagamento-item').each(function() { totalPago += parseFloat($(this).data('valor')); });
        let valorRestante = totalAPagar - totalPago;
        let valorASerPago = valor;
        let troco = 0;

        if (valor <= 0) { alert('O valor do pagamento deve ser maior que zero.'); return; }

        if(forma === 'Dinheiro' && valor > valorRestante) {
            troco = valor - valorRestante;
            valorASerPago = valorRestante;
            $('#troco_display').html(`R$ ${troco.toFixed(2).replace('.', ',')}`);
            $('#troco_wrapper').show();
        } else if (valor > (valorRestante + 0.001)) {
            alert('O valor do pagamento não pode ser maior que o valor restante (R$ ' + valorRestante.toFixed(2).replace('.',',') + ').');
            return;
        }

        let pagamentoHtml = `<div class="pagamento-item" id="pagamento_${paymentIndex}" data-valor="${valorASerPago}"><span>${forma}: R$ ${valorASerPago.toFixed(2).replace('.',',')}</span><a href="#" class="remover_pagamento" data-index="${paymentIndex}"><i class="icon-remove"></i></a></div>`;
        $('#lista_pagamentos').append(pagamentoHtml);

        let hiddenInputs = `<div id="hidden_pagamento_${paymentIndex}"><input type="hidden" name="pagamentos[${paymentIndex}][forma]" value="${forma}"><input type="hidden" name="pagamentos[${paymentIndex}][valor]" value="${valorASerPago}"></div>`;
        $('#pagamentos_hidden_inputs').append(hiddenInputs);

        paymentIndex++;
        $('#valor_pagamento_add').val('');
        atualizarTotaisPagamento();
    });

    $(document).on('click', '.remover_pagamento', function(e) {
        e.preventDefault();
        let index = $(this).data('index');
        $('#pagamento_' + index).remove();
        $('#hidden_pagamento_' + index).remove();
        $('#troco_wrapper').hide();
        atualizarTotaisPagamento();
    });

    // ▼▼▼ BLOCO DE CÓDIGO ALTERADO COM A NOVA ABORDAGEM ▼▼▼
    $('#formVenda').on('submit', function(e) {
        e.preventDefault();
        var form = $(this);
        var button = $('#btnFinalizarVenda');
        
        button.prop('disabled', true).html('<i class="icon-spinner icon-spin"></i> Salvando...');

        $.ajax({
            url: form.attr('action'),
            type: 'POST',
            dataType: 'json',
            data: form.serialize(),
            success: function(response) {
                $('#csrf_token').val(response.csrf_hash);

                if (response.success) {
                    const printUrl = "<?= site_url('vendas/imprimirTermica58mm/'); ?>" + response.venda_id;
                    const newSaleUrl = "<?= site_url('VendasBalcao'); ?>";

                    Swal.fire({
                        title: 'Venda Finalizada!',
                        icon: 'success',
                        // Inserimos HTML com os botões/links
                        html: `
                            <p>O que você deseja fazer agora?</p>
                            <br>
                            <a href="${printUrl}" target="_blank" class="btn btn-success" style="margin-right: 10px;">
                                <i class="icon-print icon-white"></i> Imprimir Cupom
                            </a>
                            <a href="${newSaleUrl}" class="btn btn-info">
                                <i class="icon-plus icon-white"></i> Iniciar Nova Venda
                            </a>
                        `,
                        showConfirmButton: false,
                        showCancelButton: false,
                        allowOutsideClick: false // Impede que o popup feche ao clicar fora
                    });
                } else {
                    Swal.fire('Erro!', response.message || 'Ocorreu um erro ao salvar a venda.', 'error');
                    button.prop('disabled', false).html('<i class="icon-ok icon-white"></i> Finalizar Venda');
                }
            },
            error: function() {
                Swal.fire('Erro de Conexão!', 'Não foi possível se comunicar com o servidor.', 'error');
                button.prop('disabled', false).html('<i class="icon-ok icon-white"></i> Finalizar Venda');
            },
            complete: function() {
                // Como o botão de finalizar só será reativado em caso de erro,
                // podemos deixar a função complete vazia.
            }
        });
    });
    // ▲▲▲ FIM DO BLOCO DE CÓDIGO ALTERADO ▲▲▲

    $('#formAddClienteRapido').on('submit', function(e) {
        e.preventDefault();
        var button = $('#btnSalvarClienteRapido');
        button.prop('disabled', true).text('Salvando...');

        var formData = $(this).serialize();
        var csrf_name = $('#csrf_token').attr('name');
        var csrf_hash = $('#csrf_token').val();
        formData += '&' + csrf_name + '=' + csrf_hash;

        $.ajax({
            url: '<?= site_url("clientes/adicionarRapido"); ?>',
            type: 'POST',
            dataType: 'json',
            data: formData,
            success: function(response) {
                if(response.idClientes) {
                    $("#clientes_id").val(response.idClientes);
                    $("#cliente").val(response.nomeCliente);
                    $('#modalAddCliente').modal('hide');
                    $('#formAddClienteRapido')[0].reset();
                } else {
                    alert('Não foi possível obter os dados do novo cliente.');
                }
            },
            error: function(xhr) {
                alert('Ocorreu um erro: ' + xhr.responseText);
            },
            complete: function() {
                button.prop('disabled', false).text('Salvar');
            }
        });
    });

    function atualizarTotalProdutos() {
        let totalBruto = 0;
        $('.item-carrinho').each(function(){ totalBruto += parseFloat($(this).data('subtotal')); });
        
        let descontoValor = parseFloat($('#desconto').val().replace(/\./g, '').replace(',','.')) || 0;
        let tipoDesconto = $('#tipoDesconto').val();
        let totalFinal = 0;

        if(tipoDesconto == 'porcento') {
            totalFinal = totalBruto * (1 - (descontoValor / 100));
        } else {
            totalFinal = totalBruto - descontoValor;
        }

        $('#subtotal_display').html(`R$ ${totalBruto.toFixed(2).replace('.',',')}`);
        $('#total_final').html(`R$ ${totalFinal.toFixed(2).replace('.',',')}`);
        $('#valorTotal_input').val(totalFinal.toFixed(2));
        
        $('#lista_pagamentos, #pagamentos_hidden_inputs').html('');
        $('#troco_wrapper').hide();
        paymentIndex = 0;
        atualizarTotaisPagamento();
    }

    function atualizarTotaisPagamento() {
        let totalAPagar = parseFloat($('#valorTotal_input').val()) || 0;
        let totalPago = 0;
        $('.pagamento-item').each(function() { totalPago += parseFloat($(this).data('valor')); });
        let valorRestante = totalAPagar - totalPago;

        $('#total_pago_display').html(`R$ ${totalPago.toFixed(2).replace('.',',')}`);
        $('#total_restante_display').html(`R$ ${valorRestante.toFixed(2).replace('.',',')}`);

        if (valorRestante <= 0.001 && totalAPagar > 0) {
            $('#btnFinalizarVenda').prop('disabled', false);
            $('#add_payment_wrapper').hide();
        } else {
            $('#btnFinalizarVenda').prop('disabled', true);
            $('#add_payment_wrapper').show();
        }

        $('#valor_pagamento_add').val(valorRestante.toFixed(2).replace('.',',')).maskMoney('mask');
    }

    function limparCamposBusca() {
        $("#produto_search").val('').focus();
        $("#produto_id").val('');
        $("#preco").val('');
        $("#produto_estoque").val('');
        $("#quantidade").val('1');
    }

    function limparTudo() {
        $('#itens_carrinho').html('<tr><td colspan="3" style="text-align:center;">Carrinho Vazio</td></tr>');
        $('#desconto').val('0,00').maskMoney('mask');
        $('#lista_pagamentos, #pagamentos_hidden_inputs').html('');
        $('#troco_wrapper').hide();
        paymentIndex = 0;
        limparCamposBusca();
        atualizarTotalProdutos();
        
        $('#cliente').val('Consumidor Final');
        $("#clientes_id").val('41');
    }
});
</script>