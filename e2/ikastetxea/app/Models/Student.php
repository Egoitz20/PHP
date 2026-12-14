<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Student extends Model
{

    use HasFactory;

    //public $timestamps = false;
    // columnas que se pueden rellenar con Group::create([...])
    protected $fillable = ['name', 'surnames', 'age', 'group_id'];

    public function group(): BelongsTo
    {
        return $this->belongsTo(Group::class);
    }
}
