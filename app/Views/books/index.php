<?php
/*
<!-- <td>$book->borito</td> -->
*/
function generateSelect(string $name, string $caption, array $data, int $selectedId): string
{
    $out = "<label for='$name'>$caption</label>";
    $out .= "<select name='$name' id='$name'>";
    $out .= "<option value='0'></option>";
    foreach ($data as $record)
    {
        $selected = $selectedId === $record->id ? "selected" : "";
        $out .= "<option value='{$record->id}' $selected>{$record->nev}</option>";
    }
    $out .= "</select>";
    return $out;
}

$iroId = isset($_GET['iro_id']) ? (int)$_GET['iro_id'] : 0;
$kiadoId = isset($_GET['kiado_id']) ? (int)$_GET['kiado_id'] : 0;
$kategoriaId = isset($_GET['kategoria_id']) ? (int)$_GET['kategoria_id'] : 0;

$iroSelect = generateSelect("iro_id", "Író: ", $authors, $iroId);
$kategoriaSelect = generateSelect("kategoria_id", "Kategória: ", $categories, $kategoriaId);
$kiadoSelect = generateSelect("kiado_id", "Kiadó: ", $publishers, $kiadoId);

$tableBody = "";
foreach ($books as $book) {
    if ($iroId !== 0 && $iroId !== $book->iro_id
        || $kiadoId !== 0 && $kiadoId !== $book->kiado_id
        || $kategoriaId !== 0 && $kategoriaId !== $book->kategoria_id)
        continue;
    $tableBody .= <<<HTML
            <tr>
                <td class="book">{$book->id}</td>
                <td class="book">{$book->iro}</td>
                <td class="book">{$book->cim}</td>
                <td class="book">{$book->kategoria}</td>
                <td class="book">{$book->ar}</td>
                <td class="book">{$book->kiado}</td>
                <td class="book">{$book->leiras}</td>
                <td class="book ertekeles">{$book->atlag}</td>
                <td class='flex float-right'>
                    <form method='post' action='/books/edit'>
                        <input type='hidden' name='id' value='{$book->id}'>
                        <button type='submit' name='btn-edit' title='Módosít'><i class='fa fa-edit'></i></button>
                    </form>
                    <form method='post' action='/books'>
                        <input type='hidden' name='id' value='{$book->id}'>    
                        <input type='hidden' name='_method' value='DELETE'>
                        <button type='submit' name='btn-del' title='Töröl'><i class='fa fa-trash trash'></i></button>
                    </form>
                </td>
            </tr>
            HTML;
}

$html = <<<HTML
        <h1>Könyvek</h1>
        <h3>Szűrés</h3>
        <form method='get' action='/books'>
            $iroSelect
            $kiadoSelect
            $kategoriaSelect
            <button type="submit" title="Szűrés">Szűrés</button>
        </form>
        <table id='admin-books-table' class='admin-books-table'>
            <thead>
                <tr>
                    <th>ISBN</th>
                    <th>Író</th>
                    <th>Cím</th>
                    <th>Kategória</th>
                    <th>Ár</th>
                    <th>Kiadó</th>
                    <th>Leírás</th>
                    <th>Átlag értékelés</th>
                    <!-- <th>Borító</th> -->
                    <th>
                        <form method='post' action='/books/create'>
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
