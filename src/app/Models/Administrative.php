<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Administrative extends Model
{

    protected $table = 'administrative';
    use HasFactory;

    protected $guarded = [];

    public function users()
{
    return $this->hasMany(User::class);
}
   
     // Cada administrativo pertence a uma direção
     public function direction()
     {
         return $this->belongsTo(Direction::class);
     }
 
     // Muitos-para-muitos com departamentos
    /*  public function departments()
     {
         return $this->belongsToMany(Department::class, 'administrative_department');
     } */
 
     // Muitos-para-muitos com seções
     /* public function sections()
     {
         return $this->belongsToMany(Section::class, 'administrative_section');
     } */

   

    public function manage_subject()
    {
        return $this->hasMany(Manage_subject::class);
    }
}

