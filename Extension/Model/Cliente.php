<?php

namespace FacturaScripts\Plugins\ClientesMultiEmpresa\Extension\Model;

use Closure;
use FacturaScripts\Core\Session;

class Cliente
{
    public int $idempresa;
    public bool $desactivarsistemapuntos;

    public function clear(): Closure
    {
        return function () {
            $this->idempresa = Session::user()->idempresa;
            $this->desactivarsistemapuntos = false;
        };
    }
}