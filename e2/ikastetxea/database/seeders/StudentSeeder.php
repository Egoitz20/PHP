<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Group;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $wag = Group::where('name', '3WAG2')->first();
        $pag = Group::where('name', '3PAG2')->first();

        $students = [
            ['name' => 'Ane', 'surnames' => 'Garcia Lopez', 'age' => 20, 'group_id' => $wag->id],
            ['name' => 'Unai', 'surnames' => 'Etxebarria Perez', 'age' => 22, 'group_id' => $wag->id],
            ['name' => 'Maite', 'surnames' => 'Agirre Bilbao', 'age' => 19, 'group_id' => $wag->id],
            ['name' => 'Gorka', 'surnames' => 'Zubizarreta Ruiz', 'age' => 21, 'group_id' => $wag->id],
            ['name' => 'Leire', 'surnames' => 'Mendoza Martin', 'age' => 23, 'group_id' => $wag->id],
            ['name' => 'Iker', 'surnames' => 'Arana Gomez', 'age' => 20, 'group_id' => $pag->id],
            ['name' => 'Amaia', 'surnames' => 'Lasa Fernandez', 'age' => 21, 'group_id' => $pag->id],
            ['name' => 'Eneko', 'surnames' => 'Ibarra Sanchez', 'age' => 22, 'group_id' => $pag->id],
            ['name' => 'Ainhoa', 'surnames' => 'Urrutia Diaz', 'age' => 19, 'group_id' => $pag->id],
            ['name' => 'Jon', 'surnames' => 'Kortazar Alonso', 'age' => 23, 'group_id' => $pag->id],
        ];

        foreach ($students as $student) {
            Student::create($student);
        }
    }
}
