<?php

namespace App\Models;

class Author extends Model
{
    public string $nev = "";
    public string $szul_datum = "";
    public string $info = "";
    protected static $table = "iro";

    public function __construct(string $nev = "", string $szul_datum = "", string $info = "")
    {
        parent::__construct();
        $this->nev = $nev;
        $this->szul_datum = $szul_datum;
        $this->info = $info;
    }
}
