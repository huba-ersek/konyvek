<?php
$html = <<<HTML
    <form method='post' action='/publishers'>
        <input type='hidden' name='_method' value='PATCH'>
        <input type="hidden" name="id" value="{$publisher->id}">
        <fieldset>
            <label for="nev">Név</label>
            <input type="text" name="nev" id="nev" 
                value="{$publisher->nev}">
            <hr>
            <button type="submit" name="btn-update"><i class="fa fa-save">                    
                </i>&nbsp;Mentés
            </button>
            <a href="/publishers"><i class="fa fa-cancel"></i>&nbsp;Mégse
            </a>
        </fieldset>
    </form>
    HTML;

echo $html;
