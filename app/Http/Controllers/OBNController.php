<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OBNController extends Controller
{
    public function dashboard(){
        return view('role.obn.dashboard');
    }

    public function pending(){
        return view('role.obn.pending-distribute');
    }
}
