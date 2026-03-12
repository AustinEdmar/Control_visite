<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Audience extends Model
{
    use HasFactory;

    protected $table = 'audience';
    
    protected $fillable = [
        
        'consulting_date',
        'from_at',
        'consulting_status',
        'consulting_description',
        'email',
        'is_online',
        'meeting_link',
        'meeting_room',
        'user_id',
        'visitor_id'
    ];

    protected $casts = [
        'consulting_date' => 'datetime',
        'is_online' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function visitor()
    {
        return $this->belongsTo(Visitor::class);
    }
}
