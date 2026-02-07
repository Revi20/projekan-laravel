<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class mhsController extends Controller
{
    public function index()
    {
        $mhs = "revi";
        return view('mhs/index', compact('mhs'));
    }

    public function show(){
        $mhs = ['revi','nur','fadillah'];
        return view('mhs/show', compact('mhs'));
    }
}