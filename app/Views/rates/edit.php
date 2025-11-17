<?php

function generateSelect(string $name, string $caption, int $selected, array $data): string
{
    $out = "<label for='$name'>$caption</label>";
    $out .= "<select name='$name' id='$name'>";
    foreach ($data as $record)
    {
        $extraTag = $record->id === $selected ? " selected" : "";
        $out .= "<option value='{$record->id}'" . $extraTag . ">{$record->iro}: {$record->cim}</option>";
    }
    $out .= "</select>";
    return $out;
}

$bookSelect = generateSelect("isbn", "Könyv", $rate->isbn, $books);

$html = <<<HTML
    <form method='post' action='/rates'>
        <input type='hidden' name='_method' value='PATCH'>
        <input type="hidden" name="id" value="{$rate->id}">
        <fieldset>
            $bookSelect
            <label for="ertekeles">Értékelés</label>
            <input type="number" min="1" max="5" step="1" name="ertekeles" id="ertekeles" 
                value="{$rate->ertekeles}">
            <hr>
            <button type="submit" name="btn-update"><i class="fa fa-save">                    
                </i>&nbsp;Mentés
            </button>
            <a href="/rates"><i class="fa fa-cancel"></i>&nbsp;Mégse
            </a>
        </fieldset>
    </form>
    HTML;

echo $html;
