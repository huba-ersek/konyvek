<?php

$tableBody = "";
foreach ($rates as $rate) {
    $tableBody .= <<<HTML
            <tr>
                <td>{$rate->id}</td>
                <td>{$rate->konyv->iro}: {$rate->konyv->cim}</td>
                <td class="ertekeles">{$rate->ertekeles}</td>
                <td class='flex float-right'>
                    <form method='post' action='/rates/edit'>
                        <input type='hidden' name='id' value='{$rate->id}'>
                        <button type='submit' name='btn-edit' title='Módosít'><i class='fa fa-edit'></i></button>
                    </form>
                    <form method='post' action='/rates'>
                        <input type='hidden' name='id' value='{$rate->id}'>    
                        <input type='hidden' name='_method' value='DELETE'>
                        <button type='submit' name='btn-del' title='Töröl'><i class='fa fa-trash trash'></i></button>
                    </form>
                </td>
            </tr>
            HTML;
}

$html = <<<HTML
        <h1>Kiadók</h1>
        <table id='admin-rates-table' class='admin-rates-table'>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Könyv</th>
                    <th>Értékelés</th>
                    <th>
                        <form method='post' action='/rates/create'>
                            <button type="submit" name='btn-plus' title='Új'>
                                <i class='fa fa-plus plus'></i>&nbsp;Új</button>
                        </form>
                    </th>
                </tr>
            </thead>
             <tbody>%s</tbody>
            <tfoot>
            </tfoot>
        </table>
        HTML;

echo sprintf($html, $tableBody);
