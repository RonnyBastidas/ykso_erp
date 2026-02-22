<?php

namespace App\Http\Controllers;

use App\Services\AppService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        try {
            return view('home.index');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
}
