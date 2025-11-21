<?php

namespace FacturaScripts\Plugins\ClientesMultiEmpresa;

use FacturaScripts\Core\Model\CodeModel;
use FacturaScripts\Core\Template\InitClass;
use FacturaScripts\Core\Template\ModelTrait;
use FacturaScripts\Core\Tools;
use FacturaScripts\Plugins\ClientesMultiEmpresa\Extension\Model\Cliente;
use FacturaScripts\Plugins\ClientesMultiEmpresa\Extension\Model\Contacto;

class Init extends InitClass
{
    public function init(): void
    {
        $this->loadExtension(new Cliente());
        $this->loadExtension(new Contacto());
    }

    public function uninstall(): void
    {
        $this->restaurarClasesCore();
    }

    public function update(): void
    {
        $this->sobreescribirClasesCore();
    }

    /**
     * Sobreescribimos estas clases porque no se pueden heredar con plugins
     * y necesitamos modificarlas
     */
    private function sobreescribirClasesCore(): void
    {
        // ModelTrait.php
        if (!method_exists(ModelTrait::class, 'isModified')) {
            $pathOrigen = Tools::folder('Plugins', 'ClientesMultiEmpresa', 'ClasesModificadasCore', 'ModelTrait.php.stub');
            $pathDestino = Tools::folder('Core', 'Template', 'ModelTrait.php');

            // hacemos copia de seguridad
            copy($pathDestino, $pathDestino . '.backup');

            // sobreescribimos clase
            copy($pathOrigen, $pathDestino);
        }

        // CodeModel.php
        if (!method_exists(CodeModel::class, 'isModified')) {
            $pathOrigen = Tools::folder('Plugins', 'ClientesMultiEmpresa', 'ClasesModificadasCore', 'CodeModel.php.stub');
            $pathDestino = Tools::folder('Core', 'Model', 'CodeModel.php');

            // hacemos copia de seguridad
            copy($pathDestino, $pathDestino . '.backup');

            // sobreescribimos clase
            copy($pathOrigen, $pathDestino);
        }
    }


    /**
     * ponemos las clases del core tal y como estaban antes
     */
    private function restaurarClasesCore(): void
    {
        // ModelTrait.php
        $pathDestino = Tools::folder('Core', 'Template', 'ModelTrait.php');
        if (file_exists($pathDestino . '.backup')) {
            copy($pathDestino . '.backup', $pathDestino);
            unlink($pathDestino . '.backup');
        }

        // CodeModel.php
        $pathDestino = Tools::folder('Core', 'Model', 'CodeModel.php');
        if (file_exists($pathDestino . '.backup')){
            copy($pathDestino . '.backup', $pathDestino);
            unlink($pathDestino . '.backup');
        }
    }
}
