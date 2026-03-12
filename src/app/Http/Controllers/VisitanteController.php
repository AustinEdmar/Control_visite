<?php

namespace App\Http\Controllers;

use App\Http\Requests\VisitorRequest;
use App\Http\Requests\VisitorUpdateRequest;
use App\Http\Resources\VisitanteResource;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class VisitanteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api')->except(['findDoc']);
    }

    public function index()
    {
        $visitor = Visitor::orderBy('id', 'DESC')->with('nacionality', 'document')->get();

        return VisitanteResource::collection($visitor);
    }



    public function findDoc(Request $request)
{
    
    $docNumber = $request->get('doc_number');

    if (!$docNumber) {
        return response()->json([
            'message' => 'Número do documento não fornecido.'
        ], 400);
    }

    $visitor = Visitor::where('doc_number', $docNumber)->first();

    if (!$visitor) {
        return response()->json([
            'message' => 'Visitante não encontrado.'
        ], 404);
    }

    return new VisitanteResource($visitor);
}




    public function search()
    {
        $visitors = Visitor::query();
        if(request('search')){
           return $visitors->where('name', 'LIKE', "%". request('search') . "%" )
            ->orderBy('id', 'desc')->get();
        } else {
            return $visitors->orderBy('id', 'desc')->get();
        }

    

    }

    public function store(Request $request)
    {

        \Log::info($request->all());
        

        $input = $request->all();
        $visitors = Visitor::create($input);

       return new VisitanteResource($visitors);

    }

    public function show($id)
    {
        return new VisitanteResource(Visitor::findOrFail($id));
    }

    public function update(Visitor $visitorId, VisitorUpdateRequest $request)
    {
        $input = $request->validated();
       /*  if(!empty($input['password'])){
            $input['password'] = bcrypt($input['password']);
       } */
        $visitorId->fill($input);
        $visitorId->save();
           // dd($visitorId);
           return new VisitanteResource($visitorId->fresh());
    }

    public function destroy(Visitor $visitorId)
    {
        $visitorId->delete();
    }

    public function getEstrangeiro(Request $request)
    {




            $search = $request->numero;

            $responseMovimento = Http::withBasicAuth('sme@gov.ao','Passw0rd!')->get('http://192.168.1.74/api/NumeroDocumentoMovimentos',
            [
            /* E33860474 */
             'numero'=>$search,
           // 'numero'=>'E33860474',
            ]

           );

           return $responseMovimento->json();

          // return new VisitanteResource($responseMovimento);


    }
}
