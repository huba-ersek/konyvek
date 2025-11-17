<?php

$tableBody = "";
foreach ($publishers as $publisher) {
    $tableBody .= <<<HTML
            <tr>
                <td>{$publisher->id}</td>
                <td>{$publisher->nev}</td>
                <td class='flex float-right'>
                    <form method='post' action='/publishers/edit'>
                        <input type='hidden' name='id' value='{$publisher->id}'>
                        <button type='submit' name='btn-edit' title='Módosít'><i class='fa fa-edit'></i></button>
                    </form>
                    <form method='post' action='/publishers'>
                        <input type='hidden' name='id' value='{$publisher->id}'>    
                        <input type='hidden' name='_method' value='DELETE'>
                        <button type='submit' name='btn-del' title='Töröl'><i class='fa fa-trash trash'></i></button>
                    </form>
                </td>
            </tr>
            HTML;
}

$html = <<<HTML
        <h1>Kiadók</h1>
        <table id='admin-publishers-table' class='admin-publishers-table'>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Név</th>
                    <th>
                        <form method='post' action='/publishers/create'>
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
