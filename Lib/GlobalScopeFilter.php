<?php

namespace FacturaScripts\Plugins\ClientesMultiEmpresa\Lib;

use FacturaScripts\Core\Base\DataBase\DataBaseWhere;
use FacturaScripts\Core\Session;

class GlobalScopeFilter
{
    public static function apply($tableName, &$where)
    {
        $tablas = self::getTablesToApplyFilter();
        if(in_array($tableName, $tablas)){
            $idempresa = Session::user()->idempresa;
            if(!Session::user()->admin && $idempresa){
                $where[] = new DataBaseWhere('idempresa', $idempresa);
            }
        }
    }

    private static function getTablesToApplyFilter(): array
    {
        return [
            'clientes',
            'contactos'
        ];
    }
}