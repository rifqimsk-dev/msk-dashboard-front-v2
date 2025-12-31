<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;

class ProfilingUnitEntry extends Controller
{
    public function index()
    {
        $title = "Profiling Unit Entry";
        $tahun = '';
        $bulan = '';
        return view('dashboard.profiling.index', compact('title','bulan','tahun'));
    }

    public function view(Request $request)
    {
        $title = "Profiling Unit Entry";
        try {
            $tahun = decrypt($request->tahun);
            $bulan = decrypt($request->bulan);
        } catch (DecryptException $e) {
            abort(403, 'Parameter tidak valid');
        }
        return view('dashboard.profiling.view', compact('title','tahun','bulan'));
    }
}
