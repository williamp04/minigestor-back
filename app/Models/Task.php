<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Str;
use App\Models\User; // ✅ IMPORT CRÍTICO

class Task extends Model
{
    use HasFactory;

    protected static function booted()
    {
        static::creating(function ($task) {
            $task->uuid = (string) Str::uuid();
            $task->task_status ??= self::TASK_STATUS_PENDING;
        });
    }

    public const TASK_STATUS_PENDING = 'pending';
    public const TASK_STATUS_IN_PROGRESS = 'in_progress';
    public const TASK_STATUS_DONE = 'done';

    protected $fillable = [
        'title',
        'description',
        'status',
        'task_status',
        'user_creator',
        'user_assigned',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    public function creator()
    {
        return $this->belongsTo(User::class, 'user_creator');
    }

    public function assigned()
    {
        return $this->belongsTo(User::class, 'user_assigned');
    }
}
