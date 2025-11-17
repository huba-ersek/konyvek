<?php

function generateSelect(string $name, string $caption, string $selected, array $data): string
{
    $out = "<label for='$name'>$caption</label>";
    $out .= "<select name='$name' id='$name'>";
    foreach ($data as $record)
    {
        $extraTag = $record->nev === $selected ? " selected" : "";
        $out .= "<option value='{$record->id}'" . $extraTag . ">{$record->nev}</option>";
    }
    $out .= "</select>";
    return $out;
}

$iroSelect = generateSelect("iro_id", "Író", $book->iro, $authors);
$kategoriaSelect = generateSelect("kategoria_id", "Kategória", $book->kategoria, $categories);
$kiadoSelect = generateSelect("kiado_id", "Kiadó", $book->kiado, $publishers);

$html = <<<HTML
    <form method='post' action='/books'>
        <input type='hidden' name='_method' value='PATCH'>
        <input type="hidden" name="id" value="{$book->id}">
        <fieldset>
            $iroSelect
            <br>
            <label for="cim">Cím</label>
            <input type="text" name="cim" id="cim" 
                value="{$book->cim}">
            <br>
            $kategoriaSelect
            <br>
            <label for="ar">Ár</label>
            <input type="number" name="ar" id="ar" 
                value="{$book->ar}">
            <br>
            $kiadoSelect
            <br>
            <label for="leiras">Leírás</label>
            <input type="text" name="leiras" id="leiras" 
                value="{$book->leiras}">
            <hr>
            <button type="submit" name="btn-update"><i class="fa fa-save">                    
                </i>&nbsp;Mentés
            </button>
            <a href="/books"><i class="fa fa-cancel"></i>&nbsp;Mégse
            </a>
        </fieldset>
    </form>
    HTML;

echo $html;
