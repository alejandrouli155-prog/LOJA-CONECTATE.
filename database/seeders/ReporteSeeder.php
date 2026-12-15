<?php

namespace Database\Seeders;

use App\Enums\CategoriaReporte;
use App\Enums\EstadoReporte;
use App\Models\Reporte;
use App\Models\ReporteHistorial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class ReporteSeeder extends Seeder
{
    /**
     * Registra reportes de ejemplo con seguimiento realista en barrios de Loja.
     */
    public function run(): void
    {
        if (Reporte::query()->exists()) {
            return;
        }

        $usuarios = User::query()->where('role', 'ciudadano')->get()->keyBy('email');
        $admin = User::query()->where('role', 'admin')->firstOrFail();

        $reportes = [
            [
                'email' => 'maria@lojaconecta.ec',
                'titulo' => 'Basura acumulada frente al parque infantil',
                'categoria' => CategoriaReporte::Basura,
                'estado' => EstadoReporte::EnProceso,
                'barrio' => 'El Sagrario',
                'direccion' => 'Av. Universitaria y Sucre',
                'referencia' => 'Junto al poste de luz, frente al parque',
                'lat' => -3.99310,
                'lng' => -79.20420,
                'dias' => 2,
                'descripcion' => 'Desde hace una semana los contenedores están llenos y la basura se acumula sobre la vereda. Los perros y roedores están rompiendo las fundas y el olor es muy fuerte por las tardes. Varios niños pasan por aquí para ir a la escuela.',
                'comentario' => 'Se asignó una cuadrilla de barrido para el sector. La recolección extraordinaria está programada para esta semana.',
            ],
            [
                'email' => 'carlos@lojaconecta.ec',
                'titulo' => 'Luminaria apagada en el parque de San Sebastián',
                'categoria' => CategoriaReporte::Luminaria,
                'estado' => EstadoReporte::Resuelto,
                'barrio' => 'San Sebastián',
                'direccion' => 'Calle Bolívar y Mercadillo',
                'referencia' => 'Poste ubicado en la esquina noreste del parque',
                'lat' => -3.99720,
                'lng' => -79.20300,
                'dias' => 9,
                'descripcion' => 'La luminaria del poste principal del parque no enciende desde el apagón de la semana pasada. El sector queda completamente oscuro desde las 18:30, lo que ha generado inseguridad entre los vecinos que regresan del trabajo.',
                'comentario' => 'Se reemplazó la luminaria LED y se revisó el tablero de control. El alumbrado funciona con normalidad desde ayer.',
            ],
            [
                'email' => 'ana@lojaconecta.ec',
                'titulo' => 'Baches profundos en la calle Bolívar',
                'categoria' => CategoriaReporte::Calle,
                'estado' => EstadoReporte::EnProceso,
                'barrio' => 'Centro Histórico',
                'direccion' => 'Calle Bolívar entre Sucre y Valdivieso',
                'referencia' => 'Frente a la panadería La Lojanita',
                'lat' => -3.99550,
                'lng' => -79.20150,
                'dias' => 4,
                'descripcion' => 'Hay tres baches de gran tamaño que se llenan de agua cuando llueve. Los vehículos deben frenar de golpe y ya se han dañado llantas de motos. El más grande ocupa casi media calzada.',
                'comentario' => 'El departamento de obras públicas realizó la inspección técnica. La reparación consta en el plan de bacheo de esta quincena.',
            ],
            [
                'email' => 'maria@lojaconecta.ec',
                'titulo' => 'Juegos infantiles oxidados en el parque de La Tebaida',
                'categoria' => CategoriaReporte::EspacioPublico,
                'estado' => EstadoReporte::Pendiente,
                'barrio' => 'La Tebaida',
                'direccion' => 'Av. Salvador Bustamante Celi',
                'referencia' => 'Parque central de La Tebaida',
                'lat' => -4.00120,
                'lng' => -79.21700,
                'dias' => 1,
                'descripcion' => 'Los juegos infantiles del parque tienen el metal oxidado y varias piezas sueltas. Los tornillos del columpio están flojos y un tubo del resbaladero tiene filo. Los niños siguen usando el parque y podrían lastimarse.',
                'comentario' => null,
            ],
            [
                'email' => 'jose@lojaconecta.ec',
                'titulo' => 'Fuga de agua en la vereda de Las Pitas',
                'categoria' => CategoriaReporte::Agua,
                'estado' => EstadoReporte::Resuelto,
                'barrio' => 'Las Pitas',
                'direccion' => 'Calle Clodoveo Jaramillo y 24 de Mayo',
                'referencia' => 'Junto a la caseta del medidor',
                'lat' => -4.01050,
                'lng' => -79.21150,
                'dias' => 12,
                'descripcion' => 'Una tubería rota está filtrando agua desde hace varios días. El agua corre por toda la vereda y está erosionando el borde de la calzada. Además, se desperdicia mucha agua potable.',
                'comentario' => 'Se cambió el tramo de tubería dañado y se reparó la vereda afectada. Gracias por el aviso.',
            ],
            [
                'email' => 'carlos@lojaconecta.ec',
                'titulo' => 'Escombros abandonados en terreno baldío',
                'categoria' => CategoriaReporte::Basura,
                'estado' => EstadoReporte::Pendiente,
                'barrio' => 'Carigán',
                'direccion' => 'Av. Emiliano Ortega, sector Carigán',
                'referencia' => 'Terreno sin cerramiento frente a la cancha',
                'lat' => -3.98100,
                'lng' => -79.19500,
                'dias' => 0,
                'descripcion' => 'Alguien dejó escombros, restos de cemento y madera en el terreno baldío. El material ocupa parte de la vereda y obliga a los peatones a bajar a la calzada. Los vecinos sospechan que fue una construcción cercana.',
                'comentario' => null,
            ],
            [
                'email' => 'ana@lojaconecta.ec',
                'titulo' => 'Semáforo sin funcionar en la Av. Pucará',
                'categoria' => CategoriaReporte::Seguridad,
                'estado' => EstadoReporte::EnProceso,
                'barrio' => 'Sector Norte',
                'direccion' => 'Av. Pucará y Av. Universitaria',
                'referencia' => 'Cruce frente a la estación de servicio',
                'lat' => -3.97600,
                'lng' => -79.19900,
                'dias' => 5,
                'descripcion' => 'El semáforo del cruce no enciende desde el fin de semana. Es una intersección con mucho tráfico en horas pico y ya hubo un choque leve. Los peatones cruzan con dificultad.',
                'comentario' => 'Se reportó la falla a la unidad de control de tránsito. Se colocó señalización provisional mientras se repara el controlador.',
            ],
            [
                'email' => 'maria@lojaconecta.ec',
                'titulo' => 'Basura arrojada en la quebrada de El Valle',
                'categoria' => CategoriaReporte::Basura,
                'estado' => EstadoReporte::Pendiente,
                'barrio' => 'El Valle',
                'direccion' => 'Vía a El Valle, km 4',
                'referencia' => 'Puente peatonal de la quebrada',
                'lat' => -4.01600,
                'lng' => -79.22800,
                'dias' => 0,
                'descripcion' => 'Hay fundas de basura y desechos de construcción arrojados en la quebrada. Con las lluvias el agua arrastra los plásticos y se está contaminando el cauce. También se acumulan mosquitos en el sector.',
                'comentario' => null,
            ],
            [
                'email' => 'jose@lojaconecta.ec',
                'titulo' => 'Grafitis en la fachada de la escuela',
                'categoria' => CategoriaReporte::Seguridad,
                'estado' => EstadoReporte::Rechazado,
                'barrio' => 'San Pedro',
                'direccion' => 'Calle Sucre y Azuay',
                'referencia' => 'Escuela fiscal del barrio',
                'lat' => -3.99020,
                'lng' => -79.20850,
                'dias' => 15,
                'descripcion' => 'La fachada de la escuela amaneció con grafitis y pintura en aerosol. Además hay botellas rotas en la entrada. Los padres de familia están preocupados por la imagen del plantel.',
                'comentario' => 'El caso corresponde a un predio educativo y fue derivado al área de infraestructura del Ministerio de Educación. Se cierra en esta plataforma para evitar duplicidad.',
            ],
            [
                'email' => 'carlos@lojaconecta.ec',
                'titulo' => 'Parque infantil sin mantenimiento en Turunuma',
                'categoria' => CategoriaReporte::EspacioPublico,
                'estado' => EstadoReporte::EnProceso,
                'barrio' => 'Turunuma',
                'direccion' => 'Av. Turunuma, junto a la capilla',
                'referencia' => 'Área verde de la urbanización',
                'lat' => -4.00400,
                'lng' => -79.21500,
                'dias' => 3,
                'descripcion' => 'El césped del parque está crecido y los juegos tienen basura acumulada. Las bancas están rotas y falta pintura en las áreas de descanso. Los vecinos piden una jornada de mantenimiento.',
                'comentario' => 'Se programó una jornada de mantenimiento con el comité barrial para el próximo sábado.',
            ],
            [
                'email' => 'ana@lojaconecta.ec',
                'titulo' => 'Calle de tierra en mal estado por las lluvias',
                'categoria' => CategoriaReporte::Calle,
                'estado' => EstadoReporte::Pendiente,
                'barrio' => 'Chontacruz',
                'direccion' => 'Calle Los Nogales, sector Chontacruz',
                'referencia' => 'Tramo de tierra entre las dos últimas casas',
                'lat' => -4.01250,
                'lng' => -79.19850,
                'dias' => 3,
                'descripcion' => 'El tramo de tierra se ha convertido en un lodazal con las lluvias. Los vehículos no pueden subir y los niños llegan con barro a la escuela. Se necesita lastrado y cunetas para el agua.',
                'comentario' => null,
            ],
            [
                'email' => 'jose@lojaconecta.ec',
                'titulo' => 'Luminaria intermitente en la calle Mercadillo',
                'categoria' => CategoriaReporte::Luminaria,
                'estado' => EstadoReporte::Resuelto,
                'barrio' => 'Centro Histórico',
                'direccion' => 'Calle Mercadillo y 10 de Agosto',
                'referencia' => 'Frente a la casa 12-45',
                'lat' => -3.99600,
                'lng' => -79.20350,
                'dias' => 7,
                'descripcion' => 'La luminaria parpadea toda la noche y se apaga por ratos. Además hace un zumbido que se escucha desde las casas vecinas. La luz intermitente molesta para dormir.',
                'comentario' => 'Se revisó el balasto y se reemplazó la luminaria. El servicio quedó normalizado.',
            ],
            [
                'email' => 'maria@lojaconecta.ec',
                'titulo' => 'Basura acumulada junto al mercado central',
                'categoria' => CategoriaReporte::Basura,
                'estado' => EstadoReporte::EnProceso,
                'barrio' => 'San Sebastián',
                'direccion' => 'Calle 24 de Mayo, junto al mercado',
                'referencia' => 'Puerta posterior del mercado',
                'lat' => -3.99900,
                'lng' => -79.20500,
                'dias' => 1,
                'descripcion' => 'Los desechos del mercado se acumulan en la vereda desde la madrugada. Hay cajas de fruta, plásticos y restos orgánicos que atraen moscas. Los comerciantes piden una recolección más frecuente.',
                'comentario' => 'Se coordinó con el administrador del mercado una recolección adicional a las 14:00 y la limpieza del área.',
            ],
        ];

        foreach ($reportes as $indice => $datos) {
            $ciudadano = $usuarios->get($datos['email']) ?? $usuarios->first();
            $creado = Carbon::now()->subDays($datos['dias'])->setTime(8 + ($indice % 8), 10 + ($indice % 40));

            $reporte = Reporte::query()->create([
                'user_id' => $ciudadano->id,
                'codigo' => 'LC-'.now()->format('Y').'-'.str_pad((string) ($indice + 1), 4, '0', STR_PAD_LEFT),
                'titulo' => $datos['titulo'],
                'categoria' => $datos['categoria'],
                'estado' => $datos['estado'],
                'prioridad' => 'media',
                'descripcion' => $datos['descripcion'],
                'barrio' => $datos['barrio'],
                'direccion' => $datos['direccion'],
                'referencia' => $datos['referencia'],
                'latitud' => $datos['lat'],
                'longitud' => $datos['lng'],
                'resuelto_at' => $datos['estado'] === EstadoReporte::Resuelto ? $creado->copy()->addDays(2) : null,
            ]);

            $reporte->forceFill([
                'created_at' => $creado,
                'updated_at' => $creado,
            ])->save();

            $historial = ReporteHistorial::query()->create([
                'reporte_id' => $reporte->id,
                'user_id' => $ciudadano->id,
                'estado' => EstadoReporte::Pendiente,
                'comentario' => 'Reporte recibido. El equipo de Loja Conecta lo revisará y asignará a la dependencia municipal correspondiente.',
            ]);
            $historial->forceFill(['created_at' => $creado, 'updated_at' => $creado])->save();

            if ($datos['estado'] !== EstadoReporte::Pendiente) {
                $atendido = $creado->copy()->addHours(20);

                $avance = ReporteHistorial::query()->create([
                    'reporte_id' => $reporte->id,
                    'user_id' => $admin->id,
                    'estado' => $datos['estado'],
                    'comentario' => $datos['comentario'],
                ]);
                $avance->forceFill(['created_at' => $atendido, 'updated_at' => $atendido])->save();

                $reporte->forceFill([
                    'updated_at' => $atendido,
                    'resuelto_at' => $datos['estado'] === EstadoReporte::Resuelto ? $atendido : null,
                ])->save();
            }
        }
    }
}
