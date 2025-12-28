<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    // 代入していいものはfillable
    protected $fillable = [
        'title',
        'is_done',
        'due_date'
    ];




}
