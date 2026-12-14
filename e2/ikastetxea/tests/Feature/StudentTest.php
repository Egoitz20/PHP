<?php

use App\Http\Controllers\StudentController;
use App\Models\Student;

// Test 1: Comprueba que la página principal de alumnos (/ikasleak) carga bien y muestra todos sus elementos.
test('Ikasleak orriak taula, fitxa estekak, bilatzailea eta reset esteka erakusten ditu', function () {
    $student1 = Student::factory()->create(['name' => 'Ane', 'surnames' => 'Etxebarria', 'age' => 20]);
    $student2 = Student::factory()->create(['name' => 'Jon', 'surnames' => 'Agirre', 'age' => 23]);

    $response = $this->get(route('student.index'));

    $response->assertOk()
        ->assertViewIs('ikasleak.ikasleak')
        ->assertViewHas('ikasleak')
        ->assertSeeInOrder(['ID', 'Izena', 'Abizenak', 'Adina', 'Fitxa'])
        ->assertSeeText($student1->name)
        ->assertSeeText($student2->name)
        ->assertSee('<a href="'.route('student.show', ['id' => $student1->id]).'">Fitxa</a>', escape: false)
        ->assertSee('<a href="'.route('student.show', ['id' => $student2->id]).'">Fitxa</a>', escape: false)
        ->assertSee('name="adinMax"', escape: false)
        ->assertSee('value="Filtratu"', escape: false)
        ->assertSee('<a href="'.route('student.index').'">Reset</a>', escape: false);
});

// Test 2: Comprueba que el filtro por edad máxima (?adinMax=20) funciona correctamente.
test('Ikasleak adin maximoaren arabera iragazten ditu', function () {
    Student::factory()->create(['name' => 'Ane', 'age' => 20]);
    Student::factory()->create(['name' => 'Maite', 'age' => 19]);
    Student::factory()->create(['name' => 'Unai', 'age' => 22]);
    Student::factory()->create(['name' => 'Jon', 'age' => 23]);

    $response = $this->get(route('student.index', ['adinMax' => 20]));

    $response->assertOk()
        ->assertSeeText('Ane')
        ->assertSeeText('Maite')
        ->assertDontSeeText('Unai')
        ->assertDontSeeText('Jon')
        ->assertSee('value="20"', escape: false);
});

// Test 3: Comprueba qué ocurre cuando ningún alumno cumple el filtro (?adinMax=15).
test('Adin maximoa oso baxua bada ez du ikaslerik erakusten', function () {
    Student::factory()->create(['name' => 'Ane', 'age' => 20]);
    Student::factory()->create(['name' => 'Maite', 'age' => 19]);

    $response = $this->get(route('student.index', ['adinMax' => 15]));

    $response->assertOk()
        ->assertDontSeeText('Ane')
        ->assertDontSeeText('Maite')
        ->assertDontSee('>Fitxa</a>', escape: false);
});

// Test 4: Comprueba que la ficha individual de un alumno muestra sus datos y el enlace para volver.
test('Ikasle baten fitxa orriak bere datuak eta atzera esteka erakusten ditu', function () {
    $student = Student::factory()->create([
        'name' => 'Ane',
        'surnames' => 'Etxebarria',
        'age' => 20,
    ]);

    $response = $this->get(route('student.show', ['id' => $student->id]));

    $response->assertOk()
        ->assertViewIs('ikasleak.ikasle')
        ->assertSeeText('Ikaslearen fitxa')
        ->assertSeeText("ID: {$student->id}")
        ->assertSeeText("Izena: {$student->name}")
        ->assertSeeText("Abizenak: {$student->surnames}")
        ->assertSeeText("Adina: {$student->age}")
        ->assertSee('<a href="'.route('student.index').'">Atzera</a>', escape: false);
});

