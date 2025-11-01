<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RouteSeeder extends Seeder
{
    public function run()
    {
        $quartiersParVille = [
            // Casablanca
            'Casablanca' => [
                'Anfa', 'Maârif', 'Sidi Belyout', 'Sidi Bernoussi', 'Hay Mohammadi',
                'Roches Noires', 'Aïn Sebaâ', 'Hay Hassani', 'Mers Sultan', 'Sidi Othmane',
                'Sbata', 'Ben M\'Sick', 'Moulay Rachid', 'Aïn Chock', 'Sidi Moumen',
                'Aïn Diab', 'Bourgogne', 'Racine', 'Gauthier', 'Californie',
                'Oasis', 'Beauséjour', 'CIL', 'Derb Sultan', 'Oulfa',
                'Lissasfa', 'Sidi Maârouf', 'Hay El Qods', 'Hay El Hana', 'Hay Nassim',
                'Hay El Farah', 'Hay Inara', 'Hay Salam', 'Hay Al Amal', 'Hay Al Falah',
                'Hay Al Wahda', 'Hay El Baraka', 'Hay El Matar', 'Hay El Houda',
                'Hay El Massira', 'Hay El Jadid', 'Hay El Yassmine', 'Hay El Wifaq',
                'Hay El Firdaws', 'Hay El Badr', 'Hay El Amal', 'Hay El Azhar',
                'Hay El Mostakbal', 'Hay El Manar'
            ],
            
            // Rabat
            'Rabat' => [
                'Agdal', 'Hay Riad', 'Souissi', 'Aviation', 'Nahda',
                'Massira', 'Hay El Fath', 'Taqaddoum', 'Youssoufia', 'Hay Nahda 1',
                'Hay Nahda 2', 'Hay Ennahda (Taqaddoum)', 'Riad Al Andalous', 'Al Wifaq',
                'Mabella', 'Zahrour', 'Ibn Sina', 'Oulfa', 'Riyad Essalam', 'Hassan',
                'Médina', 'Les Oudayas', 'Bab El Had', 'Mellah', 'L\'Océan',
                'Plage de Rabat', 'Kasbah des Oudayas', 'Avenue Mohammed V',
                'Yacoub El Mansour', 'Akkari', 'Hay Karima', 'Hay Inara', 'Hay Chouhada',
                'Hay El Amal', 'Hay Al Qods', 'Hay Essalam', 'Hay Salam', 'Témara',
                'Quartier Administratif', 'Quartier des Ministères', 'Quartier Diplomatique',
                'Quartier de l\'ONU', 'Quartier de la Banque Mondiale'
            ],
            
            // Fès
            'Fès' => [
                'Fès El Bali', 'Fès El Jedid', 'Médina de Fès', 'Ziat', 'Bab Boujloud',
                'Batha', 'R\'cif', 'Andalous', 'Talaa Sghira', 'Talaa Kebira',
                'Ben Slimane', 'Sidi Boujida', 'Sidi Harazem', 'Bab Guissa', 'Dar Dbibegh',
                'Route d\'Immouzer', 'Route de Sefrou', 'Route d\'Aïn Chkef', 'Hay Saada',
                'Hay Zohour', 'Hay Atlas', 'Hay Al Amal', 'Hay Al Qods', 'Hay Annour',
                'Hay Ennasr', 'Hay El Matar', 'Hay El Fath', 'Hay Essalam', 'Hay Lalla Soukaina',
                'Hay Mont Fleuri', 'Hay Massira', 'Hay Karima', 'Hay Tghat', 'Hay Al Wahda',
                'Hay Al Amal', 'Hay Irfane', 'Hay Jnane El Mekki', 'Hay Tarik', 'Hay Benjelloun',
                'Hay Zouagha', 'Hay Lalla Meryem', 'Hay Saiss', 'Aïn Kadous', 'Aïn Chkef',
                'Doukkarat', 'Ain Nokbi', 'Oued Fès', 'Sidi Brahim', 'Sidi Hrazem', 'Zouagha'
            ],
            
            // Marrakech
            'Marrakech' => [
                'Médina', 'Gueliz', 'Hivernage', 'Sidi Youssef Ben Ali', 'Mellah',
                'Kasbah', 'Bab Doukkala', 'Bab El Khemis', 'Daoudiate', 'Azli',
                'Sidi Ghanem', 'Hay Mohammadi', 'Hay Hassani', 'Hay Saada', 'Hay Targa',
                'Hay Al Massar', 'Hay Chrifia', 'Hay Mabrouka', 'Hay Mhamid', 'Hay Azzouzia',
                'Hay Rahma', 'Hay El Houda', 'Hay Menara', 'Hay Annakhil', 'Hay Moulay Rachid',
                'Hay Sidi Brahim', 'Hay Samlalia', 'Hay Sidi Abbad', 'Hay Izdihar',
                'Hay Zitoune', 'Hay El Qods', 'Route de Casablanca', 'Route de Fès',
                'Route d\'Amizmiz', 'Route de Tahanaout', 'Route de l\'Ourika', 'Douar El Gnaoua',
                'Douar Skouila', 'Douar Ait Ikkou', 'Douar Lahfya', 'Douar Abiad',
                'Douar Ouled Amer', 'Douar Oulad Dlim', 'Douar Boudriba'
            ],
            
            // Tanger
            'Tanger' => [
                'Médina', 'Marshan', 'Malabata', 'Boukhalef', 'Iberie',
                'Malabata', 'Beni Makada', 'Achakar', 'Tanja Balia', 'Charf',
                'Branes', 'Marchan', 'Bir Rami', 'Mghogha', 'Tanja Al-Mahdia',
                'Tarik', 'Zitoune', 'Ksar Sghir', 'Souk Kbir', 'Gzenaya',
                'Ain Sebaa', 'Boulevard Mohamed VI', 'Ain Lahd', 'Boulevard Pasteur',
                'Rmilat', 'Hay Mohammadi', 'Hay El Irfane', 'Hay Al Matar'
            ],
            
            // Agadir
            'Agadir' => [
                'Anza', 'Founti', 'Talborjt', 'Al Massira', 'Dcheira',
                'Hay Mohammadi', 'Al Qods', 'Tikiouine', 'Lqssaba', 'Taddart',
                'Beni Makada', 'Yachech', 'Ait Melloul', 'Inzegane', 'Imi Ouaddar',
                'Tiznit', 'Inezgane', 'Tabt'
            ],
            
            // Meknès
            'Meknès' => [
                'Médina', 'Ain Agba', 'Al Qods', 'Agdal', 'Al Mansour',
                'Hay Essalam', 'Hay Riad', 'Oued Fecht', 'Sidi Bouzid',
                'Sidi Kacem', 'Riad Yacoub El Mansour', 'Taddart', 'Tafoghalt',
                'Oued El Makhazine', 'Sidi Said', 'Dar El Kebdani'
            ],
            
            // Oujda
            'Oujda' => [
                'Médina', 'Bni Znassen', 'Boulevard Mohamed V', 'Gare Oujda',
                'Hay Mohammadi', 'Hay El Qods', 'Hay Salam', 'Al Irfane',
                'Sidi Yahya', 'Ain Sebaa', 'Sidi Maârouf', 'Hay Hassani',
                'Bouchouata', 'Sidi Boubker', 'Nador'
            ],
            
            // Tétouan
            'Tétouan' => [
                'Médina', 'Hay Mohammadi', 'Boulevard Hassan II', 'Hay El Matar',
                'Sidi Bouabid', 'Hay El Maârif', 'Charf', 'Jbel Mghilez',
                'Bir Achraâ', 'Boughaz', 'Mghogha', 'Al Qasr', 'Ouled Hammou',
                'Sidi Abdelmoumen', 'Hay Riad', 'Hay El Andalus', 'Hay El Fajr',
                'Hay El Qods', 'Hay Oulfa', 'Hay Essalam', 'Hay El Mansour',
                'Hay Ennakhil', 'Hay Ennassr', 'Al Amal', 'Derb El Hammam',
                'Laâroussi', 'Aïn Chkef', 'Agdal'
            ],
            
            // Kénitra
            'Kénitra' => [
                'Centre-ville', 'Hay Al Maghrib Al Arabi', 'Hay El Bahja',
                'Hay El Kenz', 'Hay Al Amal', 'Hay El Mahatta', 'Hay El Hadra',
                'Hay Ennahda', 'Quartier Industriel', 'Quartier El Moustakbal',
                'Quartier La Colline', 'Quartier Chawki', 'Quartier Essaada',
                'Quartier Oum Errabiaa', 'Quartier Saadi'
            ],
            
            // Safi
            'Safi' => [
                'Bloc Tahiri', 'Derb Omar', 'Hay Al Farah', 'Hay Al Irak',
                'Hay Alouane', 'Hay El Kamal', 'Hay El Kheir', 'Hay Hassani',
                'Hay Al Qods', 'Hay Al Amal', 'Hay Ennour', 'Hay Al Wifaq',
                'Hay Al Falah', 'Hay Nassim', 'Hay Al Matar', 'Hay El Bassatine',
                'Hay Al Massira', 'Hay Moulay Rachid', 'Hay Errazi', 'Hay Al Irfane',
                'Lotissement Oum Rabii', 'Hay Al Mostakbal'
            ],
            
            // El Jadida
            'El Jadida' => [
                'Centre-ville', 'Hay Salam', 'Hay Mohammadi', 'Hay Laaroussia',
                'Hay Al Irfane', 'Hay Fathallah', 'Hay Ennakhil',
                'Quartier Tamesloht', 'Quartier Souk Sebt', 'Quartier Ain Asserdoun',
                'Quartier Oued Zem', 'Quartier Oued Zem Al Jadid', 'Quartier Sidi Ayoub',
                'Quartier Rahala'
            ],
            
            // Khouribga
            'Khouribga' => [
                'Centre-ville', 'Quartier Al Amal', 'Quartier El Massira',
                'Quartier Hay Salam', 'Quartier Hay Mohammadi', 'Quartier Oued Zem',
                'Quartier Anfa', 'Quartier Al Matar', 'Quartier Derb Jdid',
                'Quartier El Moustakbal', 'Quartier Boulaouane', 'Quartier Lala Aicha',
                'Quartier Ain Diab', 'Quartier Ain Sbaa', 'Quartier Laâdila',
                'Quartier Al Falah', 'Quartier Hassan II', 'Quartier Sidi Bouzid',
                'Quartier Sidi Moussa', 'Quartier Oulad Hassoune', 'Quartier Oulad Hamdane'
            ],
            
            // Nador
            'Nador' => [
                'Mirador', 'Hay Morabitine', 'Hay Issly', 'Hay Sabadi',
                'Quartier Cala Bonita', 'Hay Madrid', 'Hay Al Massira',
                'Hay Al Qods', 'Hay Imzouren', 'Hay Sidi Abid', 'Hay Al Amal',
                'Hay Chabab', 'Hay Targuist', 'Hay Ajdir', 'Hay Arbi Meziane',
                'Hay Sidi Bouayach', 'Hay Imzoughen', 'Hay Ifri', 'Hay Boukidan',
                'Hay Ait Youssef Ou Ali'
            ],
            
            // Beni Mellal
            'Beni Mellal' => [
                'Centre-ville', 'Hay Al Amal', 'Hay Salam', 'Hay Riad',
                'Quartier OCP', 'Quartier El Moukawil', 'Quartier Al Massira',
                'Quartier Al Mansour', 'Quartier Al Wahda', 'Quartier Al Ihssane',
                'Quartier El Houda', 'Quartier Tighanimine', 'Quartier Oued Zem',
                'Quartier El Amal'
            ],
            
            // Taza
            'Taza' => [
                'Centre-ville', 'Boulevard Mohammed V', 'Quartier Al Massira',
                'Quartier El Ouali', 'Quartier Al Amal', 'Quartier Taourirt',
                'Quartier Al Jabal', 'Quartier Al Khaïma', 'Quartier Bab Sebta',
                'Quartier Oued Smar', 'Quartier Al Manar', 'Quartier Al Irfane',
                'Quartier Sidi Salem', 'Quartier Ait Mzal', 'Quartier Rmel'
            ],
            
            // Mohammedia
            'Mohammedia' => [
                'Centre Ville', 'Al Amal', 'Al Massira', 'Hay Hassani',
                'Hay Ryad', 'Hay Ennakhil', 'Hay Al Qods', 'Bir Rami',
                'Sidi Bouzid', 'Hay Mohammedia', 'Quartier El Mansour',
                'Quartier Anfa', 'Quartier Ain Atig', 'Hay Essalam',
                'Hay Lalla Meriem', 'Hay Moulay Rachid', 'Sidi El Bachir'
            ],
            
            // Berkane
            'Berkane' => [
                'Hay Salam', 'Hay Al Qods', 'Hay El Boustane', 'Hay El Amal',
                'Hay Ennasr', 'Hay Essalam', 'Hay Annahda', 'Hay Moulay Ali Chérif',
                'Centre Ville', 'Hay Al Mostakbal', 'Hay El Wafa', 'Hay El Matar',
                'Lotissement Abraj Berkane', 'Hay Boudinar', 'Hay El Majd',
                'Douar El Atamna', 'Hay Zitoune', 'Hay El Fath', 'Hay Ennouzha'
            ],
            
            // Settat
            'Settat' => [
                'Centre-ville', 'Hay Salam', 'Hay Mohammadi', 'Hay Laaroussia',
                'Hay Al Irfane', 'Hay Fathallah', 'Hay Ennakhil',
                'Quartier Tamesloht', 'Quartier Souk Sebt', 'Quartier Ain Asserdoun',
                'Quartier Oued Zem', 'Quartier Oued Zem Al Jadid', 'Quartier Sidi Ayoub',
                'Quartier Rahala', 'Quartier Oulad Yahya', 'Quartier El Fadl',
                'Quartier Al Mouahidine', 'Quartier Al Hassani', 'Quartier Al Maaden',
                'Quartier Agdal', 'Quartier Al Baraka'
            ],
            
            // Larache
            'Larache' => [
                'Hay Al Qods', 'Hay Al Wifaq', 'Hay Ennour', 'Nouvelle Ville',
                'Ancienne Médina', 'Hay Al Fath', 'Hay Al Irfane', 'Hay Al Amal',
                'Lotissement Anas', 'Hay Mghougha', 'Lotissement Badr', 'Hay Salam',
                'Hay Al Wahda', 'Lotissement Saada', 'Quartier Industriel',
                'Hay Rahma', 'Hay Nasr', 'Hay Chabab', 'Hay El Kheir', 'Hay Al Matar'
            ],
            
            // Al Hoceïma
            'Al Hoceïma' => [
                'Bab Jemaa', 'Bab Oqla', 'Bab Alouane', 'Hay El Moukawama',
                'Hay Al Karama', 'Hay Al Wahda', 'Quartier Souika',
                'Quartier Fes', 'Quartier Sidi Bouali', 'Quartier El Mjamaa',
                'Quartier Oued Amlil', 'Quartier Jbel Taza', 'Quartier Boudnib',
                'Quartier Al Bayda', 'Quartier Douar Oulad Ali',
                'Quartier Douar Al Moukhtara', 'Quartier El Maghrib Al Arabi'
            ],
            
            // Errachidia
            'Errachidia' => [
                'Hay Al Wahda', 'Hay Al Massira', 'Hay Zerktouni', 'Hay Al Qods',
                'Hay Al Fath', 'Hay Salam', 'Hay Al Mostaqbal', 'Hay Mohammadi',
                'Hay Tafilalt', 'Hay Aït Oufella', 'Hay Hassan II', 'Hay El Jdid',
                'Hay Ksar Souk', 'Hay Jorf El Melha', 'Hay Moulay Ali Cherif',
                'Hay Lalla Mimouna', 'Hay Oued Ziz', 'Hay Tamssint', 'Hay Bougafer'
            ],
            
            // Ouarzazate
            'Ouarzazate' => [
                'Kasbah Taourirt', 'Tassoumaat', 'Tabounte', 'Tarmigte',
                'Hay Al Wahda', 'Hay Al Massira', 'Hay Al Qods', 'Hay Tassila',
                'Hay Tassoumaat', 'Hay Al Mansour Eddahbi', 'Hay Aït Kdif',
                'Hay Talmasla', 'Hay Kasbah', 'Hay Skoura', 'Hay Tifoultoute',
                'Hay Aït Ben Haddou', 'Hay Tigmi', 'Hay Ouarzazate Centre',
                'Hay Amerzou'
            ],
            
            // Guelmim
            'Guelmim' => [
                'Hay Al Massira', 'Hay Al Wahda', 'Hay Al Qods', 'Hay Anas',
                'Hay Targante', 'Hay Ennahda', 'Hay Ait Baamrane', 'Hay Zerktouni',
                'Hay Essalam', 'Hay Al Amal', 'Hay Aghlal', 'Centre-ville',
                'Hay El Mostakbal', 'Hay El Fath', 'Hay Al Atlas'
            ],
            
            // Dakhla
            'Dakhla' => [
                'Centre-ville', 'Hay Salam', 'Hay Al Mansour', 'Hay Al Matar',
                'Hay Al Firdous', 'Quartier Industriel', 'Douar Oulad Amrane',
                'Douar Sidi Ahmed', 'Douar Beni Bouayach', 'Douar Oulad Moussa',
                'Douar Chabane'
            ],
            
            // Laâyoune
            'Laâyoune' => [
                'Centre-ville', 'Quartier Smara', 'Quartier Al Houda',
                'Quartier 9 Avril', 'Quartier Mohamed V', 'Quartier Hay Salam',
                'Quartier Al Wahda', 'Quartier Al Matar', 'Quartier Al Irfane',
                'Quartier Al Amal'
            ],
            
            // Tan-Tan
            'Tan-Tan' => [
                'Centre Ville', 'Hay Al Qods', 'Hay El Massira', 'Hay Al Amal',
                'Hay Essalam', 'Hay Ennour', 'Hay El Wahda', 'Hay Al Fath',
                'Hay Zerktouni', 'Hay Nahda', 'Hay El Bassatine', 'Hay Chouhada',
                'Douar Bouzid', 'Douar Ouled Ben Ali', 'Douar Lkhyar',
                'Douar Sidi Ahmed', 'Douar Oulad Abdellah', 'Douar Mgharet'
            ],
            
            // Taourirt
            'Taourirt' => [
                'Centre Ville', 'Quartier Al Massira', 'Quartier Al Firdaws',
                'Quartier Lalla Meryem', 'Quartier El Hassani', 'Quartier Al Amal',
                'Quartier Tighremt', 'Quartier Sidi Boubker', 'Quartier Tighza'
            ],
            
            // Khemisset
            'Khemisset' => [
                'Centre-ville', 'Quartier Al Massira', 'Quartier Yamaa',
                'Quartier Kbour', 'Quartier Nkhila', 'Quartier Roches Noires',
                'Quartier Hay Al Waouda', 'Quartier Ksar', 'Quartier Maatallah',
                'Quartier Oum Dbaâ'
            ],
            
            // Taroudant
            'Taroudant' => [
                'Centre-ville', 'Hay Ennakhil', 'Hay El Wahda', 'Hay Al Amal',
                'Quartier Oulad Ayyad', 'Quartier Oulad Moussa', 'Douar Boudoud',
                'Douar El Moutarid', 'Douar Chkara', 'Douar Bani Ider'
            ],
            
            // Tiflet
            'Tiflet' => [
                'Centre-ville', 'Quartier El Moukhtari', 'Quartier Oulad Rahmoune', 
                'Quartier Sidi Bouzid'
            ],
            
            // Azrou
            'Azrou' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Oued Zem
            'Oued Zem' => [
                'Centre Ville', 'Hay Essalam', 'Hay Al Massira', 'Hay Al Wahda',
                'Hay Annasr', 'Hay El Amal', 'Hay El Qods', 'Hay El Fath',
                'Douar Ouled Bouaziz', 'Douar Ouled Hcine', 'Douar Ouled Boughanem',
                'Douar Ouled Hjira', 'Douar El Aouamer', 'Douar Ghnadra',
                'Douar Laamria', 'Douar Koudia', 'Douar Zmamra'
            ],
            
            // Sidi Kacem
            'Sidi Kacem' => [
                'Centre Ville', 'Hay Lalla Amina', 'Hay Salam', 'Hay Al Qods',
                'Hay Essafa', 'Hay Ennakhil', 'Hay El Fath', 'Hay Al Wahda',
                'Hay Zerktouni', 'Hay Annahda', 'Hay Al Massira', 'Hay El Amal',
                'Douar Aït Lahcen', 'Douar Aït Brahim', 'Douar Aït Hcine', 
                'Douar Tamazirt'
            ],
            
            // Sidi Slimane
            'Sidi Slimane' => [
                'Hay Riyad', 'Hay Nahda', 'Hay El Amal', 'Hay El Fath',
                'Hay El Massira', 'Hay El Qods', 'Hay Al Wifaq', 'Hay Essalam',
                'Hay Zerktouni', 'Hay El Mohammadi', 'Centre Ville', 'Hay Al Azhar',
                'Hay Lalla Amina', 'Hay El Bassatine', 'Hay Chabab'
            ],
            
            // Sidi Bennour
            'Sidi Bennour' => [
                'Centre-ville', 'Quartier Oasis', 'Zone Artisanale', 
                'Quartier El Moustakbal'
            ],
            
            // Fkih Ben Salah
            'Fkih Ben Salah' => [
                'Centre Ville', 'Hay Al Moukawama', 'Hay Ennakhil',
                'Hay El Maarif', 'Quartier Industriel', 'Hay Al Amal'
            ],
            
            // Témara
            'Témara' => [
                'Centre Ville', 'Hay Nahda', 'Hay El Wifaq', 'Hay Essalam',
                'Hay El Fath', 'Hay Massira 1', 'Hay Massira 2', 'Hay Massira 3',
                'Hay Massira 5', 'Hay Al Kawtar', 'Hay Annahda', 'Hay El Qods',
                'Hay Oum Keltoum', 'Ain Atiq', 'Sidi Yahya Zaer',
                'Skhirat (zone urbaine liée)', 'El Harhoura', 'Val d\'Or',
                'Ain el Aouda', 'Résidence Riad', 'Lotissement Oum Rabii',
                'Hay Al Izdihar'
            ],
            
            // Tinghir
            'Tinghir' => [
                'Centre Tinghir', 'Hay Ait Souss', 'Hay Al Massira', 'Hay El Wahda',
                'Hay Taddart', 'Hay Essalam', 'Hay Al Amal', 'Hay El Qods',
                'Hay Tilila', 'Douar Ait Snan', 'Douar Ait El Farsi',
                'Douar Ait Boukhlal', 'Douar Ait Oussalem', 'Douar Ait Souka',
                'Douar Ait Hani', 'Douar Ait Ziri', 'Imider', 'Tizgui',
                'Tinghir Mellah', 'Tinghir Kasbah', 'Afella N\'Toudgha',
                'Toudgha El Oulia', 'Toudgha El Sefliya'
            ],
            
            // Midelt
            'Midelt' => [
                'Centre Midelt', 'Hay Ennakhil', 'Hay Al Amane', 'Hay Al Massira',
                'Hay Essalam', 'Hay Al Ikhlass', 'Douar Tazoult', 'Douar Aït Bouguemez',
                'Douar Tichka', 'Douar Azib N\'Frah', 'Douar Tizi Ousli',
                'Douar Tizi n\'Farkha', 'Douar Tizi n\'Bouguemmez', 'Douar Ifri',
                'Douar Imtouguer', 'Douar Tizi Mzik', 'Douar Tizi Ghoulmane',
                'Douar Tizi Ouirane'
            ],
            
            // Guercif
            'Guercif' => [
                'Centre Guercif', 'Hay Lqods', 'Hay Ennakhil', 'Hay Al Amal',
                'Hay Al Massira', 'Quartier Industriel', 'Douar Ain Chegag',
                'Douar Bouhlal', 'Douar Oulad Saïd', 'Douar Tafrant',
                'Douar Tizi N\'Irtil', 'Douar Tizi Ouirane',
                'Douar Sidi Abdelmoumen', 'Douar Tizi n\'Bouguemez'
            ],
            
            // Youssoufia
            'Youssoufia' => [
                'Centre Ville', 'Hay Nahda', 'Hay Salam', 'Hay Massira',
                'Hay Al Qods', 'Hay Zerktouni', 'Hay Lalla Mimouna', 'Hay Al Amal',
                'Hay Al Wahda', 'Hay El Farah', 'Hay El Fath', 'Hay Chouhada',
                'Hay El Bassatine', 'Hay Essalam', 'Douar Ouled Slimane',
                'Douar El Barka', 'Douar Oulad Hcine', 'Douar Moul Lakrab',
                'Douar El Menzeh'
            ],
            
            // Jerada
            'Jerada' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Sidi Bouzid', 
                'Quartier Administratif'
            ],
            
            // Boujdour
            'Boujdour' => [
                'Centre-ville', 'Quartier administratif', 'Quartier commercial',
                'Quartier plage', 'Douar Boujdour', 'Hay Al Mouahidine',
                'Hay Al Amal', 'Quartier Oued Eddahab', 'Quartier Youssoufia'
            ],
            
            // Smara
            'Smara' => [
                'Centre Ville', 'Quartier Smara', 'Quartier Al Houda',
                'Quartier 9 Avril', 'Quartier Mohamed V', 'Quartier Hay Salam',
                'Quartier Al Wahda', 'Quartier Al Matar', 'Quartier Al Irfane',
                'Quartier Al Amal'
            ],
            
            // Zagora
            'Zagora' => [
                'Centre-ville', 'Quartier Al Mouahidine', 'Quartier El Houda',
                'Quartier Al Amal', 'Quartier Tazarine', 'Quartier Al Amal Al Jadid',
                'Quartier El Qods', 'Quartier Tinfou'
            ],
            
            // Tiznit
            'Tiznit' => [
                'Centre-ville', 'Quartier Industriel', 'Zone Agricole', 
                'Quartier El Oulfa'
            ],
            
            // Tata
            'Tata' => [
                'Centre-ville', 'Quartier Tissint', 'Quartier Foum Zguid',
                'Quartier Irherm', 'Quartier Imintanoute', 'Quartier Taznakht',
                'Quartier Tissaf'
            ],
            
            // Chefchaouen
            'Chefchaouen' => [
                'Médina', 'Kasbah', 'Ain Jdid', 'Bab Ssour', 'Bab El Hama',
                'Bab Laasrara', 'Bab Tissouka', 'Douar Sebta', 'Douar El Ghzal'
            ],
            
            // Ouezzane
            'Ouezzane' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Résidentiel', 
                'Zone Agricole'
            ],
            
            // Ait Melloul
            'Ait Melloul' => [
                'Centre Ville', 'Quartier Aït Melloul', 'Quartier Jamaa', 
                'Zone Marchande'
            ],
            
            // Ain Harrouda
            'Ain Harrouda' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Ain Taoujdate
            'Ain Taoujdate' => [
                'Centre Ville', 'Quartier Industriel', 'Quartier El Maârif', 
                'Zone Agricole'
            ],
            
            // Akhfenir
            'Akhfenir' => [
                'Centre Ville', 'Quartier Plage', 'Quartier Résidentiel', 
                'Zone Touristique'
            ],
            
            // Akhourib
            'Akhourib' => [
                'Centre Ville', 'Quartier Industriel', 'Zone Agricole', 
                'Quartier El Oulfa'
            ],
            
            // Aklim
            'Aklim' => [
                'Centre Ville', 'Quartier Agricole', 'Quartier Résidentiel', 
                'Zone Industrielle'
            ],
            
            // Aourir
            'Aourir' => [
                'Centre Ville', 'Quartier Plage', 'Quartier des Pêcheurs', 
                'Zone Touristique'
            ],
            
            // Arfoud
            'Arfoud' => [
                'Centre Ville', 'Quartier Ksar Abdelhadi', 'Quartier Marché', 
                'Zone Désertique'
            ],
            
            // Assilah
            'Assilah' => [
                'Médina', 'Plage Nord', 'Plage Sud', 'Quartier des Artisans'
            ],
            
            // Azemmour
            'Azemmour' => [
                'Medina', 'Hay Salam', 'Hay Zerktouni', 'Hay Al Massira',
                'Hay El Wifaq', 'Hay Taddart', 'Hay Mohammadi', 'Hay Essalam',
                'Hay Essafa', 'Douar El Baraka', 'Hay El Kasbah', 'Sidi Ouassay',
                'Azemmour Ouzguiti', 'Hay Ennahda', 'Hay Lalla Mimouna'
            ],
            
            // Azilal
            'Azilal' => [
                'Centre-ville', 'Quartier Ighil M\'Rabet', 'Quartier Ait Oumalou',
                'Quartier Tizi n\'Tazaghart', 'Zone Agricole'
            ],
            
            // Ben Guerir
            'Ben Guerir' => [
                'Centre-ville', 'Quartier El Mansour', 'Quartier Oulad El Kheir', 
                'Quartier Sidi Abdelmoula'
            ],
            
            // Ben Ahmed
            'Ben Ahmed' => [
                'Centre Ville', 'Quartier Industriel', 'Zone Agricole', 
                'Quartier El Oulfa'
            ],
            
            // Bejaad
            'Bejaad' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Boujniba
            'Boujniba' => [
                'Centre Ville', 'Quartier Industriel', 'Zone Agricole', 
                'Quartier El Oulfa'
            ],
            
            // Boulemane
            'Boulemane' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Bouznika
            'Bouznika' => [
                'Centre-ville', 'Quartier Oulad Said', 'Quartier Ain Asserdoun',
                'Quartier Bouznika', 'Zone Agricole'
            ],
            
            // Bradia
            'Bradia' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Chichaoua
            'Chichaoua' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Demnate
            'Demnate' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Deroua
            'Deroua' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Drarga
            'Drarga' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // El Hajeb
            'El Hajeb' => [
                'Médina', 'Quartier Hassan II', 'Quartier des Pêcheurs', 'Plage'
            ],
            
            // El Kelaa des Sraghna
            'El Kelaa des Sraghna' => [
                'Centre Ville', 'Quartier La Marinera', 'Quartier Mellah', 
                'Zone Portuaire'
            ],
            
            // El Ksiba
            'El Ksiba' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Essaouira
            'Essaouira' => [
                'Centre-ville', 'Quartier administratif', 'Quartier commercial',
                'Quartier Hassan II', 'Quartier El Moustakbel', 'Quartier Al Wahda',
                'Quartier Al Firdous', 'Quartier Al Salam'
            ],
            
            // Fquih Ben Salah
            'Fquih Ben Salah' => [
                'Centre Ville', 'Hay Al Moukawama', 'Hay Ennakhil',
                'Hay El Maarif', 'Quartier Industriel', 'Hay Al Amal'
            ],
            
            // Fnideq
            'Fnideq' => [
                'Al Massira', 'Les Palmiers', 'Douar El Oulja', 'Cité Nouvelle'
            ],
            
            // Gourrama
            'Gourrama' => [
                'Centre Ville', 'Quartier Oued Gourrama', 'Quartier Al Moussala', 
                'Zone Agricole'
            ],
            
            // Had Kourt
            'Had Kourt' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Harhoura
            'Harhoura' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Ifrane
            'Ifrane' => [
                'Centre-ville', 'Quartier Oufella', 'Quartier des Arts', 
                'Quartier Tizi N\'Tichka'
            ],
            
            // Ighrem
            'Ighrem' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Imzouren
            'Imzouren' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Inzegane
            'Inzegane' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Jorf
            'Jorf' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Kariat Arekmane
            'Kariat Arekmane' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Kasba Tadla
            'Kasba Tadla' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Kelaat Mgouna
            'Kelaat Mgouna' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Ksar El Kebir
            'Ksar El Kebir' => [
                'Centre Ville', 'Hay El Oussama', 'Hay Ennakhil', 'Hay Salam',
                'Hay Al Jadid', 'Hay Lakhyayta', 'Hay Riad', 'Hay Lamrissa',
                'Zone Industrielle', 'Quartier El Massira'
            ],
            
            // Lqliâa
            'Lqliâa' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Martil
            'Martil' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Mechraâ Bel Ksiri
            'Mechraâ Bel Ksiri' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Mehdia
            'Mehdia' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Missour
            'Missour' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Moulay Bousselham
            'Moulay Bousselham' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Moulay Driss Zerhoun
            'Moulay Driss Zerhoun' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Moulay Yaâcoub
            'Moulay Yaâcoub' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Moulay Idriss
            'Moulay Idriss' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Oualidia
            'Oualidia' => [
                'Centre Ville', 'Quartier Plage', 'Quartier Oualidia Nord', 
                'Quartier Oualidia Sud'
            ],
            
            // Ouazzane
            'Ouazzane' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Ouled Ayad
            'Ouled Ayad' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Ouled Teima
            'Ouled Teima' => [
                'Centre-ville', 'Quartier Industriel', 'Quartier Al Amal', 
                'Quartier Hassan II'
            ],
            
            // Rehamna
            'Rehamna' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Rissani
            'Rissani' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Saidia
            'Saidia' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Salé
            'Salé' => [
                'Centre-ville', 'Hay Al Irfane', 'Hay Salam', 'Hay Al Amal',
                'Hay Al Wifak', 'Hay Al Qods', 'Hay Ennakhil', 'Hay Ennassr',
                'Hay Moulay Youssef', 'Hay Al Mansour', 'Hay Al Moustakbal',
                'Hay Al Waha', 'Hay Lalla Meriem', 'Quartier Industriel',
                'Quartier Bourgogne', 'Quartier El Massira', 'Quartier El Ghazal',
                'Quartier Sidi Allal El Bahraoui'
            ],
            
            // Sebt Gzoula
            'Sebt Gzoula' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Sebta
            'Sebta' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Sefrou
            'Sefrou' => [
                'Centre Ville', 'Hay El Massira', 'Hay Lalla Khadija', 'Hay Salam',
                'Hay Ennakhil', 'Hay Al Qods', 'Hay El Wahda', 'Hay Al Amal',
                'Hay Al Fath', 'Hay Zerktouni', 'Hay Annahda', 'Hay Essafa',
                'Hay Al Mostakbal', 'Douar Sidi Bouchaib', 'Douar Ain Aouda',
                'Douar Oulad Hamdane'
            ],
            
            // Sidi Allal Tazi
            'Sidi Allal Tazi' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Sidi Ifni
            'Sidi Ifni' => [
                'Centre Ville', 'Quartier Industriel', 'Zone Touristique', 
                'Zone Agricole'
            ],
            
            // Sidi Rahal
            'Sidi Rahal' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Skhirat
            'Skhirat' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Souk El Arbaa
            'Souk El Arbaa' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Tahala
            'Tahala' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Tahannaout
            'Tahannaout' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Taliouine
            'Taliouine' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Tamesna
            'Tamesna' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Taounate
            'Taounate' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Tarfaya
            'Tarfaya' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Tendrara
            'Tendrara' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Tissa
            'Tissa' => [
                'Centre Ville', 'Quartier Tissa Ouest', 'Quartier Tissa Est', 
                'Zone Rurale'
            ],
            
            // Tit Mellil
            'Tit Mellil' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Touissit
            'Touissit' => [
                'Centre Ville', 'Quartier Minier', 'Quartier Douar Ouled', 
                'Zone Montagneuse'
            ],
            
            // Zag
            'Zag' => [
                'Centre Ville', 'Quartier Zag Sud', 'Quartier Zag Nord', 
                'Zone Agricole'
            ],
            
            // Zaio
            'Zaio' => [
                'Centre Ville', 'Quartier Al Amal', 'Quartier Hay Salam', 
                'Quartier Oasis'
            ],
            
            // Zemmour
            'Zemmour' => [
                'Centre Ville', 'Quartier Zemmour Ouest', 'Quartier Zemmour Est', 
                'Zone Agricole'
            ],
            
            // Zeghanghane
            'Zeghanghane' => [
                'Centre Ville', 'Quartier Zeghanghane Centre', 'Quartier Hay El Amal', 
                'Zone Rurale'
            ],
            
            // Zrarda
            'Zrarda' => [
                'Centre Ville', 'Quartier Zrarda Nord', 'Quartier Zrarda Sud', 
                'Zone Agricole'
            ]
        ];

        // Récupérer les IDs des villes depuis la base de données
        $villesIds = DB::table('villes')->pluck('id', 'nom_ville')->toArray();

        // Préparation des données pour insertion
        $dataToInsert = [];
        $now = now();

        foreach ($quartiersParVille as $nomVille => $quartiers) {
            if (isset($villesIds[$nomVille])) {
                foreach ($quartiers as $quartierName) {
                    $dataToInsert[] = [
                        'name' => $quartierName,
                        'ville_id' => $villesIds[$nomVille],
                    ];
                }
            }
        }

        // Insertion par lots pour optimisation
        DB::table('routes')->insert($dataToInsert);
    }
}