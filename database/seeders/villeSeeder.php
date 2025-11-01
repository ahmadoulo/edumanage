<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class villeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $villes = [
            'Casablanca', 'Rabat', 'Fès', 'Marrakech', 'Tanger', 'Agadir', 'Meknès', 'Oujda',
            'Tétouan', 'Kénitra', 'Safi', 'El Jadida', 'Khouribga', 'Nador', 'Beni Mellal', 'Taza',
            'Mohammedia', 'Berkane', 'Settat', 'Larache', 'Al Hoceïma', 'Errachidia', 'Ouarzazate',
            'Guelmim', 'Dakhla', 'Laâyoune', 'Tan-Tan', 'Taourirt', 'Khemisset', 'Taroudant',
            'Tiflet', 'Azrou', 'Oued Zem', 'Sidi Kacem', 'Sidi Slimane', 'Sidi Bennour',
            'Fkih Ben Salah', 'Témara', 'Tinghir', 'Midelt', 'Guercif', 'Youssoufia', 'Jerada',
            'Boujdour', 'Smara', 'Zagora', 'Tiznit', 'Tata', 'Chefchaouen', 'Ouezzane',
            'Ait Melloul', 'Ain Harrouda', 'Ain Taoujdate', 'Akhfenir', 'Akhourib', 'Aklim', 'Aourir',
            'Arfoud', 'Assilah', 'Azemmour', 'Azilal', 'Ben Guerir', 'Ben Ahmed', 'Bejaad',
            'Boujniba', 'Boulemane', 'Bouznika', 'Bradia', 'Chichaoua', 'Demnate', 'Deroua',
            'Drarga', 'El Hajeb', 'El Kelaa des Sraghna', 'El Ksiba', 'Essaouira', 'Fquih Ben Salah',
            'Fnideq', 'Gourrama', 'Had Kourt', 'Harhoura', 'Ifrane', 'Ighrem', 'Imzouren',
            'Inzegane', 'Jorf', 'Kariat Arekmane', 'Kasba Tadla', 'Kelaat Mgouna', 'Ksar El Kebir',
            'Lqliâa', 'Martil', 'Mechraâ Bel Ksiri', 'Mehdia', 'Missour', 'Moulay Bousselham',
            'Moulay Driss Zerhoun', 'Moulay Yaâcoub', 'Moulay Idriss', 'Oualidia', 'Ouarzazate',
            'Ouazzane', 'Ouled Ayad', 'Ouled Teima', 'Rehamna', 'Rissani', 'Saidia', 'Salé',
            'Sebt Gzoula', 'Sebta', 'Sefrou', 'Sidi Allal Tazi', 'Sidi Ifni', 'Sidi Rahal', 'Skhirat',
            'Souk El Arbaa', 'Tahala', 'Tahannaout', 'Taliouine', 'Tamesna',
            'Taounate', 'Tarfaya', 'Tendrara', 'Tiflet', 'Tinghir', 'Tissa', 'Tit Mellil',
            'Touissit', 'Zag', 'Zaio', 'Zemmour', 'Zeghanghane', 'Zrarda'
        ];


        foreach ($villes as $ville) {
            DB::table('villes')->insert([
                'nom_ville' => $ville,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
