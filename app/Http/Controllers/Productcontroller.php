<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    private array $products;

    public function __construct()
    {
        $this->products = [
            'bois' => [
        ['name'=>'Bois sec premium','price'=>'18 000 FCFA','description'=>'Bois bien sec prêt à l’usage','image'=>'bois1.jpg'],
        ['name'=>'Charbon naturel','price'=>'12 000 FCFA','description'=>'Charbon durable','image'=>'charbon.jpg'],
        ['name'=>'Bûches en sacs','price'=>'10 000 FCFA','description'=>'Prêt à brûler','image'=>'buches.jpg'],
        ['name'=>'Stère de bois','price'=>'35 000 FCFA','description'=>'Idéal grandes maisons','image'=>'stere.jpg'],
        ['name'=>'Bois dur compressé','price'=>'22 000 FCFA','description'=>'Chaleur longue durée','image'=>'bois2.jpg'],
    ],

     'vetements' => [
        ['name'=>'Veste hiver','price'=>'22 000 FCFA','description'=>'Ultra chaude','image'=>'veste.jpg'],
        ['name'=>'Pull laine','price'=>'15 000 FCFA','description'=>'Confort maximal','image'=>'pull.jpg'],
        ['name'=>'Bonnet thermique','price'=>'5 000 FCFA','description'=>'Protection tête','image'=>'bonnet.jpg'],
        ['name'=>'Gants chauds','price'=>'8 000 FCFA','description'=>'Anti-froid','image'=>'gants.jpg'],
        ['name'=>'Manteau long','price'=>'30 000 FCFA','description'=>'Style & chaleur','image'=>'manteau.jpg'],
        ['name'=>'Botte de neige','price'=>'30 000 FCFA','description'=>'Style & chaleur','image'=>'botte.jpg'],
    ],

        ];
    }

    public function home()
    {
        return view('home', ['products' => $this->products]);
    }

    public function index()
    {
        return view('products.index', ['products' => $this->products]);
    }
}
