<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MagazijnModel;

class MagazijnController extends Controller
{
    protected $magazijnModel;

    public function __construct(MagazijnModel $magazijnModel)
    {
        $this->magazijnModel = $magazijnModel;
    }

    public function index()
    {
        $rows = $this->magazijnModel->getOverzicht();
        return view('magazijn.index', compact('rows'));
    }

    public function getAllergeen($id)
    {
        $product = $this->magazijnModel->getProductById($id);
        $allergenen = $this->magazijnModel->getAllergeenById($id);
        return view('magazijn.allergeen', compact('product', 'allergenen'));
    }

      public function getLeverancierInfo(int $id)
    {
        $leveranties = $this->magazijnModel->getLeverancierInfo($id);

        return view('magazijn.leverancier', compact('leveranties'));
    }

}

?>
