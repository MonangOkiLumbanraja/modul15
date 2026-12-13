<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Position;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $pageTitle = 'Home';

        // Data Grafik 1: Jumlah Karyawan per Posisi (Bar Chart)
        $positions = Position::withCount('employees')->get();
        $positionLabels = $positions->pluck('name');
        $employeeCounts = $positions->pluck('employees_count');

        // Data Grafik 2: Jumlah Karyawan per Kelompok Umur (Doughnut Chart)
        $ageLabels = ['20-29 Tahun', '30-39 Tahun', '40-50 Tahun'];
        $ageCounts = [
            Employee::whereBetween('age', [20, 29])->count(),
            Employee::whereBetween('age', [30, 39])->count(),
            Employee::whereBetween('age', [40, 50])->count(),
        ];

        return view('home', compact(
            'pageTitle',
            'positionLabels',
            'employeeCounts',
            'ageLabels',
            'ageCounts'
        ));
    }
}
