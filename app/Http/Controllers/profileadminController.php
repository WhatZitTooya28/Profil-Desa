<?php

namespace App\Http\Controllers;

use DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class profileadminController extends Controller
{
    public function index()
    {

        return view('fruitaa.content.profile');
    }
}