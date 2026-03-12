<?php

use App\Events\PrivateNotification;
use App\Events\PublicMessage;
use App\Http\Controllers\AdministrativeController;
use App\Http\Controllers\AreaAdmin;
use App\Http\Controllers\AudienceController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DirectionController;
use App\Http\Controllers\DocumentController;
use App\Http\Controllers\FloorsController;
use App\Http\Controllers\GenderController;
use App\Http\Controllers\LevelController;
use App\Http\Controllers\ManageController;
use App\Http\Controllers\ManageSubjects;
use App\Http\Controllers\Mecontroller;
use App\Http\Controllers\NacionalityController;
use App\Http\Controllers\PoliceRankController;
use App\Http\Controllers\PvcController;
use App\Http\Controllers\SectionController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\ThingsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VisitanteController;
use App\Http\Resources\DocumentResource;
use App\Http\Resources\PvcResource;
use App\Models\Manage_subject;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Broadcast::routes( [ 'middleware' => [ 'api', 'auth:api' ]]);

Route::middleware(['auth:api', 'jwt.auth'])->post('/broadcasting/auth', function(){
  return Broadcast::auth(request());
});

Route::get('/teste', function () {
  return response()->json(['message' => 'API funcionando!']);
});


Route::get('/send-message', function () {
  broadcast(new PublicMessage('Olá,  Austin Edmar!'));
  return 'Mensagem enviada via Reverb!';
});

Route::get('/privado', function () {
  $manage = Manage_subject::get(); // Isso já é uma Collection

  $id = Auth::id();
  $user = User::find($id);
// $user = Auth::id();
  broadcast(new PrivateNotification($user, $manage))->toOthers();
  return "Enviado !". $user;
});




Route::prefix('v1')->group(function(){


   /*  Route::get('teste', function () {
      return response()->json(['message' => 'API funcionando!']);
    }); */
  
    Route::post('login', [AuthController::class, 'login']);

    Route::post('register', [AuthController::class, 'register']);
    //Route::get('administrative', [AdministrativeController::class, 'index']);
   
    /* depois de se registrar preciso ir verificar a conta */
    Route::post('verify-email', [AuthController::class, 'verifyEmail']);
        /* listagem dropdown */
        Route::get('police', [PoliceRankController::class, 'index']);
      /*   Route::get('level', [LevelController::class, 'index']); */
        
      Route::get('direction', [DirectionController::class, 'index']);
      Route::post('direction', [DirectionController::class, 'store']);
      Route::put('direction/{id}', [DirectionController::class, 'update']);
      Route::delete('direction/{id}', [DirectionController::class, 'destroy']);
      Route::get('floor', [FloorsController::class, 'index']);
        Route::get('department', [DepartmentController::class, 'index']);
        Route::get('section', [SectionController::class, 'index']);
        
        Route::get('gender', [GenderController::class, 'index']);

        Route::get('things', [ThingsController::class, 'index']);

        Route::get('nacionality', [NacionalityController::class, 'index']);
       
        Route::get('users', [UserController::class, 'index']);
        Route::get('users/{id}', [UserController::class, 'show']);
        Route::post('users', [UserController::class, 'store']);
        Route::put('users/{user}', [UserController::class, 'update']);
        Route::delete('users/{user}', [UserController::class, 'destroy']);
        

        Route::get('document', [DocumentController::class, 'index']);
       /*  Route::get('status', [StatusController::class, 'index']); */
       Route::get('pvc', [PvcController::class, 'index']);
       /* recuperar senha, vai enviar email, e e add campo em resetpassord */
       Route::post('forgot-password', [AuthController::class, 'forgotPassword']);

       Route::post('reset-password', [AuthController::class, 'resetPassword']);


       Route::prefix('me')->group(function(){

        Route::get('', [Mecontroller::class, 'index']);

        Route::put('', [MeController::class, 'update']);
    });

    /* ar */
    Route::prefix('areaadmin')->group(function(){

     // Route::apiResource('administratives', AdministrativeController::class);
     
      Route::get('', [AdministrativeController::class, 'index']);
      Route::get('manage', [AdministrativeController::class, 'adminarea']);

      
      
      Route::post('store', [AdministrativeController::class, 'store']);
      Route::put('update/{id}', [AdministrativeController::class, 'update']);
      Route::delete('/{id}', [AdministrativeController::class, 'destroy']);

  });
  
    Route::prefix('manage')->group(function(){


      Route::get('', [ManageController::class, 'index']);
     
      Route::get('/{id}', [ManageController::class, 'show']);

      Route::post('store', [ManageController::class, 'store']);

      Route::put('/update/{manageId}', [ManageController::class, 'update']);

      Route::delete('/{manageId}',[ManageController::class,'destroy']);

      Route::put('/{aproveId}',[ManageController::class,'aprove']);

      Route::post('store', [ManageController::class, 'store']);

      Route::post('fetch-data', [ManageController::class, 'fetchData']); // refugiado

      Route::get('fetch-data-bi', [ManageController::class, 'fetchDataBi']);

      Route::post('check-card', [ManageController::class, 'checkCard']);

     Route::post('checkNumberCascade', [ManageController::class, 'checkNumberCascade']);

     // Route::post('/check-visa', [ManageController::class, 'checkVisa']);


  });


  Route::apiResource('audiences', AudienceController::class);



  Route::prefix('visitor')->group(function(){

    Route::get('', [VisitanteController::class, 'index']);

    Route::get('/{id}', [VisitanteController::class, 'show']);

    Route::post('find-by-doc', [VisitanteController::class, 'findDoc']);

    Route::post('/estrangeiro', [VisitanteController::class, 'getEstrangeiro']);

    Route::post('store', [VisitanteController::class, 'store']);

    Route::put('{visitorId}', [VisitanteController::class, 'update']);

    Route::delete('{visitorId}', [VisitanteController::class, 'destroy']);

   Route::patch('{search}', [VisitanteController::class, 'search']);



});

Route::prefix('dashboard')->group(function(){
Route::get('', [DashboardController::class, 'Dashboard']);
Route::get('areaadmin', [DashboardController::class, 'AreaAdmin']);


});


});


