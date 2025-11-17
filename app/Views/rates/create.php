<?php

function generateSelect(string $name, string $caption, array $data): string
{
    $out = "<label for='$name'>$caption</label>";
    $out .= "<select name='$name' id='$name'>";
    foreach ($data as $record)
    {
        $out .= "<option value='{$record->id}'>{$record->iro}: {$record->cim}</option>";
    }
    $out .= "</select>";
    return $out;
}

$booksSelect = generateSelect("isbn", "Könyv", $books);

echo <<<HTML
        <form method='post' action='/rates'>
            <fieldset>
                $booksSelect
                <label for="ertekeles">Értékelés</label>
                <input type="number" min="1" max="5" step="1" name="ertekeles" id="ertekeles">
                <hr>
                <button type="submit" name="btn-save">
                    <i class="fa fa-save"></i>&nbsp;Mentés
                </button>
                <a href="/rates"><i class="fa fa-cancel">                    
                    </i>&nbsp;Mégse
                </a>
            </fieldset>
        </form>
    HTML;
