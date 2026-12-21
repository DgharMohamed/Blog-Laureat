<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\CalculatriceService;

class SommeController extends Controller
{
    private CalculatriceService $calculatriceService;
    public function __construct(CalculatriceService $calculatriceService){
        $this->calculatriceService = $calculatriceService;
    }
    public function calculer(int $x , int $y ){
        $somme = $this->calculatriceService->somme($x, $y);
            return view('somme', [
                'x' => $x,
                'y' =>$y,
                'somme' => $somme,
            ]);
        

    }
}
