<?php

use Illuminate\Database\Seeder;
use App\Models\Person;


class PersonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $persons = [
            'supervisor' => [
                'Martin',
                'Ferdy'
            ],
            'foreman' => [
                'Silalahi',
                'Dirman',
                'Rusdi',
                'Slamet Rudianto',
            ],
            'operator' => [
                'ADRI PASARIBU',
                'ANDIK',
                'bambang wicaksono',
                'bobi sinaga',
                'budi santoso',
                'danies erwin sihombing',
                'faombala sarumaha',
                'hamed',
                'hendri saragih',
                'irawan',
                'j. welkon tamahiwu',
                'lakaoni',
                'marselius andi',
                'megi',
                'sono purwanto',
                'tambrin hutapea',
                'wawan setiawan',
                'wesly sianturi',
                'yosep poly',
            ],
            'driver' => [
                'adi susanto',
                'agus wirawan',
                'ahmad maulana',
                'aldi saputra',
                'ali ridho',
                'amut',
                'ancah',
                'ardianto',
                'arman s',
                'asmad kapisa',
                'bambang h',
                'budiman',
                'dapit',
                'didi',
                'edianto',
                'egi',
                'eko suyono',
                'elvin bolang',
                'fahrianor',
                'fidi harpano',
                'garaha',
                'gibson marnangon lumban',
                'H.M aras',
                'hadi sukarno',
                'harianto',
                'harianto',
                'haryoni',
                'heri aprianto',
                'heri k',
                'heri mukti',
                'heri purniawan',
                'herliyanor',
                'immanuel candra',
                'indra jaya',
                'irwansyah',
                'jon kenedi',
                'joni',
                'jumadi',
                'jumoh',
                'laban tison',
                'lisias shellin',
                'luki mahendra',
                'm. hamidan',
                'matius hariadi gundala',
                'miswardi',
                'muhammad ilham',
                'muhammad ramadhan',
                'niki annor',
                'nino',
                'nopriyadi',
                'paride',
                'protosius',
                'redy yanto',
                'rianto',
                'rintu',
                'rudiansyah',
                's. abadi',
                's. machmud',
                'sabirin',
                'silfera',
                'supardi',
                'suprianto',
                'sutrisno',
                'ujang suyono',
                'wahyudi r',
                'yuda',
                'zaelani'
            ]
        ];

        foreach($persons as $type => $datas){
            $this->command->info('Creating ' . $type . '...');
            foreach($datas as $name){
                $person = new Person($type);
                $person->createSync(['name' => $name]);
            }
        }
    }
}
