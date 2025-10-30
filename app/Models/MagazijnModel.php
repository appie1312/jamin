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

    public function getAllergeenById(int $magazijnId)
    {
        return DB::select('
            SELECT a.Naam, a.Omschrijving
            FROM Allergeen a
            JOIN ProductPerAllergeen ppa ON a.Id = ppa.AllergeenId
            JOIN Magazijn m ON m.ProductId = ppa.ProductId
            WHERE m.Id = ?
            ORDER BY a.Naam
        ', [$magazijnId]);
    }

    public function getLeverancierInfo(int $productId)
    {
        return DB::select('CALL sp_GetLeverancierInfo(?)', [$productId]);
    }

    public function getProductById(int $magazijnId)
    {
        $results = DB::select('
            SELECT p.Naam, p.Barcode, m.VerpakkingsEenheid, m.AantalAanwezig 
            FROM Magazijn m
            JOIN Product p ON m.ProductId = p.Id
            WHERE m.Id = ?
        ', [$magazijnId]);
        return $results ? $results[0] : null;
    }
}
