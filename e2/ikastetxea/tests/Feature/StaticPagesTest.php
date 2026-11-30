<?php

test('Home fitxategia', function () {
    $response = $this->get('/');

    $response->assertStatus(200);
});

test('Historioa fitxategia', function () {
    $response = $this->get('/historioa');

    $response->assertStatus(200);
});


test('Kokapena fitxategia', function () {
    $response = $this->get('/kokapena');

    $response->assertStatus(200);
});


test('Ordutegia eta Kontaktua fitxategia', function () {
    $response = $this->get('/ordutegia-eta-kontaktua');

    $response->assertStatus(200);
});

test('Menu estekak ondo funtzionatzn dira', function () {
    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSeeInOrder([
            '<nav>',
            '<a href="' . route('home') . '">Home</a>',
            '<a href="' . route('historioa') . '">Historioa</a>',
            '<a href="' . route('kokapena') . '">Kokapena</a>',
            '<a href="' . route('ordutegia-eta-kontaktua') . '">Ordutegia eta kontaktua</a>',
            '</nav>',
        ], escape: false);
});
