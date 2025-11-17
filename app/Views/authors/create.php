<?php
echo <<<HTML
        <form method='post' action='/authors'>
            <fieldset>
                <label for="nev">Név</label>
                <input type="text" name="nev" id="nev">
                <br>
                <label for="szul_datum">Születési idő</label>
                <input type="date" name="szul_datum" id="szul_datum">
                <br>
                <label for="info">Tudnivalók</label>
                <input type="text" name="info" id="info">
                <hr>
                <button type="submit" name="btn-save">
                    <i class="fa fa-save"></i>&nbsp;Mentés
                </button>
                <a href="/authors"><i class="fa fa-cancel">                    
                    </i>&nbsp;Mégse
                </a>
            </fieldset>
        </form>
    HTML;
