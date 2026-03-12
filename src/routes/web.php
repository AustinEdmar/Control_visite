<?php

use App\Events\Hello;
use App\Events\PrivateNotification;
use App\Models\Manage_subject;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|953 087 656
*/
Route::middleware('auth:api', 'jwt.auth')->post('/broadcasting/auth', function(){
    return Broadcast::auth(request());
  });



Broadcast::routes( [ 'middleware' => [ 'api', 'auth:api' ] ]);

Route::get('/', function () {
    return view('welcome');
});

Route::get('/broadcast', function () {
    broadcast(new Hello());
    return  "Enviado  publico ! ";
});

/* Route::get('/privado', function () {
    // Buscar o usuário autenticado em vez de um usuário fixo
   // $user = auth()->user();
   $user = User::find(1);
    
    if (!$user) {
        return response()->json(['error' => 'Usuário não autenticado'], 401);
    }

    // Buscar dados específicos para este usuário
    $manage = Manage_subject::where('user_id', $user->id)->get();

    broadcast(new PrivateNotification($user, $manage))->toOthers();
    
    return response()->json(['message' => 'Notificação enviada com sucesso']);
}); */

Route::get('/privado', function () {
    $manage = Manage_subject::get(); // Isso já é uma Collection
   // $user = User::find(1);
   $user = Auth::id();
    broadcast(new PrivateNotification($user, $manage))->toOthers();
    return "Enviado !". $user;
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
