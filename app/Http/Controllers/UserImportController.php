<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\Csv\UserCsvImportService;

class UserImportController extends Controller
{
    public function index()
    {
        return view('users.import');
    }
    public function import(Request $request, UserCsvImportService $service)
    {
        $request->validate([
            'csv' => 'required|file|mimes:csv,txt'
        ]);

        return response()->json(
            $service->import($request->file('csv')->getPathname())
        );
    }
}
