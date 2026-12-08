<?php
require_once __DIR__ . "/conexion.php";

class Usuario {
    const PERMITIDOS = ["jeab", "fulanito"]; // quien no este aqui no puede registrarse ni entrar
    private $usu, $correo, $pass;

    public function __construct($usu = "", $correo = "", $pass = "") {
        $this->usu = $usu;
        $this->correo = $correo;
        $this->pass = $pass;
    }

    public function permitido() {
        return in_array(strtolower($this->usu), self::PERMITIDOS, true);
    }

    public function registrar() {
        if (!$this->permitido() || strlen($this->pass) < 8
            || !filter_var($this->correo, FILTER_VALIDATE_EMAIL)) {
            return false;
        }
        try {
            $sql = "INSERT INTO usuarios (usu, correo, pass) VALUES (:usu, :correo, :pass)";
            return conectar()->prepare($sql)->execute([
                ":usu" => $this->usu,
                ":correo" => $this->correo,
                ":pass" => password_hash($this->pass, PASSWORD_DEFAULT)
            ]);
        } catch (PDOException $e) {
            return false; // usuario o correo repetido, o la base no responde
        }
    }

    public function validar() {
        if (!$this->permitido()) {
            return false;
        }
        try {
            $sql = "SELECT pass FROM usuarios WHERE usu = :usu AND correo = :correo AND status = 1";
            $query = conectar()->prepare($sql);
            $query->execute([":usu" => $this->usu, ":correo" => $this->correo]);
            $hash = $query->fetchColumn();
            return $hash !== false && password_verify($this->pass, $hash);
        } catch (PDOException $e) {
            return false;
        }
    }
}
