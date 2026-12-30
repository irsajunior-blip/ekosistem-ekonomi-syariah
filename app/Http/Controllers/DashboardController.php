<?php
namespace App\Http\Controllers;

use App\Support\DatabaseStatus;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $riwayat = collect();
        if (DatabaseStatus::configured()) {
            try {
                $riwayat = $request->user()->zakatCalculations()->latest()->take(10)->get();
            } catch (\Throwable $e) {
                $riwayat = collect();
            }
        }
        return view('dashboard.index', ['user' => $request->user(), 'riwayat' => $riwayat]);
    }
}
