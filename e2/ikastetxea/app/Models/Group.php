<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Group extends Model
{

    use HasFactory;
    //public $timestamps = false;

    // columnas que se pueden rellenar con Group::create([...])
    protected $fillable = ['name'];

    // Relacion: un grupo tiene muchos alumnos
    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }
}
