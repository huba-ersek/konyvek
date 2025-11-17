<?php

namespace App\Models;

class Publisher extends Model
{
    public string $nev = "";
    protected static $table = "kiado";

    public function __construct(string $nev = "")
    {
        parent::__construct();
        $this->nev = $nev;
    }
}
