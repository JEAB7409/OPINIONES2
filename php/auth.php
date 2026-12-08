<?php
session_start();
require_once __DIR__ . "/Usuario.class.php";

$accion = $_POST["accion"] ?? "";
$usu = trim($_POST["usu"] ?? "");
$usuario = new Usuario($usu, trim($_POST["correo"] ?? ""), $_POST["pass"] ?? "");

if ($accion === "registro" && !$usuario->permitido()) {
    $destino = "../registro.php?error=permitido";
} elseif ($accion === "registro") {
    $destino = $usuario->registrar() ? "../login.php?ok=1" : "../registro.php?error=repetido";
} elseif ($accion === "login" && $usuario->validar()) {
    session_regenerate_id(true);
    $_SESSION["usu"] = $usu;
    $destino = "../bienvenida.html";
} else {
    $destino = "../login.php?error=1";
}

header("Location: " . $destino);
exit;
