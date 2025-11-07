<?php

namespace App\Models;

use App\Traits\CommonQueryScopes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Project extends Model
{
    use HasFactory ,SoftDeletes ,CommonQueryScopes;

     protected $fillable=[
        'id',
        'title',
        'description',
        'start_date',
        'end_date',
        'created_by',
        'created_at',
        'updated_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}
