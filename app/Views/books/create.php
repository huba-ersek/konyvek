<?php

function generateSelect(string $name, string $caption, array $data): string
{
    $out = "<label for='$name'>$caption</label>";
    $out .= "<select name='$name' id='$name'>";
    foreach ($data as $record)
    {
        $out .= "<option value='{$record->id}'>{$record->nev}</option>";
    }
    $out .= "</select>";
    return $out;
}

$iroSelect = generateSelect("iro_id", "Író", $authors);
$kategoriaSelect = generateSelect("kategoria_id", "Kategória", $categories);
$kiadoSelect = generateSelect("kiado_id", "Kiadó", $publishers);

echo <<<HTML
        <form method='post' action='/books'>
            <fieldset>
                <label for="id">ISBN</label>
                <input type="text" name="id" id="id">
                <br>
                $iroSelect
                <br>
                <label for="cim">Cím</label>
                <input type="text" name="cim" id="cim">
                <br>
                $kategoriaSelect
                <br>
                <label for="ar">Ár</label>
                <input type="number" name="ar" id="ar">
                <br>
                $kiadoSelect
                <br>
                <label for="leiras">Leírás</label>
                <input type="text" name="leiras" id="leiras">
                <hr>
                <button type="submit" name="btn-save">
                    <i class="fa fa-save"></i>&nbsp;Mentés
                </button>
                <a href="/books"><i class="fa fa-cancel">                    
                    </i>&nbsp;Mégse
                </a>
            </fieldset>
        </form>
    HTML;
