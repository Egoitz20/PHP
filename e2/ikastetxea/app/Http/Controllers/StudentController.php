<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    /*  public function index(Request $request): View
    {
        $ikasleak = $this->getIkasleak();

        if ($request->has('adinMax')) {
            $adinMax = $request->input('adinMax');

            // array_filter() recorre todo el array $ikasleak y devuelve un nuevo array
            // solo con los elementos en los que la función devuelva true.
            $ikasleak = array_filter(
                $ikasleak,
                // Función flecha (fn): recibe cada alumno ($ikaslea) y devuelve true (bool)
                // si su edad ('adina') es menor o igual que $adinMax; si es false, lo descarta.
                fn(array $ikaslea): bool => $ikaslea['adina'] <= $adinMax
            );
        }

        return view('ikasleak.ikasleak', ['ikasleak' => $ikasleak]);
    }

    public function show(string $id): View
    {

        // $id aldagai erabili...
        // Bista bueltatu.
        $ikaslea = collect($this->getIkasleak())->firstWhere('id', $id);

        return view('ikasleak.ikasle', ['ikaslea' => $ikaslea]);
    }

    public function getIkasleak(): array
    {

        $ikasleak = [
            ['id' => '1', 'izena' => 'Ane', 'adina' => 20],
            ['id' => '2', 'izena' => 'Unai', 'adina' => 22],
            ['id' => '3', 'izena' => 'Maite', 'adina' => 19],
            ['id' => '4', 'izena' => 'Gorka', 'adina' => 21],
            ['id' => '5', 'izena' => 'Leire', 'adina' => 23],
            ['id' => '6', 'izena' => 'Iker', 'adina' => 20],
            ['id' => '7', 'izena' => 'Amaia', 'adina' => 21],
            ['id' => '8', 'izena' => 'Eneko', 'adina' => 22],
            ['id' => '9', 'izena' => 'Ainhoa', 'adina' => 19],
            ['id' => '10', 'izena' => 'Jon', 'adina' => 23],
        ];

        return $ikasleak;
    } */

    public function index(Request $request): View
    {
        // Iniciamos una consulta sobre el modelo Student (tabla 'students') sin ejecutarla todavía
        $query = Student::query();

        // Comprobamos si el usuario ha enviado el filtro 'adinMax' con algún valor
        if ($request->filled('adinMax')) {
            // Añadimos la condición WHERE age <= adinMax a la consulta SQL
            $query->where('age', '<=', $request->input('adinMax'));
        }

        // Ejecutamos la consulta con ->get() para obtener una colección de objetos Student
        $ikasleak = $query->get();

        return view('ikasleak.ikasleak', ['ikasleak' => $ikasleak]);
    }

    public function show(string $id): View
    {
        // findOrFail() busca el alumno por su ID en la BD; si no existe, devuelve automáticamente un error 404
        $ikaslea = Student::findOrFail($id);

        // Pasamos la variable con el nombre 'ikaslea' (exactamente como la espera la vista ikasle.blade.php)
        return view('ikasleak.ikasle', ['ikaslea' => $ikaslea]);
    }
}
