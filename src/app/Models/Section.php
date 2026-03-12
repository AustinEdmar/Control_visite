<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    use HasFactory;


    protected $guarded = [
    ];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function user()
    {
        return $this->hasMany(User::class);
    }

    public function floor()
    {
        return $this->belongsTo(Floor::class);
    }

    public function administratives()
    {
        return $this->belongsToMany(Administrative::class, 'administrative_section');
    }
    
}
