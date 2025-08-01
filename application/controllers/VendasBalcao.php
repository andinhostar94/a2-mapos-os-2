<?php
defined('BASEPATH') or exit('No direct script access allowed');

class VendasBalcao extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Produtos_model');
        $this->load->model('Vendas_model');
        $this->load->model('Lancamentos_model');
        $this->load->model('Clientes_model'); // Model de clientes
        $this->load->helper('form');
    }

    public function index()
    {
        $this->data['view'] = 'vendas_balcao';
        return $this->layout();
    }

    public function autoCompleteProduto()
    {
        if (isset($_GET['term'])) {
            $q = strtolower($this->input->get('term'));
            $this->Produtos_model->autoCompleteProduto($q);
        }
    }

    // ▼▼▼ FUNÇÃO AJUSTADA PARA FUNCIONAR CORRETAMENTE ▼▼▼
    public function autoCompleteCliente()
    {
        if (isset($_GET['term'])) {
            $q = strtolower($this->input->get('term'));

            // Fazendo a busca diretamente pelo Query Builder para garantir o resultado
            $this->db->like('nomeCliente', $q);
            $this->db->limit(10);
            $clientes = $this->db->get('clientes')->result();

            $results = [];
            foreach ($clientes as $c) {
                $results[] = [
                    'id'    => $c->idClientes,
                    'label' => $c->nomeCliente, // Texto que aparece na lista de sugestões
                    'value' => $c->nomeCliente, // Texto que preenche o campo ao selecionar
                ];
            }

            // Envia a resposta no formato JSON que o JavaScript espera
            header('Content-Type: application/json');
            echo json_encode($results);
        }
    }
    // ▲▲▲ FIM DO AJUSTE ▲▲▲

    public function salvar()
    {
        $produtos = $this->input->post('produtos');
        if (empty($produtos)) {
            return $this->output->set_status_header(400)->set_output(json_encode(['success' => false, 'message' => 'Nenhum produto selecionado.', 'csrf_hash' => $this->security->get_csrf_hash()]));
        }

        $valorTotal = $this->input->post('valorTotal');
        $desconto = $this->input->post('desconto') ?: 0;
        $tipoDesconto = $this->input->post('tipoDesconto');
        $cliente_id = $this->input->post('clientes_id'); // Pega o cliente do formulário
        $vendedor_id = $this->session->userdata('id_admin');
        
        $dadosVenda = [
            'dataVenda' => date('Y-m-d H:i:s'),
            'valorTotal' => $valorTotal,
            'desconto' => $desconto,
            'tipo_desconto' => $tipoDesconto,
            'faturado' => 1,
            'status' => 'Faturado',
            'clientes_id' => $cliente_id,
            'usuarios_id' => $vendedor_id
        ];

        $venda_id = $this->Vendas_model->add('vendas', $dadosVenda, true);

        if ($venda_id) {
            $totalProdutosSemDesconto = 0;
            foreach ($produtos as $p) {
                $produto = $this->Produtos_model->getById($p['id']);
                $quantidade = intval($p['qtd']);
                $subtotal = $produto->precoVenda * $quantidade;
                $totalProdutosSemDesconto += $subtotal;
                
                $itemData = [
                    'subTotal' => $subtotal,
                    'quantidade' => $quantidade,
                    'preco' => $produto->precoVenda,
                    'vendas_id' => $venda_id,
                    'produtos_id' => $produto->idProdutos,
                ];
                $this->Vendas_model->add('itens_de_vendas', $itemData);
                $this->Produtos_model->updateEstoque($produto->idProdutos, $quantidade, '-');
            }

            $data_lancamento = [
                'descricao' => "Fatura de Venda - Balcão #" . $venda_id,
                'valor' => $totalProdutosSemDesconto,
                'data_vencimento' => date('Y-m-d'),
                'data_pagamento' => date('Y-m-d'),
                'baixado' => 1,
                'clientes_id' => $cliente_id,
                'forma_pgto' => 'Dinheiro',
                'tipo' => 'receita',
                'vendas_id' => $venda_id,
                'usuarios_id' => $vendedor_id
            ];
            $this->Lancamentos_model->add('lancamentos', $data_lancamento);
            
            log_info('Adicionou e faturou uma Venda Balcão. ID: ' . $venda_id);
            
            return $this->output
                ->set_content_type('application/json')
                ->set_status_header(200)
                ->set_output(json_encode(['success' => true, 'message' => 'Venda realizada com sucesso!', 'venda_id' => $venda_id, 'csrf_hash' => $this->security->get_csrf_hash()]));
        } else {
            return $this->output
                ->set_content_type('application/json')
                ->set_status_header(500)
                ->set_output(json_encode(['success' => false, 'message' => 'Ocorreu um erro ao salvar a venda.', 'csrf_hash' => $this->security->get_csrf_hash()]));
        }
    }
}