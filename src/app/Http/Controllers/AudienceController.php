<?php

namespace App\Http\Controllers;

use App\Http\Requests\AudienceRequest;
use App\Http\Resources\AudienceResource;
use App\Models\Audience;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AudienceController extends Controller
{
    public function index(): JsonResponse
    {
        $audiences = Audience::with(['user', 'visitor'])->latest()->get();
        return response()->json($audiences);
    }

    public function store(AudienceRequest $request): JsonResponse
    {
        $audience = Audience::create($request->validated());
        return response()->json($audience, 201);
    }

    public function show(Audience $audience): JsonResponse
    {
        return response()->json($audience->load(['user', 'visitor']));
    }

    public function update(AudienceRequest $request, Audience $audience): JsonResponse
    {
        $audience->update($request->validated());
        return response()->json($audience);
    }

    public function destroy(Audience $audience): JsonResponse
    {
        $audience->delete();
        return response()->json(null, 204);
    }    
   
}
