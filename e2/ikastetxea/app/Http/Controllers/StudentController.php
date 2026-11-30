<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(Request $request): View
    {
        $ikasleak = $this->getIkasleak();

        // Comprueba si en la URL viene el parámetro 'adinMax' (por ejemplo: /ikasleak?adinMax=21)
        // y que no esté vacío (para evitar que al enviar el campo en blanco se filtre por 0).
        if ($request->has('adinMax') && $request->input('adinMax') !== null && $request->input('adinMax') !== '') {
            // Obtiene el valor de 'adinMax' de la petición y lo convierte a número entero (int).
            $adinMax = (int) $request->input('adinMax');

            // array_filter() recorre todo el array $ikasleak y devuelve un nuevo array
            // solo con los elementos en los que la función devuelva true.
            $ikasleak = array_filter(
                $ikasleak,
                // Función flecha (fn): recibe cada alumno ($ikaslea) y devuelve true (bool)
                // si su edad ('adina') es menor o igual que $adinMax; si es false, lo descarta.
                fn (array $ikaslea): bool => $ikaslea['adina'] <= $adinMax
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
    }
}
