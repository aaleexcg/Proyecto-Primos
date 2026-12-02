<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class GonzyController extends Controller
{
    public function index()
{
    return view('gonzy', ['titulo' => 'Proyecto Primos']);
}
}
