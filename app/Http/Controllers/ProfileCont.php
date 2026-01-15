<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileCont extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke()
    {        
        return "<h1>This is Invoke Controller</h1>";
    }
}
