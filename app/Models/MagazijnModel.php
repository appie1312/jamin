<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class MagazijnModel extends Model
{
    protected $table = 'Magazijn';  
    protected $primaryKey = 'Id';


    public function getOverzicht()
    {
        return DB::select('CALL sp_GetMagazijnOverzicht()');
    }

    public function getAllergeenById(int $allergeenId)
    {
        return DB::select('CALL sp_GetAllergeenById(?)', [$allergeenId]);
    }

    public function getLeverancierInfo(int $leverancierId)
    {
        return DB::select('CALL sp_GetLeverancierInfo(?)', [$leverancierId]);
    }
}
