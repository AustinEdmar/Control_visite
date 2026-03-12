<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;

class BMAccess extends Model
{
    public function __construct($Login, $Password, $SystemCode, $AuthenticationData) {
        $this->Login = $Login;
        $this->Password = $Password;
        $this->SystemCode = $SystemCode;
        $this->AuthenticationData = $AuthenticationData; 
    }
}