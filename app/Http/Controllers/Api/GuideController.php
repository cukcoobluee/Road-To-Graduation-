<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Guide;

class GuideController extends Controller
{
    public function index()
    {
        $guides = Guide::query()
            ->select('id', 'title', 'content')
            ->orderBy('sort_order', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        return response()->json([
            'data' => $guides
        ], 200);
    }
}