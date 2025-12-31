<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TrendController extends Controller
{
    public function index()
    {
         $title = "Daily Unit Entry Trend Dashboard";
        $tahun = '';
        $bulan = '';
        return view('dashboard.trend.index', compact('title','bulan','tahun'));
    }
}
