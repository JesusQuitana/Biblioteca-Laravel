<?php

namespace Database\Seeders;

use App\Models\Books;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BooksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $book1 = new Books([
            'title' => 'El coronel no tiene quien le escriba',
            'author' => 'Gabriel Garcia Marquez',
            'description' => 'El coronel no tiene quien le escriba es una novela corta publicada por el escritor colombiano Gabriel García Márquez en 1961. Un fragmento de la novela fue publicado por primera vez en la Revista Mito en 1958.',
            'published_year' => '1961-01-01',
            'category_id' => 1,
        ]);

        $book2 = new Books([
            'title' => 'Game of Throne',
            'author' => 'George R. Martin',
            'description' => 'Narra las luchas de poder y guerras dinásticas entre casas nobles por el control del Trono de Hierro en los continentes ficticios de Poniente (Westeros) y Essos',
            'published_year' => '1976-08-01',
            'category_id' => 2,
        ]);

        $book3 = new Books([
            'title' => 'The Hunger Game',
            'author' => 'Suzanne Collins',
            'description' => 'En el empobrecido Distrito 12, Katniss Everdeen se ofrece como voluntaria para ocupar el lugar de su hermana menor, Primrose, en los Septuagésimo Cuartos Juegos del Hambre. ',
            'published_year' => '2008-09-14',
            'category_id' => 2,
        ]);

        $book4 = new Books([
            'title' => 'Don Quijote de la Mancha',
            'author' => 'Miguel Cervantes',
            'description' => 'Alonso Quijano, un hidalgo que enloquece tras leer demasiados libros de caballería y sale a recorrer el mundo como el caballero andante Don Quijote para deshacer entuertos e impartir justicia.',
            'published_year' => '1605-01-01',
            'category_id' => 1,
        ]);

        $book1->save();
        $book2->save();
        $book3->save();
        $book4->save();
    }
}
