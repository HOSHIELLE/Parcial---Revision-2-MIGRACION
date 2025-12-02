<?php
class Cargo
{
    private $departamento;

    public function __construct($departamento)
    {
        $this->departamento = $departamento;
    }

    public function getDepartamento()
    {
        return $this->departamento;
    }

    public function esValido()
    {
        $permitidos = [
            "Informatica",
            "Contabilidad",
            "Administracion",
            "Logistica"
        ];
        return in_array($this->departamento, $permitidos, true);
    }
}
?>
