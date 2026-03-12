<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;
    protected $guarded = [
    ];

    public function user()
    {

       return $this->hasMany(User::class);

    }

    public function section()
    {

       return $this->hasMany(Section::class);

    }


    public function direction()
    {

        return $this->belongsTo(Direction::class);
    }

    public function floor()
    {
        return $this->belongsTo(Floor::class);
    }

    public function administratives()
    {
        return $this->belongsToMany(Administrative::class, 'administrative_department');
    }
}
