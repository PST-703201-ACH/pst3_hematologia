<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Persona;
use App\Models\User;

class Usuarios extends Seeder
{
    public function run(): void
    {

        $persona1 = Persona::create([
            'nombres' => 'Angel David',
            'apellidos' => 'Granados Carrillo',
            'fecha_nacimiento' => '2006-07-24',
            'sexo' => 'Masculino',
            'cedula' => 'V-31940105',
            'telefono' => '04121457972',
            'email' => 'admin@yopmail.com',
            'estado_id' => 1,
            'municipio_id' => 1,
            'parroquia_id' => 1,
            'direccion_exacta' => 'Las Adjuntas, la sosa'
        ]);

        $persona2 = Persona::create([
            'nombres' => 'Jeandel Jose',
            'apellidos' => 'Hernandez Muñoz',
            'fecha_nacimiento' => '2006-07-24',
            'sexo' => 'Masculino',
            'cedula' => 'V-31492414',
            'telefono' => '04245894503',
            'email' => 'medico@yopmail.com',
            'estado_id' => 1,
            'municipio_id' => 1,
            'parroquia_id' => 1,
            'direccion_exacta' => 'Caricuao, Zoologico'
        ]);

        $persona3 = Persona::create([
            'nombres' => 'Gilmar Carolina',
            'apellidos' => 'Ruiz',
            'fecha_nacimiento' => '2006-07-24',
            'sexo' => 'Masculino',
            'cedula' => 'V-20301584',
            'telefono' => '04122955240',
            'email' => 'admvo@yopmail.com',
            'estado_id' => 1,
            'municipio_id' => 1,
            'parroquia_id' => 1,
            'direccion_exacta' => 'Caricuao, Zoologico'
        ]);

        $persona4 = Persona::create([
            'nombres' => 'Carolina',
            'apellidos' => 'Ruiz',
            'fecha_nacimiento' => '2006-07-24',
            'sexo' => 'Masculino',
            'cedula' => 'V-20301587',
            'telefono' => '04122955240',
            'email' => 'enf@yopmail.com',
            'estado_id' => 1,
            'municipio_id' => 1,
            'parroquia_id' => 1,
            'direccion_exacta' => 'Caricuao, Zoologico'
        ]);

        User::create([
            'persona_id' => $persona1->persona_id,
            'username' => '31940105',
            'password_hash' => Hash::make('123456'),
            'status' => 1,
            'id_rol' => 1
        ]);

        User::create([
            'persona_id' => $persona3->persona_id,
            'username' => '20301584',
            'password_hash' => Hash::make('123456'),
            'status' => 1,
            'id_rol' => 2
        ]);

        User::create([
            'persona_id' => $persona4->persona_id,
            'username' => '20301587',
            'password_hash' => Hash::make('123456'),
            'status' => 1,
            'id_rol' => 4
        ]);

        User::create([
            'persona_id' => $persona2->persona_id,
            'username' => '31491413',
            'password_hash' => Hash::make('123456'),
            'status' => 1,
            'id_rol' => 3
        ]);
    }
}
