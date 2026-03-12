<?php

namespace App\Http\Controllers;

use App\Http\Resources\PvcResource;
use App\Models\Pvc;
use Illuminate\Http\Request;

class PvcController extends Controller
{
    public function index()
    {
        $pvc = Pvc::get();
        return PvcResource::collection($pvc);
    }
}
