<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Program;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = Program::where('is_active', true)
            ->orderBy('sort_order')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $programs,
        ]);
    }

    public function show(Program $program)
    {
        return response()->json([
            'success' => true,
            'data' => $program,
        ]);
    }
}
