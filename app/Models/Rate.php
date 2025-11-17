<?php

namespace App\Models;

class Rate extends Model
{
    public int $isbn = 0;
    public int $ertekeles = 0;
    public ?Book $konyv = null;
    protected static $table = "ertekeles";
    protected static $foreignFields = ["konyv"];

    public function __construct(int $isbn = 0, int $ertekeles = 0)
    {
        parent::__construct();
        $this->isbn = $isbn;
        $this->ertekeles = $ertekeles;
    }

    protected function setForeignFields()
    {
        $book = new Book();
        $this->konyv = $book->find($this->isbn);
    }

    public function averageRating(string $cim)
    {
        $results = $this->db->execSql("SELECT AVG(ertekeles) AS atlag FROM ertekeles JOIN konyv ON konyv.isbn = ertekeles.isbn WHERE konyv.cim = :cim",
            ['cim' => $cim]);
        return $results[0]['atlag'];
    }
}
