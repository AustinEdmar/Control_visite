<?php

namespace App\Http\Controllers;

use App\Http\Resources\AdminAreaResource;
use App\Http\Resources\DashboardResource;
use App\Models\Administrative;
use App\Models\Manage_subject;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function Dashboard(){

       

        $manage = Manage_subject::orderBy('id', 'DESC')->with([ 'visitor', 'thing','progress', 'visitor.nacionality', 'administrative'])->get(); 
        
        return DashboardResource::collection($manage);
    }



    public function AreaAdmin(){

            $administratives = Administrative::get();

            return AdminAreaResource::collection($administratives);
            
        
    }

}
