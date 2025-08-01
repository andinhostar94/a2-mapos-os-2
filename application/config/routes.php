<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'mapos';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// ROTAS PERSONALIZADAS
$route['VendasBalcao'] = 'VendasBalcao/index';
$route['VendasBalcao/salvar'] = 'VendasBalcao/salvar';
$route['VendasBalcao/autoCompleteProduto'] = 'VendasBalcao/autoCompleteProduto';