<?php
$mysqli = new mysqli("localhost", "root", "", "sistema_horarios_ipikk1");

if ($mysqli->connect_error) {
    die("Erro de conexão");
}
