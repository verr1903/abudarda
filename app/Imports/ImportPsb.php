<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;
use App\Models\formpsb;

class ImportPsb implements ToCollection, ToModel
{
    private $current = 0;
    /**
     * @param Collection $collection
     */
    public function collection(Collection $collection)
    {
        //
    }
    public function model(array $row)
    {
        $this->current++;
        if ($this->current > 1) {
            $psb = new formpsb;
            $psb->tahap1=$row[39];
            $psb->tahap2=$row[40];
            $psb->save();
        }
    }
}
