<?php

namespace App\Http\Controllers;

class MenuController extends Controller
{
   public function index()
{
    $menus = [
        ['nama' => 'Cappuccino', 'harga' => 25000, 'gambar' => 'images/menu/cappuccino.jpg'],
        ['nama' => 'Brownies Choco', 'harga' => 20000, 'gambar' => 'images/menu/brownies.jpg'],
        ['nama' => 'French Fries', 'harga' => 18000, 'gambar' => 'images/menu/fries.jpg'],
        ['nama' => 'Iced Latte', 'harga' => 23000, 'gambar' => 'images/menu/latte.jpg'],
    ];
    return view('menu.index', compact('menus'));
}

}
