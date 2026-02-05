<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Tipo;
use App\Models\Vacacion;
use App\Models\Foto;
use App\Models\Reserva;
use App\Models\Comentario;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $playa = Tipo::create(['nombre' => 'Playa']);
        $montaña = Tipo::create(['nombre' => 'Montaña']);
        $ciudad = Tipo::create(['nombre' => 'Ciudad']);

        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@admin.com',
            'password' => Hash::make('1234'),
            'rol' => 'admin',
            'email_verified_at' => now(),
        ]);

        $advanced = User::create([
            'name' => 'Advanced',
            'email' => 'advanced@advanced.com',
            'password' => Hash::make('1234'),
            'rol' => 'advanced',
            'email_verified_at' => now(),
        ]);

        $usuario = User::create([
            'name' => 'User',
            'email' => 'user@user.com',
            'password' => Hash::make('1234'),
            'rol' => 'user',
            'email_verified_at' => now(),
        ]);

        $v1 = Vacacion::create([
            'titulo' => 'Escapada a Ibiza',
            'descripcion' => 'Disfruta de las mejores calas de la isla blanca. Incluye tour en barco al atardecer y pensión completa.',
            'precio' => 500.00,
            'pais' => 'España',
            'idtipo' => $playa->id,
        ]);
        Foto::create(['idvacacion' => $v1->id, 'ruta' => 'https://images.unsplash.com/photo-1543731068-7e0f5beff43a']);

        $v2 = Vacacion::create([
            'titulo' => 'Aventura en los Alpes',
            'descripcion' => 'Senderismo extremo y vistas inigualables en el corazón de Suiza. Alojamiento en cabaña de lujo.',
            'precio' => 1250.00,
            'pais' => 'Suiza',
            'idtipo' => $montaña->id,
        ]);
        Foto::create(['idvacacion' => $v2->id, 'ruta' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b']);

        $v3 = Vacacion::create([
            'titulo' => 'Luces de París',
            'descripcion' => 'Fin de semana romántico en la ciudad del amor. Incluye cena en la Torre Eiffel y crucero por el Sena.',
            'precio' => 320.00,
            'pais' => 'Francia',
            'idtipo' => $ciudad->id,
        ]);
        Foto::create(['idvacacion' => $v3->id, 'ruta' => 'https://images.unsplash.com/photo-1502602898657-3e91760cbb34']);

        $v4 = Vacacion::create([
            'titulo' => 'Sol en Mallorca',
            'descripcion' => 'Playas de agua cristalina y relax total en un resort exclusivo frente al mar Mediterráneo.',
            'precio' => 450.00,
            'pais' => 'España',
            'idtipo' => $playa->id,
        ]);
        Foto::create(['idvacacion' => $v4->id, 'ruta' => 'https://images.unsplash.com/photo-1515238152791-8216bfdf89a7']);

        $v5 = Vacacion::create([
            'titulo' => 'Nieve en Zermatt',
            'descripcion' => 'Esquí de alto nivel a los pies del Matterhorn. Disfruta de la mejor nieve polvo de Europa.',
            'precio' => 1500.00,
            'pais' => 'Suiza',
            'idtipo' => $montaña->id,
        ]);
        Foto::create(['idvacacion' => $v5->id, 'ruta' => 'https://images.unsplash.com/photo-1506744038136-46273834b3fb']);

        $v6 = Vacacion::create([
            'titulo' => 'Roma Imperial',
            'descripcion' => 'Un viaje a la historia: Coliseo, Foro Romano y la mejor gastronomía italiana en el Trastevere.',
            'precio' => 400.00,
            'pais' => 'Italia',
            'idtipo' => $ciudad->id,
        ]);
        Foto::create(['idvacacion' => $v6->id, 'ruta' => 'https://images.unsplash.com/photo-1552832230-c0197dd311b5']);

        $v7 = Vacacion::create([
            'titulo' => 'Costa Brava Relax',
            'descripcion' => 'Camaminos de ronda y calas escondidas entre pinos. La esencia del Mediterráneo catalán.',
            'precio' => 380.00,
            'pais' => 'España',
            'idtipo' => $playa->id,
        ]);
        Foto::create(['idvacacion' => $v7->id, 'ruta' => 'https://images.unsplash.com/photo-1516495312540-a148643b22d3']);

        $v8 = Vacacion::create([
            'titulo' => 'Tokio Moderno',
            'descripcion' => 'Explora Shibuya, Shinjuku y la tecnología más avanzada mezclada con templos milenarios.',
            'precio' => 1800.00,
            'pais' => 'Japón',
            'idtipo' => $ciudad->id,
        ]);
        Foto::create(['idvacacion' => $v8->id, 'ruta' => 'https://images.unsplash.com/photo-1540959733332-eab4deabeeaf']);

        $v9 = Vacacion::create([
            'titulo' => 'Senderismo en Pirineos',
            'descripcion' => 'Rutas por el Parque Nacional de Ordesa y Monte Perdido. Naturaleza en estado puro.',
            'precio' => 250.00,
            'pais' => 'España',
            'idtipo' => $montaña->id,
        ]);
        Foto::create(['idvacacion' => $v9->id, 'ruta' => 'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b']);

        $v10 = Vacacion::create([
            'titulo' => 'Venecia Canales',
            'descripcion' => 'Paseos en góndola por el Gran Canal y visita a la Plaza de San Marcos en una ciudad única.',
            'precio' => 600.00,
            'pais' => 'Italia',
            'idtipo' => $ciudad->id,
        ]);
        Foto::create(['idvacacion' => $v10->id, 'ruta' => 'https://images.unsplash.com/photo-1514890547357-a9ee288728e0']);

        $v11 = Vacacion::create([
            'titulo' => 'Santorini Azul',
            'descripcion' => 'Cúpulas azules y atardeceres mágicos sobre la caldera volcánica del mar Egeo.',
            'precio' => 950.00,
            'pais' => 'Grecia',
            'idtipo' => $playa->id,
        ]);
        Foto::create(['idvacacion' => $v11->id, 'ruta' => 'https://images.unsplash.com/photo-1533105079780-92b9be482077']);

        $v12 = Vacacion::create([
            'titulo' => 'Berlín Histórico',
            'descripcion' => 'Visita el Muro de Berlín, la Puerta de Brandeburgo y vive la vibrante cultura alternativa.',
            'precio' => 280.00,
            'pais' => 'Alemania',
            'idtipo' => $ciudad->id,
        ]);
        Foto::create(['idvacacion' => $v12->id, 'ruta' => 'https://images.unsplash.com/photo-1560969184-10fe8719e047']);

        $v13 = Vacacion::create([
            'titulo' => 'Calas de Menorca',
            'descripcion' => 'Aguas color turquesa en Macarella y Mitjana. Un paraíso de tranquilidad y biosfera.',
            'precio' => 420.00,
            'pais' => 'España',
            'idtipo' => $playa->id,
        ]);
        Foto::create(['idvacacion' => $v13->id, 'ruta' => 'https://images.unsplash.com/photo-1515238152791-8216bfdf89a7']);

        $v14 = Vacacion::create([
            'titulo' => 'Cervino Majestic',
            'descripcion' => 'Aventura alpina a gran altitud con vistas directas a una de las montañas más bellas del mundo.',
            'precio' => 1300.00,
            'pais' => 'Suiza',
            'idtipo' => $montaña->id,
        ]);
        Foto::create(['idvacacion' => $v14->id, 'ruta' => 'https://images.unsplash.com/photo-1491555103944-7c647fd857e6']);

        $v15 = Vacacion::create([
            'titulo' => 'Londres Express',
            'descripcion' => 'Desde el Big Ben hasta Camden Town, disfruta de la capital británica y su oferta cultural.',
            'precio' => 450.00,
            'pais' => 'Reino Unido',
            'idtipo' => $ciudad->id,
        ]);
        Foto::create(['idvacacion' => $v15->id, 'ruta' => 'https://images.unsplash.com/photo-1513635269975-59663e0ac1ad']);

        $v16 = Vacacion::create([
            'titulo' => 'Costa Azul',
            'descripcion' => 'Glamour en Niza y Cannes. Playas exclusivas y el mejor ambiente de la riviera francesa.',
            'precio' => 800.00,
            'pais' => 'Francia',
            'idtipo' => $playa->id,
        ]);
        Foto::create(['idvacacion' => $v16->id, 'ruta' => 'https://images.unsplash.com/photo-1533104816931-20fa691ff6ca']);

        $v17 = Vacacion::create([
            'titulo' => 'Kyoto Templos',
            'descripcion' => 'Pasea por el bosque de bambú de Arashiyama y descubre los templos zen más antiguos.',
            'precio' => 1400.00,
            'pais' => 'Japón',
            'idtipo' => $ciudad->id,
        ]);
        Foto::create(['idvacacion' => $v17->id, 'ruta' => 'https://images.unsplash.com/photo-1493976040374-85c8e12f0c0e']);

        $v18 = Vacacion::create([
            'titulo' => 'Dolomitas Trekking',
            'descripcion' => 'Explora las Tres Cimas de Lavaredo en el corazón de los Alpes italianos. Paisajes de cine.',
            'precio' => 750.00,
            'pais' => 'Italia',
            'idtipo' => $montaña->id,
        ]);
        Foto::create(['idvacacion' => $v18->id, 'ruta' => 'https://images.unsplash.com/photo-1506905925346-21bda4d32df4']);

        $v19 = Vacacion::create([
            'titulo' => 'Tenerife Sur',
            'descripcion' => 'Playas volcánicas y el Teide. Clima perfecto durante todo el año en las Islas Canarias.',
            'precio' => 350.00,
            'pais' => 'España',
            'idtipo' => $playa->id,
        ]);
        Foto::create(['idvacacion' => $v19->id, 'ruta' => 'https://images.unsplash.com/photo-1505881502353-a1986add3762']);

        $v20 = Vacacion::create([
            'titulo' => 'Lisboa Antigua',
            'descripcion' => 'Sube a los tranvías amarillos y disfruta del fado en el barrio de Alfama y Belém.',
            'precio' => 220.00,
            'pais' => 'Portugal',
            'idtipo' => $ciudad->id,
        ]);
        Foto::create(['idvacacion' => $v20->id, 'ruta' => 'https://images.unsplash.com/photo-1510414842594-a61c69b5ae57']);

        $v21 = Vacacion::create([
            'titulo' => 'Andorra Ski',
            'descripcion' => 'Grandvalira te espera para disfrutar del mejor dominio esquiable de los Pirineos.',
            'precio' => 550.00,
            'pais' => 'Andorra',
            'idtipo' => $montaña->id,
        ]);
        Foto::create(['idvacacion' => $v21->id, 'ruta' => 'https://images.unsplash.com/photo-1551632811-561732d1e306']);

        $v22 = Vacacion::create([
            'titulo' => 'Dubái Lujo',
            'descripcion' => 'Rascacielos infinitos, desierto y centros comerciales de ensueño en los Emiratos.',
            'precio' => 2100.00,
            'pais' => 'EAU',
            'idtipo' => $ciudad->id,
        ]);
        Foto::create(['idvacacion' => $v22->id, 'ruta' => 'https://images.unsplash.com/photo-1512453979798-5ea266f8880c']);

        $v23 = Vacacion::create([
            'titulo' => 'Algarve Cuevas',
            'descripcion' => 'Descubre Benagil y las formaciones rocosas más espectaculares del sur de Portugal.',
            'precio' => 300.00,
            'pais' => 'Portugal',
            'idtipo' => $playa->id,
        ]);
        Foto::create(['idvacacion' => $v23->id, 'ruta' => 'https://images.unsplash.com/photo-1519046904884-53103b34b206']);

        $v24 = Vacacion::create([
            'titulo' => 'Sierra Nevada',
            'descripcion' => 'Esquí con vistas al mar. Disfruta de la estación más soleada de España en Granada.',
            'precio' => 180.00,
            'pais' => 'España',
            'idtipo' => $montaña->id,
        ]);
        Foto::create(['idvacacion' => $v24->id, 'ruta' => 'https://images.unsplash.com/photo-1551632811-561732d1e306']);

        $v25 = Vacacion::create([
            'titulo' => 'Ámsterdam Canales',
            'descripcion' => 'Alquila una bici y recorre los canales, el museo Van Gogh y el barrio de Jordaan.',
            'precio' => 390.00,
            'pais' => 'Holanda',
            'idtipo' => $ciudad->id,
        ]);
        Foto::create(['idvacacion' => $v25->id, 'ruta' => 'https://images.unsplash.com/photo-1512470876302-972faa2aa9a4']);

        $v26 = Vacacion::create([
            'titulo' => 'Maldivas Relax',
            'descripcion' => 'Bungalows sobre el agua y buceo en arrecifes de coral. El paraíso definitivo.',
            'precio' => 2500.00,
            'pais' => 'Maldivas',
            'idtipo' => $playa->id,
        ]);
        Foto::create(['idvacacion' => $v26->id, 'ruta' => 'https://images.unsplash.com/photo-1514282401047-d79a71a590e8']);

        $v27 = Vacacion::create([
            'titulo' => 'Niza Glamour',
            'descripcion' => 'Paseo de los Ingleses y mercados de flores. La joya de la Riviera Francesa.',
            'precio' => 650.00,
            'pais' => 'Francia',
            'idtipo' => $playa->id,
        ]);
        Foto::create(['idvacacion' => $v27->id, 'ruta' => 'https://images.unsplash.com/photo-1520699049698-acd2fccb8cc8']);

        $v28 = Vacacion::create([
            'titulo' => 'Praga Puentes',
            'descripcion' => 'Cruza el Puente de Carlos y descubre el castillo de la ciudad de las cien torres.',
            'precio' => 240.00,
            'pais' => 'República Checa',
            'idtipo' => $ciudad->id,
        ]);
        Foto::create(['idvacacion' => $v28->id, 'ruta' => 'https://images.unsplash.com/photo-1541849546-216549ae216d']);

        $v29 = Vacacion::create([
            'titulo' => 'Mont Blanc',
            'descripcion' => 'El pico más alto de Europa occidental. Teleférico a la Aiguille du Midi incluido.',
            'precio' => 1100.00,
            'pais' => 'Francia',
            'idtipo' => $montaña->id,
        ]);
        Foto::create(['idvacacion' => $v29->id, 'ruta' => 'https://images.unsplash.com/photo-1533240332313-0db49b459ad6']);

        $v30 = Vacacion::create([
            'titulo' => 'Barcelona Mar',
            'descripcion' => 'Sagrada Familia, Parque Güell y playa de la Barceloneta. Cultura y ocio.',
            'precio' => 310.00,
            'pais' => 'España',
            'idtipo' => $ciudad->id,
        ]);
        Foto::create(['idvacacion' => $v30->id, 'ruta' => 'https://images.unsplash.com/photo-1523531294919-4bcd7c65e216']);

        Reserva::create(['iduser' => $usuario->id, 'idvacacion' => $v1->id]);
        Reserva::create(['iduser' => $usuario->id, 'idvacacion' => $v2->id]);
        Reserva::create(['iduser' => $usuario->id, 'idvacacion' => $v3->id]);
        Reserva::create(['iduser' => $usuario->id, 'idvacacion' => $v4->id]);
        Reserva::create(['iduser' => $usuario->id, 'idvacacion' => $v5->id]);

        Comentario::create([
            'iduser' => $usuario->id,
            'idvacacion' => $v1->id,
            'texto' => '¡Increíble viaje! Las calas son preciosas y la organización fue perfecta.',
        ]);
        Comentario::create([
            'iduser' => $usuario->id,
            'idvacacion' => $v2->id,
            'texto' => 'Las montañas son impresionantes, un viaje agotador pero que merece la pena.',
        ]);
    }
}