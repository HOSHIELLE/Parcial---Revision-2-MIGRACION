<?php
class Salario
{
    private $monto;

    public function __construct($monto)
    {
        $this->monto = $monto;
    }

    public function getMonto()
    {
        return $this->monto;
    }

    public function esValido()
    {
        return is_numeric($this->monto) && $this->monto >= 0;
    }
}
?>
