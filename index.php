<?php
require_once 'library/DatabaseLibrary.php';

$db = new DatabaseLibrary();

// Primeiro carrega o .env
$db->Ficheiro();

// Agora sim usa
$db->get_ConexaoDB();
