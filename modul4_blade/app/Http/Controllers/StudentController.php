<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        $students = [
            [
                'name' => 'Fatur Arturo',
                'major' => 'Informatika',
                'age' => 22,
                'courses' => ['PABW', 'PBO', 'Statistika']
            ],
            [
                'name' => 'Fikri Susanto',
                'major' => 'Sistem Informasi',
                'age' => 21,
                'courses' => ['UI/UX', 'PBO', 'Kewirausahaan']
            ],
            [
                'name' => 'Azhar Jamaludin',
                'major' => 'Teknologi Informasi',
                'age' => 23,
                'courses' => []
            ],
        ];

        return view('students.index', compact('students'));
    }
}
