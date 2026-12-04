<?php

$servidor = "localhost";
$usuario = "root";
$password = "";
$base_datos = "sae_egf";

$conn = mysqli_connect($servidor, $usuario, $password, $base_datos);

// Calcula la ruta base aunque el proyecto esté dentro de Extraidos
if (!defined('BASE_URL')) {
    $documentRoot = realpath($_SERVER['DOCUMENT_ROOT'] ?? '');
    $projectRoot = realpath(__DIR__);

    $documentRoot = str_replace('\\', '/', $documentRoot ?: '');
    $projectRoot = str_replace('\\', '/', $projectRoot ?: '');

    if ($documentRoot !== '' && strpos($projectRoot, $documentRoot) === 0) {
        $basePath = substr($projectRoot, strlen(rtrim($documentRoot, '/')));
        $basePath = '/' . trim($basePath, '/');

        define('BASE_URL', $basePath === '/' ? '/' : $basePath . '/');
    } else {
        define('BASE_URL', '/Escuela_EGF/');
    }
}