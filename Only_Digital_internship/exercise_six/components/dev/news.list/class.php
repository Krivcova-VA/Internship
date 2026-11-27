<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {die();}

class DevNewsList extends CBitrixComponent
{
    public function getIblockIds()
    {
        $iblockIds = [];
        if (!empty($this->arParams["IBLOCK_ID"])) {
            $iblockIds[] = (int)$this->arParams["IBLOCK_ID"];
        } else {
            $res = CIBlock::GetList(
                [],
                ["TYPE" => $this->arParams["IBLOCK_TYPE"]]
            );
            while ($iblock = $res->Fetch()) {
                $iblockIds[] = $iblock["ID"];
            }
        }
        return $iblockIds;
    }

    public function getItems()
    {
        $iblockIds = $this->getIblockIds();
        $this->arResult["ITEMS"] = [];
        if (empty($iblockIds)) {
            return;
        }
        $res = CIBlockElement::GetList(
            ["SORT" => "ASC", "ID" => "ASC"],
            ["IBLOCK_ID" => $iblockIds, "CHECK_PERMISSIONS" => "Y"],
            false,
            false,
            ["ID", "IBLOCK_ID", "NAME", "PREVIEW_TEXT", "PREVIEW_PICTURE", "DETAIL_TEXT", "DETAIL_PICTURE"]
        );
        while ($element = $res->Fetch()) {
            $this->arResult["ITEMS"][$element["IBLOCK_ID"]][] = $element;
        }
    }

    public function executeComponent()
    {
        if (!CModule::IncludeModule("iblock")) {
            return;
        }
        if (empty($this->arParams["IBLOCK_ID"]) && empty($this->arParams["IBLOCK_TYPE"])) {
            return;
        }
        $this->getItems();
        $this->includeComponentTemplate();
    }
}
