<?php

define('BASEDIR', dirname(__FILE__, 2));

/**
 * Banco de Dados
 */
/*$_ENV['db']['host'] = 'localhost:3306';
$_ENV['db']['user'] = 'root';
$_ENV['db']['pass'] = 'etecjau';
$_ENV['db']['database'] = 'busca_by_cep';*/


$_ENV['db']['host'] = $_ENV['DB_HOST'];
$_ENV['db']['user'] = $_ENV['DB_USER'];
$_ENV['db']['pass'] = $_ENV['DB_PASS'];
$_ENV['db']['database'] = $_ENV['DB_NAME'];


