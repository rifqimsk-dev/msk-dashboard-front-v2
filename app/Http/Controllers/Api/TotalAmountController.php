<?php

namespace App\Http\Controllers\Api;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class TotalAmountController extends Controller
{
    public function index(Request $request)
    {
        // Validasi request
        $validated = $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year'  => 'required|integer|min:2000|max:2100',
        ]);

        $month = $validated['month'];
        $year  = $validated['year'];

        // tanggal awal bulan
        $startCurrent = Carbon::create($year, $month, 1)->startOfDay();
        $endCurrent   = (clone $startCurrent)->addMonth();

        // bulan sebelumnya
        $startPrev = (clone $startCurrent)->subMonth();
        $endPrev   = (clone $startCurrent);

        $result = DB::selectOne("
            SELECT
                SUM(CASE
                    WHEN SaleOrderdate >= ? AND SaleOrderdate < ?
                    THEN TotalAmount ELSE 0
                END) AS bulan_sekarang,
                SUM(CASE
                    WHEN SaleOrderdate >= ? AND SaleOrderdate < ?
                    THEN TotalAmount ELSE 0
                END) AS bulan_sebelumnya
            FROM rmsk17
        ", [
            $startCurrent,
            $endCurrent,
            $startPrev,
            $endPrev
        ]);


        return response()->json([
            'total_amount'            => (int) ($result->bulan_sekarang ?? 0),
            'total_amount_sebelumnya' => (int) ($result->bulan_sebelumnya ?? 0),
        ]);
    }
}
