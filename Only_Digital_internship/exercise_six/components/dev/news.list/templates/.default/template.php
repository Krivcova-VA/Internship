<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) {die();}
?>
<?foreach ($arResult["ITEMS"] as $iblockId => $items): ?>
    <h2>Инфоблок №<?= $iblockId ?></h2>
    <?foreach ($items as $item): ?>
        <div>
            <h3><?= htmlspecialcharsbx($item["NAME"]) ?></h3>
            <p><?= htmlspecialcharsbx($item["PREVIEW_TEXT"]) ?></p>
        </div>
    <?endforeach; ?>
<?endforeach; ?>