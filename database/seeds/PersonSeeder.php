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
                'petrus andrean w'
            ],
            'foreman' => [
                'hermanto',
                'muslim',
                'sabarianto'
            ],
            'operator' => [
                'andik',
                'faombala sarumaha',
                'fuji prihatin',
                'marselius andi',
                'megi',
                'susilo dela',
                'wesly sianturi',
                'yosep poly'
            ],
            'driver' => [
                'adi susanto',
                'agus wirawan',
                'ahmad maulana',
                'bambang hermanto',
                'dapit',
                'didi',
                'eko suyono',
                'elvin bolang',
                'garaha',
                'hadi sukarno',
                'hendro',
                'hengki',
                'heri purniawan',
                'herman dasi',
                'immanuel candra',
                'ismail',
                'joni',
                'jumoh',
                'kunibertus radi',
                'miseni',
                'miswardi',
                'muhammad ramadhan',
                'nopriyadi',
                'rianto',
                'rinto',
                'rintu',
                'sabirin',
                'sarjiko',
                'silfera',
                'solikhin',
                'sukirno',
                'suprianto',
                'tamel DF',
                'wandy sabara'
            ]
        ];

        foreach($persons as $type => $datas){
            $this->command->info('Creating ' . $type . '...');
            foreach($datas as $name){
                $person = new Person($type);
                $person->createSync(['name' => ucwords($name)]);
            }
        }
    }
}
