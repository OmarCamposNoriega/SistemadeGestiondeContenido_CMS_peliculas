<?php

namespace Database\Seeders;

use App\Models\Movie;
use Illuminate\Database\Seeder;

class MovieSeeder extends Seeder
{
    public function run(): void
    {
        $movies = [
            [
                'title' => 'El Padrino',
                'description' => 'La historia de la poderosa familia Corleone, liderada por Don Vito Corleone, el padrino de la mafia italoamericana. Una saga épica sobre poder, familia y lealtad.',
                'genre' => 'Drama',
                'director' => 'Francis Ford Coppola',
                'year' => 1972,
            ],
            [
                'title' => 'Pulp Fiction',
                'description' => 'Historias entrelazadas de criminales en Los Ángeles. Dos asesinos a sueldo, la esposa de un gánster, un boxeador y una pareja de ladrones se cruzan en una trama no lineal.',
                'genre' => 'Crimen',
                'director' => 'Quentin Tarantino',
                'year' => 1994,
            ],
            [
                'title' => 'El Señor de los Anillos: La Comunidad del Anillo',
                'description' => 'Un hobbit llamado Frodo emprende un peligroso viaje para destruir el Anillo Único y salvar a la Tierra Media de las fuerzas del mal de Sauron.',
                'genre' => 'Fantasía',
                'director' => 'Peter Jackson',
                'year' => 2001,
            ],
            [
                'title' => 'Interstellar',
                'description' => 'Un grupo de astronautas viaja a través de un agujero de gusano en busca de un nuevo hogar para la humanidad, mientras la Tierra se enfrenta a una crisis alimentaria global.',
                'genre' => 'Ciencia Ficción',
                'director' => 'Christopher Nolan',
                'year' => 2014,
            ],
            [
                'title' => 'Parasite',
                'description' => 'La familia Kim, empobrecida, se infiltra gradualmente en la vida de la adinerada familia Park, desencadenando una serie de eventos inesperados con consecuencias devastadoras.',
                'genre' => 'Thriller',
                'director' => 'Bong Joon-ho',
                'year' => 2019,
            ],
            [
                'title' => 'El Laberinto del Fauno',
                'description' => 'En la España franquista de 1944, una niña escapa a un mundo de fantasía oscuro mientras enfrenta la brutal realidad de la posguerra con su madre y su padrastro militar.',
                'genre' => 'Fantasía',
                'director' => 'Guillermo del Toro',
                'year' => 2006,
            ],
            [
                'title' => 'Matrix',
                'description' => 'Un hacker descubre que la realidad es una simulación creada por máquinas para subyugar a la humanidad. Se une a un grupo de rebeldes para luchar contra el sistema.',
                'genre' => 'Ciencia Ficción',
                'director' => 'Lana Wachowski, Lilly Wachowski',
                'year' => 1999,
            ],
            [
                'title' => 'Coco',
                'description' => 'Miguel, un niño mexicano con pasión por la música, viaja accidentalmente a la Tierra de los Muertos donde busca a su bisabuelo músico para obtener su bendición.',
                'genre' => 'Animación',
                'director' => 'Lee Unkrich',
                'year' => 2017,
            ],
        ];

        foreach ($movies as $movie) {
            Movie::create($movie);
        }
    }
}