/* Anticuado (StudentController ya no usa el array fijo de getIkasleak(), ahora usa el modelo Student):
// Test 1: Comprueba que la página principal de alumnos (/ikasleak) carga bien y muestra todos sus elementos.
// - assertOk(): verifica que la respuesta HTTP sea 200 (sin errores).
// - assertViewIs(): comprueba que el controlador carga la vista 'ikasleak.ikasleak'.
// - assertViewHas(): verifica que el controlador pasa la variable 'ikasleak' a la vista.
// - assertSeeInOrder(): comprueba que las cabeceras de la tabla aparecen en ese orden exacto.
// - assertSeeText(): verifica que aparecen los nombres visibles (sin HTML) de los alumnos.
// - assertSee(..., escape: false): busca el HTML exacto de los enlaces 'Fitxa', el input 'adinMax', el botón 'Filtratu' y el enlace 'Reset'.
test('Ikasleak orriak taula, fitxa estekak, bilatzailea eta reset esteka erakusten ditu', function () {
    $response = $this->get(route('student.index'));

    $response->assertOk()
        ->assertViewIs('ikasleak.ikasleak')
        ->assertViewHas('ikasleak')
        ->assertSeeInOrder(['ID', 'Izena', 'Adina'])
        ->assertSeeText('Ane')
        ->assertSeeText('Jon')
        ->assertSee('<a href="'.route('student.show', ['id' => '1']).'">Fitxa</a>', escape: false)
        ->assertSee('<a href="'.route('student.show', ['id' => '10']).'">Fitxa</a>', escape: false)
        ->assertSee('name="adinMax"', escape: false)
        ->assertSee('value="Filtratu"', escape: false)
        ->assertSee('<a href="'.route('student.index').'">Reset</a>', escape: false);
});

// Test 2: Comprueba que el filtro por edad máxima (?adinMax=20) funciona correctamente.
// - assertOk(): verifica que la página responde con código 200.
// - assertSeeText(): confirma que se muestran los alumnos con 20 años o menos.
// - assertDontSeeText(): confirma que NO se muestran los alumnos mayores de 20 años.
// - assertSee('value="20"', escape: false): verifica que el input conserva el número introducido tras filtrar.
test('Ikasleak adin maximoaren arabera iragazten ditu', function () {
    $response = $this->get(route('student.index', ['adinMax' => 20]));

    $response->assertOk()
        ->assertSeeText('Ane')
        ->assertSeeText('Maite')
        ->assertSeeText('Iker')
        ->assertSeeText('Ainhoa')
        ->assertDontSeeText('Unai')
        ->assertDontSeeText('Gorka')
        ->assertDontSeeText('Leire')
        ->assertDontSeeText('Amaia')
        ->assertDontSeeText('Eneko')
        ->assertDontSeeText('Jon')
        ->assertSee('value="20"', escape: false);
});

// Test 3: Comprueba qué ocurre cuando ningún alumno cumple el filtro (?adinMax=15).
// - assertOk(): verifica que la página sigue cargando sin errores (código 200).
// - assertDontSeeText(): confirma que no aparecen alumnos en la tabla.
// - assertDontSee('>Fitxa</a>', escape: false): verifica que no se renderiza ningún enlace 'Fitxa' en la tabla.
test('Adin maximoa oso baxua bada ez du ikaslerik erakusten', function () {
    $response = $this->get(route('student.index', ['adinMax' => 15]));

    $response->assertOk()
        ->assertDontSeeText('Ane')
        ->assertDontSeeText('Maite')
        ->assertDontSee('>Fitxa</a>', escape: false);
});

// Test 4: Comprueba que la ficha individual de un alumno (/ikasleak/1) muestra sus datos y el enlace para volver.
// - assertOk(): verifica que la respuesta HTTP es 200.
// - assertViewIs(): comprueba que el controlador carga la vista 'ikasleak.ikasle'.
// - assertSeeText(): verifica que aparecen el título y los datos del alumno (ID, Izena, Adina).
// - assertSee(..., escape: false): comprueba que está el enlace 'Atzera' apuntando a la ruta 'student.index'.
test('Ikasle baten fitxa orriak bere datuak eta atzera esteka erakusten ditu', function () {
    $response = $this->get(route('student.show', ['id' => '1']));

    $response->assertOk()
        ->assertViewIs('ikasleak.ikasle')
        ->assertSeeText('Ikaslearen fitxa')
        ->assertSeeText('ID: 1')
        ->assertSeeText('Izena: Ane')
        ->assertSeeText('Adina: 20')
        ->assertSee('<a href="'.route('student.index').'">Atzera</a>', escape: false);
});

// Test 5: Comprueba directamente el método getIkasleak() del controlador.
// - expect(...)->toBeArray(): verifica que el valor devuelto es un array.
// - toHaveCount(10): comprueba que el array contiene exactamente 10 alumnos.
// - toHaveKeys(['id', 'izena', 'adina']): verifica que cada alumno tiene esas 3 claves.
test('getIkasleak metodoak 10 ikasleen zerrenda itzultzen du', function () {
    $controller = new StudentController;
    $ikasleak = $controller->getIkasleak();

    expect($ikasleak)
        ->toBeArray()
        ->toHaveCount(10);

    expect($ikasleak[0])->toHaveKeys(['id', 'izena', 'adina']);
});
*/
