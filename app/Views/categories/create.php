<?php
echo <<<HTML
        <form method='post' action='/categories'>
            <fieldset>
                <label for="nev">Név</label>
                <input type="text" name="nev" id="nev">
                <hr>
                <button type="submit" name="btn-save">
                    <i class="fa fa-save"></i>&nbsp;Mentés
                </button>
                <a href="/categories"><i class="fa fa-cancel">                    
                    </i>&nbsp;Mégse
                </a>
            </fieldset>
        </form>
    HTML;
