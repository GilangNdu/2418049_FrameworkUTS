<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\news;

class Berandacontroller extends Controller
{
   public function index(){
      
      $item = news::all();
      return view ('Beranda.index', compact('item'));
   }
}
