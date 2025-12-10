<?php

namespace App\Http\Controllers;

use App\Models\Program;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // 10 program terbaru untuk tabel utama
        $programs = Program::with('category')->latest()->take(10)->get();

        // Hitung jumlah program per status
        $pendingCount = Program::where('status', 'pending')->count();
        $processCount = Program::where('status', 'process')->count();
        $finishedCount = Program::where('status', 'finished')->count();

        // Program yang due date dalam 7 hari ke depan
        $upcomingPrograms = Program::with('category')
            ->whereNotNull('due_date')
            ->whereBetween('due_date', [Carbon::now(), Carbon::now()->addDays(7)])
            ->get();

        return view('dashboard', compact(
            'programs', 
            'pendingCount', 
            'processCount', 
            'finishedCount', 
            'upcomingPrograms'
        ));
    }
}
