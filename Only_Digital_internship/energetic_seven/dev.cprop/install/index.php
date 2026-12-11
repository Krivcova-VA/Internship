<?php
IncludeModuleLangFile(__FILE__);

class dev_cprop extends CModule
{
    public $MODULE_ID = 'dev.cprop';
    public $MODULE_NAME;
    public $MODULE_DESCRIPTION;
    public function __construct()
    {
        $this->MODULE_NAME = GetMessage('DEV_CPROP_MODULE_NAME');
        $this->MODULE_DESCRIPTION = GetMessage('DEV_CPROP_MODULE_DESCRIPTION');
        include __DIR__ . '/version.php';
        $this->MODULE_VERSION = $arModuleVersion['VERSION'];
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'];
    }
    public function DoInstall()
    {
        RegisterModule($this->MODULE_ID);
        RegisterModuleDependences('iblock', 'OnIBlockPropertyBuildList', $this->MODULE_ID, 'DevComplexProperty', 'GetUserTypeDescription');
    }
    public function DoUninstall()
    {
        UnRegisterModuleDependences('iblock', 'OnIBlockPropertyBuildList', $this->MODULE_ID, 'DevComplexProperty', 'GetUserTypeDescription');
        UnRegisterModule($this->MODULE_ID);
    }
}
