<?php

namespace App\Models;

class Category extends Model
{
    public string $nev = "";
    protected static $table = "kategoria";

    public function __construct(string $nev = "")
    {
        parent::__construct();
        $this->nev = $nev;
    }
}
