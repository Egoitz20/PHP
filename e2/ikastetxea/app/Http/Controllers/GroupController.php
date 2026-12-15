<?php

namespace App\Http\Controllers;

use App\Models\Group;
use Illuminate\View\View;

class GroupController extends Controller
{
    public function index(): View
    {
        // withCount('students') usa la relación students() del modelo Group para contar
        // cuántos alumnos tiene cada grupo y añade automáticamente la propiedad 'students_count'
        $taldeak = Group::withCount('students')->get();

        return view('taldeak.taldeak', ['taldeak' => $taldeak]);
    }

    public function show(string $id): View
    {
        // with('students') carga el grupo junto con todos sus alumnos en una sola consulta (Eager Loading)
        // findOrFail($id) busca el grupo por su ID o lanza un 404 si no existe
        $taldea = Group::with('students')->findOrFail($id);

        return view('taldeak.talde', ['taldea' => $taldea]);
    }

}
