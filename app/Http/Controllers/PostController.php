<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
   public function showUser(){
    return '<h1>Fares Hatab</h1>';
   }
   public function EditUser(){
    return view('EditUser');
   }
}
