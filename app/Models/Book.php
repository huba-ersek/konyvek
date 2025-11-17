<?php

namespace App\Models;

class Book extends Model
{
    public string $cim = "";
    //public string $borito = "";
    public float $ar = 0.0;
    public string $leiras = "";

    public int $iro_id = 0;
    public int $kiado_id = 0;
    public int $kategoria_id = 0;

    public string $iro = "";
    public string $kiado = "";
    public string $kategoria = "";
    public float $atlag = 0.0;

    protected static $table = "konyv";
    protected static $idName = "isbn";
    protected static $idAutoIncrement = false;
    protected static $foreignFields = ["iro", "kiado", "kategoria", "atlag"];

    public function __construct(
        string $cim = "",
        //string $borito = ""
        float $ar = 0.0,
        string $leiras = "",
        int $iro_id = 0,
        int $kiado_id = 0,
        int $kategoria_id = 0
    ) {
        parent::__construct();
        $this->cim = $cim;
        //$this->borito = $borito;
        $this->ar = $ar;
        $this->leiras = $leiras;
        $this->iro_id = $iro_id;
        $this->kiado_id = $kiado_id;
        $this->kategoria_id = $kategoria_id;
    }

    protected function setForeignFields()
    {
        $iro = new Author();
        $this->iro = $iro->find($this->iro_id)?->nev ?? "";

        $kategoria = new Category();
        $this->kategoria = $kategoria->find($this->kategoria_id)?->nev ?? "";

        $kiado = new Publisher();
        $this->kiado = $kiado->find($this->kiado_id)?->nev ?? "";
        
        $ertekeles = new Rate();
        $this->atlag = $ertekeles->averageRating($this->cim);
    }
}
