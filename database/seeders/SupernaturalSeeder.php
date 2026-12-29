<?php

namespace Database\Seeders;

use App\Enums\CharacterStatus;
use App\Enums\UserRole;
use App\Models\Category;
use App\Models\Character;
use App\Models\Season;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SupernaturalSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->firstOrNew(['email' => 'admin@supernaturalist.local']);
        $admin->fill([
            'name' => 'Bobby Singer',
            'password' => Hash::make('password'),
        ]);
        $admin->role = UserRole::Admin;
        $admin->email_verified_at = now();
        $admin->save();

        $hunter = User::query()->firstOrNew(['email' => 'cazador@supernaturalist.local']);
        $hunter->fill([
            'name' => 'Sam Winchester',
            'password' => Hash::make('password'),
        ]);
        $hunter->role = UserRole::Editor;
        $hunter->email_verified_at = now();
        $hunter->save();

        $categoriesData = [
            [
                'name' => 'Demonios',
                'slug' => 'demonios',
                'body' => 'Almas humanas corrompidas en el Infierno durante siglos, capaces de poseer recipientes humanos y manipular fuerzas infernales.',
            ],
            [
                'name' => 'Ángeles',
                'slug' => 'angeles',
                'body' => 'Guerreros celestiales de inmenso poder que requieren el consentimiento de un recipiente humano compatible para manifestarse en la Tierra.',
            ],
            [
                'name' => 'Monstruos',
                'slug' => 'monstruos',
                'body' => 'Criaturas sobrenaturales descendientes de los Alfas y creadas por Eva; al morir, sus almas son enviadas al Purgatorio.',
            ],
            [
                'name' => 'Fantasmas y Espíritus',
                'slug' => 'fantasmas-y-espiritus',
                'body' => 'Almas humanas que rechazaron cruzar al Más Allá, atadas a restos mortales, objetos malditos o lugares marcados por tragedias.',
            ],
            [
                'name' => 'Entidades Primordiales',
                'slug' => 'entidades-primordiales',
                'body' => 'Seres cósmicos anteriores a la creación del universo, cuya existencia rivaliza con el propio equilibrio entre luz y oscuridad.',
            ],
        ];

        $categories = collect($categoriesData)->mapWithKeys(function (array $data) {
            $category = Category::query()->updateOrCreate(['slug' => $data['slug']], $data);

            return [$data['slug'] => $category];
        });

        $seasons = collect(range(1, 15))->mapWithKeys(function (int $number) {
            $season = Season::query()->updateOrCreate(
                ['slug' => "temporada-{$number}"],
                [
                    'number' => $number,
                    'name' => "Temporada {$number}",
                ]
            );

            return [$number => $season];
        });

        $charactersData = [
            [
                'user' => $admin,
                'category' => 'demonios',
                'name' => 'Azazel (Demonio de Ojos Amarillos)',
                'slug' => 'azazel',
                'danger_level' => 'Apocalíptico',
                'status' => CharacterStatus::Published,
                'seasons' => [1, 2, 4, 6],
                'excerpt' => 'Uno de los cuatro Príncipes del Infierno y arquitecto del plan para liberar a Lucifer de la Jaula.',
                'body' => <<<'MD'
## Historia

Azazel fue el responsable de la muerte de Mary Winchester y del inicio de la cacería de la familia Winchester. Alimentó con su sangre a bebés seleccionados para crear un ejército de niños psíquicos y encontrar un líder capaz de abrir la Puerta del Infierno.

## Habilidades

- **Piroquinesis** e inmunidad al fuego común.
- **Inmunidad al agua bendita** y resistencia a trampas demoníacas menores.
- **Teletransportación** y manipulación de sueños.

## Debilidades

- **El Colt**: la única arma mortal que logró acabar con él definitivamente.
- **Trampas del Diablo** reforzadas y cuchillas angelicales.
MD,
            ],
            [
                'user' => $admin,
                'category' => 'angeles',
                'name' => 'Castiel',
                'slug' => 'castiel',
                'danger_level' => 'Alto',
                'status' => CharacterStatus::Published,
                'seasons' => [4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 15],
                'excerpt' => 'Ángel del Señor que rescató a Dean Winchester del Infierno y se rebeló contra el Cielo para proteger a la humanidad.',
                'body' => <<<'MD'
## Historia

Enviado originalmente como comandante de una guarnición celestial, Castiel desarrolló un vínculo profundo con Sam y Dean Winchester. A lo largo de las temporadas pasó de obedecer órdenes estrictas del Cielo a convertirse en el aliado más leal de los cazadores.

## Habilidades

- **Curación milagrosa** y resurrección (con gracia completa).
- **Vuelo angelical** (antes de la Caída) y combate cuerpo a cuerpo superior.
- **Destierro demoníaco** con un solo toque en la frente.

## Debilidades

- **Espada angelical** y fuego sagrado.
- **Sigilos enoquianos** de destierro o supresión.
MD,
            ],
            [
                'user' => $admin,
                'category' => 'angeles',
                'name' => 'Lucifer',
                'slug' => 'lucifer',
                'danger_level' => 'Apocalíptico',
                'status' => CharacterStatus::Published,
                'seasons' => [5, 7, 11, 12, 13, 15],
                'excerpt' => 'El segundo Arcángel creado por Dios, portador de la Marca de Caín y creador de los primeros demonios.',
                'body' => <<<'MD'
## Historia

Desterrado del Cielo tras negarse a inclinarse ante la humanidad, Lucifer corrompió el alma de Lilith para dar origen a los demonios. Encerrado en la Jaula durante milenios, su liberación desató el Apocalipsis.

## Habilidades

- **Chasquido letal** capaz de pulverizar ángeles y dioses paganos.
- **Telequinesis masiva**, manipulación de realidad y control del clima.
- **Inmunidad al Colt**.

## Debilidades

- **Espada de Arcángel** empuñada por otro arcángel.
- **La Jaula** sellada mediante los anillos de los Cuatro Jinetes.
MD,
            ],
            [
                'user' => $hunter,
                'category' => 'demonios',
                'name' => 'Crowley',
                'slug' => 'crowley',
                'danger_level' => 'Alto',
                'status' => CharacterStatus::Published,
                'seasons' => [5, 6, 7, 8, 9, 10, 11, 12],
                'excerpt' => 'Antiguo demonio de la encrucijada que ascendió a Rey del Infierno mediante astucia, pactos y diplomacia pragmática.',
                'body' => <<<'MD'
## Historia

Nacido en Escocia en el siglo XVII como Fergus Roderick MacLeod, Crowley transformó el Infierno en una burocracia eficiente. Aunque frecuentemente fue antagonista de los Winchester, también forjó alianzas decisivas contra amenazas mayores como los Leviatanes y Lucifer.

## Habilidades

- **Pactos demoníacos** y teletransportación instantánea.
- **Inmunidad parcial** a rituales de exorcismo menores.
- **Estrategia política** y vastos recursos infernales.

## Debilidades

- **Huesos humanos originales** (si son quemados con sal).
- **Cuchillo de Ruby**, espada angelical y Primera Espada.
MD,
            ],
            [
                'user' => $hunter,
                'category' => 'monstruos',
                'name' => 'Wendigo',
                'slug' => 'wendigo',
                'danger_level' => 'Medio',
                'status' => CharacterStatus::Published,
                'seasons' => [1],
                'excerpt' => 'Antiguo humano consumido por el canibalismo extremo en bosques remotos, transformado en un depredador incansable.',
                'body' => <<<'MD'
## Historia

Basado en leyendas algonquinas, el Wendigo fue alguna vez un ser humano que recurrió al canibalismo para sobrevivir al invierno. Con el tiempo perdió toda humanidad y adquirió velocidad sobrehumana y un hambre insaciable.

## Habilidades

- **Imitación de voces humanas** para atraer presas hacia el bosque.
- **Fuerza y velocidad extremas**, además de piel resistente a balas comunes.
- **Hibernación** durante largos periodos entre cacerías.

## Debilidades

- **Fuego**: pistolas de bengalas, cócteles molotov o antorchas.
- **Símbolos anasazi** de protección para mantenerlo fuera de un perímetro.
MD,
            ],
            [
                'user' => $admin,
                'category' => 'monstruos',
                'name' => 'Leviatán',
                'slug' => 'leviatan',
                'danger_level' => 'Apocalíptico',
                'status' => CharacterStatus::Published,
                'seasons' => [7],
                'excerpt' => 'Las primeras bestias creadas por Dios antes de los ángeles, encerradas en el Purgatorio por su voracidad incontrolable.',
                'body' => <<<'MD'
## Historia

Liberados accidentalmente cuando Castiel absorbió las almas del Purgatorio, los Leviatanes se infiltraron en corporaciones y gobiernos humanos bajo el liderazgo de Dick Roman para convertir a la humanidad en una granja alimenticia.

## Habilidades

- **Cambio de forma perfecto**, copiando recuerdos y ADN de sus víctimas.
- **Inmunidad a armas angelicales** y capacidad de neutralizar ángeles.
- **Regeneración acelerada**, incluso tras ser decapitados si la cabeza permanece cerca.

## Debilidades

- **Bórax (borato de sodio)**: quema su piel como ácido y los ralentiza temporalmente.
- **Hueso de un mortal justo** bañado en la sangre de los tres caídos (para matar a su líder).
MD,
            ],
            [
                'user' => $hunter,
                'category' => 'fantasmas-y-espiritus',
                'name' => 'La Dama de Blanco',
                'slug' => 'la-dama-de-blanco',
                'danger_level' => 'Medio',
                'status' => CharacterStatus::Published,
                'seasons' => [1],
                'excerpt' => 'Espíritu vengativo de Constance Welch que acecha carreteras solitarias buscando castigar a hombres infieles.',
                'body' => <<<'MD'
## Historia

Tras descubrir la infidelidad de su esposo, Constance Welch ahogó a sus hijos en un ataque de locura y luego se quitó la vida. Su espíritu quedó atrapado cerca del puente donde murió, atacando a conductores solitarios.

## Habilidades

- **Teletransportación** y aparición repentina dentro de vehículos.
- **Manipulación mecánica y eléctrica** (bloqueo de puertas, encendido de motores).
- **Intangibilidad** frente a golpes físicos comunes.

## Debilidades

- **Sal pura** (balas de sal gruesa) y **hierro frío** para dispersarla temporalmente.
- **Quemar sus restos** o enfrentarla con aquello que más teme (en su caso, el regreso a su hogar).
MD,
            ],
            [
                'user' => $admin,
                'category' => 'demonios',
                'name' => 'Lilith',
                'slug' => 'lilith',
                'danger_level' => 'Apocalíptico',
                'status' => CharacterStatus::Published,
                'seasons' => [3, 4, 15],
                'excerpt' => 'El primer demonio jamás creado por Lucifer y último de los 66 Sellos que mantenían cerrada la Jaula.',
                'body' => <<<'MD'
## Historia

Como demonio de ojos blancos y primogénita del Infierno, Lilith encabezó la ruptura de los 66 Sellos. Su propia muerte a manos de Sam Winchester en el convento de Santa María fue el sello final que liberó a Lucifer.

## Habilidades

- **Luz blanca destructiva** capaz de arrasar habitaciones enteras.
- **Inmunidad al cuchillo de Ruby** y dominio absoluto sobre otros demonios.
- **Control de contratos infernales** y sabuesos infernales.

## Debilidades

- **Poderes psíquicos potenciados** por sangre demoníaca.
- **Armas divinas** y arcángeles.
MD,
            ],
            [
                'user' => $admin,
                'category' => 'entidades-primordiales',
                'name' => 'Amara (La Oscuridad)',
                'slug' => 'amara-la-oscuridad',
                'danger_level' => 'Apocalíptico',
                'status' => CharacterStatus::Published,
                'seasons' => [11, 15],
                'excerpt' => 'Hermana mayor de Dios y fuerza primordial anterior al tiempo, sellada durante eones mediante la Marca de Caín.',
                'body' => <<<'MD'
## Historia

Para poder crear el universo, Dios y sus cuatro arcángeles tuvieron que encerrar a la Oscuridad, usando la Marca como cerradura. Al ser eliminada la Marca del brazo de Dean Winchester, Amara quedó libre y comenzó a consumir almas para recuperar su poder total.

## Habilidades

- **Omnipotencia primordial** comparable a la de Dios.
- **Absorción de almas** y destrucción instantánea de ángeles y demonios.
- **Inmunidad total** a cualquier arma mortal, infernal o celestial.

## Debilidades

- **Luz concentrada extrema** (requiriendo millones de almas o el poder combinado de Dios y arcángeles, aunque destruirla rompería el equilibrio cósmico).
MD,
            ],
            [
                'user' => $hunter,
                'category' => 'monstruos',
                'name' => 'Cambiaformas (Shapeshifter)',
                'slug' => 'cambiaformas',
                'danger_level' => 'Medio',
                'status' => CharacterStatus::Draft,
                'seasons' => [1, 2, 4, 6, 9, 13],
                'excerpt' => 'Borrador de investigación sobre los cambiaformas clásicos y cómo detectarlos mediante reflejos en cámara.',
                'body' => <<<'MD'
## Notas de campo (Borrador)

Los cambiaformas mudan su piel para adoptar la identidad física y parte de los recuerdos de sus víctimas. En grabaciones de video o fotografías con flash, sus ojos muestran un característico destello plateado.

## Debilidades confirmadas

- **Plata pura** directa al corazón.
MD,
            ],
        ];

        foreach ($charactersData as $data) {
            $character = Character::query()->firstOrNew(['slug' => $data['slug']]);
            $character->user_id = $data['user']->id;
            $character->fill([
                'category_id' => $categories[$data['category']]->id,
                'name' => $data['name'],
                'excerpt' => $data['excerpt'],
                'body' => $data['body'],
                'status' => $data['status'],
                'danger_level' => $data['danger_level'],
            ]);
            $character->save();

            $seasonIds = collect($data['seasons'])
                ->map(fn (int $num) => $seasons[$num]->id)
                ->all();

            $character->seasons()->sync($seasonIds);
        }
    }
}
