<?php

use Luizlins\Projeto01\Dominio\Modulos\Paciente;
use Luizlins\Projeto01\Infraestrutura\Repositorios\RepositorioPaciente;

require_once "vendor/autoload.php";

$dataNascimento = new DateTimeImmutable("2006-13-32");

$paciente = new Paciente(1, "CPF 084.333.533-00", "galerme", "(86)9999-9999", $dataNascimento);

$pdoPaciente = new RepositorioPaciente();
$resposta = $pdoPaciente->deletar($paciente);

var_dump($resposta);
