<?php
$html = <<<HTML
    <form method='post' action='/authors'>
        <input type='hidden' name='_method' value='PATCH'>
        <input type="hidden" name="id" value="{$author->id}">
        <fieldset>
            <label for="nev">Név</label>
            <input type="text" name="nev" id="nev" 
                value="{$author->nev}">
            <br>
            <label for="szul_datum">Születési idő</label>
            <input type="date" name="szul_datum" id="szul_datum" 
                value="{$author->szul_datum}">
            <br>
            <label for="info">Tudnivalók</label>
            <input type="text" name="info" id="info" 
                value="{$author->info}">
            <hr>
            <button type="submit" name="btn-update"><i class="fa fa-save">                    
                </i>&nbsp;Mentés
            </button>
            <a href="/authors"><i class="fa fa-cancel"></i>&nbsp;Mégse
            </a>
        </fieldset>
    </form>
    HTML;

echo $html;
