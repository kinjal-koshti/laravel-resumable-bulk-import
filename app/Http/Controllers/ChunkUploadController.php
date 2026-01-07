<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\Upload\ChunkUploadService;

class ChunkUploadController extends Controller
{
    public function upload(Request $request, ChunkUploadService $service)
    {
        return response()->json(
            $service->handle($request)
        );
    }
}
