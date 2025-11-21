<?php

namespace FacturaScripts\Plugins\ClientesMultiEmpresa\Extension\Model;

use Closure;
use FacturaScripts\Core\Session;

class Contacto
{
    public int $idempresa;

    public function clear(): Closure
    {
        return function () {
            $this->idempresa = Session::user()->idempresa;
        };
    }
}