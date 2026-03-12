<?php

namespace App\Http\Controllers;

use App\Events\Hello;
use App\Events\PrivateNotification;
use App\Events\PublicMessage;
use App\Http\Requests\ManageRequest;
use App\Http\Resources\ManageResource;
use App\Http\Resources\ManageSubjectResource;
use App\Http\Resources\UserResource;
use App\Models\Manage_subject;
use App\Models\Visitor;
use App\models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\services\BMAccess;
use PHPUnit\TextUI\Help;
use SoapClient;

class ManageController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:api');
    }

    public function index()
    {

        

        //retornar todas as todos que pertencem ao usuario logado
       $user = Auth::id();

       $manage = Manage_subject::Where('by', $user)->orderBy('id', 'DESC')->with(['administrative','visitor', 'thing', 'progress','visitor.nacionality', 'visitor.document'])->get();
      
       
       return ManageResource::collection($manage);




    }

   
   

    public function store(ManageRequest $request)
{
    $input = $request->validated();

    // Salvar o novo registro no banco
    $manage = Manage_subject::create([
        'object_left' => $input['object_left'],
        'motive' => $input['motive'],
        'by' => Auth::id(),
        'pvc_id' => $input['number_pvc'],
        'progress_id' => 1,
        'administrative_id' => $input['administrative_id'],
        'user_name' => $input['user_name'],
        'visitor_id' => $input['visitor_id'],
        'thing_id' => 1
    ]);
    $id = Auth::id();
    $user = User::find($id);

   
    

    //broadcast(new PrivateNotification($user, $manage));
    broadcast(new PrivateNotification($manage, $user))->toOthers();
    
    

    return new ManageResource($manage);
}


    public function show($id)
    {
       // return new ManageResource(Manage_subject::findOrFail($id)->with(['user', 'visitor']));
       //12222222222 vou criar outro resourse
        return new ManageResource(Manage_subject::findOrFail($id)->load('user','visitor', 'pvc','progress', 'thing'));

       


    }

    public function update(Manage_subject $manageId, Request $request)
    {

        
        $input = $request->all();
      
        $manageId->fill($input);
        $manageId->save();
           // dd($manageId);
         broadcast(new PublicMessage($manageId));
        return new ManageResource($manageId->fresh());
           
    }

    public function destroy(Manage_subject $manageId)
    {
        $manageId->delete();
    }

    public function aprove($aproveId)
    {

       $manageId = Manage_subject::findOrFail($aproveId);

        $manageId->fill([
            'progress_id' => 2,
        ]);


        $manageId->save();
           // dd($manageId);
          
           $visitor = Visitor::find($manageId->visitor_id);
           $manage = Manage_subject::find($manageId->id); 
           broadcast(new PublicMessage($manage));
          
           return new ManageResource($manageId->fresh()->load('progress'));

    }


public function checkNumberCascade(Request $request) 
{
    $numero = $request->input('SearchNumber');

    if (!$numero) {
        return response()->json(['error' => 'O parâmetro "SearchNumber" é obrigatório.'], 400);
    }

    // Lista de URLs para procurar na ordem
    $urls = [
        ['url' => 'http://192.168.1.39/api/ArquivoCartaoNumero', 'auth' => true, 'method' => 'POST'],
        ['url' => 'http://192.168.1.39/api/VisaArquivadoNumero', 'auth' => true, 'method' => 'POST'],
        ['url' => 'http://192.168.1.39/api/RefugiadoNumeroPessoal', 'auth' => true, 'method' => 'POST'],
        ['url' => 'http://192.168.1.36/api/testeBI', 'auth' => false, 'method' => 'GET'], // último sem auth
    ];

    foreach ($urls as $endpoint) {
        try {
            if ($endpoint['auth']) {
                // Autenticado e POST
                $response = Http::withBasicAuth('dti@hotmail.com', 'Password!')
                    ->post($endpoint['url'], ['numero' => $numero]);
            } else {
                // Sem auth e GET
                $response = Http::get($endpoint['url'], ['bi' => $numero]);
            }

            // Decodifica a resposta
            $resultado = $response->json();

            // Verifica se veio algo válido
            if ($response->successful() && !empty($resultado)) {
                return response()->json($resultado);
            }

        } catch (\Exception $e) {
            // Ignora erros e tenta o próximo endpoint
            continue;
        }
    }

    // Se não encontrou em nenhum endpoint
    return response()->json(['message' => 'Nada encontrado'], 404);
}






    /* cartoes */


}
