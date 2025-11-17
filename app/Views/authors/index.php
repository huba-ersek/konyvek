<?php

$tableBody = "";
foreach ($authors as $author) {
    $tableBody .= <<<HTML
            <tr>
                <td>{$author->id}</td>
                <td>{$author->nev}</td>
                <td>{$author->szul_datum}</td>
                <td>{$author->info}</td>
                <td class='flex float-right'>
                    <form method='post' action='/authors/edit'>
                        <input type='hidden' name='id' value='{$author->id}'>
                        <button type='submit' name='btn-edit' title='Módosít'><i class='fa fa-edit'></i></button>
                    </form>
                    <form method='post' action='/authors'>
                        <input type='hidden' name='id' value='{$author->id}'>    
                        <input type='hidden' name='_method' value='DELETE'>
                        <button type='submit' name='btn-del' title='Töröl'><i class='fa fa-trash trash'></i></button>
                    </form>
                </td>
            </tr>
            HTML;
}

$html = <<<HTML
        <h1>Írók</h1>
        <table id='admin-authors-table' class='admin-authors-table'>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Név</th>
                    <th>Születési idő</th>
                    <th>Tudnivalók</th>
                    <th>
                        <form method='post' action='/authors/create'>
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
