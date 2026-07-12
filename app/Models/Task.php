<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\TaskTimeLog;

class Task extends Model
{

    protected $fillable = [

        'user_id',
        'title',
        'description',
        'due_date',
        'priority',
        'status',
        'tags'

    ];


    protected $casts = [
        'due_date' => 'date',
        'tags' => 'array'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function timeLogs()
    {
        return $this->hasMany(TaskTimeLog::class);
    }

}