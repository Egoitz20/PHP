<?php

use App\Models\Group;
use App\Models\Student;

// Test 1: Comprueba que la página /taldeak carga bien y muestra el grupo creado.
test('Taldeak orriak taldeen zerrenda erakusten du', function () {
    $group = Group::factory()->create(['name' => '1DW3']);

    $response = $this->get(route('group.index'));

    $response->assertOk()
        ->assertViewIs('taldeak.taldeak')
        ->assertSeeText('1DW3')
        ->assertSee('<a href="'.route('group.show', ['id' => $group->id]).'">1DW3</a>', escape: false);
});

// Test 2: Comprueba que la ficha de un grupo muestra su nombre, sus alumnos y el enlace Atzera.
test('Talde baten fitxak bere datuak, ikasleak eta atzera esteka erakusten ditu', function () {
    $group = Group::factory()->create(['name' => '1DW3']);
    $student = Student::factory()->create([
        'name' => 'Ane',
        'group_id' => $group->id,
    ]);

    $response = $this->get(route('group.show', ['id' => $group->id]));

    $response->assertOk()
        ->assertViewIs('taldeak.talde')
        ->assertSeeText('1DW3')
        ->assertSeeText($student->name)
        ->assertSee('<a href="'.route('group.index').'">Atzera</a>', escape: false);
});

// Test 3: Comprueba que un grupo sin alumnos muestra el mensaje correspondiente.
test('Ikaslerik gabeko taldeak mezu egokia erakusten du', function () {
    $group = Group::factory()->create(['name' => '2DW3']);

    $response = $this->get(route('group.show', ['id' => $group->id]));

    $response->assertOk()
        ->assertSeeText('Talde honetan ez dago ikaslerik.');
});
