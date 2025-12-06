<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\AvisModl;

class Avis extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $avis = [
            [
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'numero_tel' => '0751234522',
                'message' => 'bonjour, à mon avis vous avez un exelent service',
            ],
            [
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'numero_tel' => '0610254879',
                'message' => 'bonjour, à mon avis vous avez un exelent service',
            ],
            // Add more user data as needed
        ];

        AvisModl::insert($avis);
    }
}
