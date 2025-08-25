<?php

namespace Database\Seeders;

use App\Models\Link;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class LinkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $links = [
            [
                'message' => '🌐 Ouvrez dans votre navigateur pour une meilleure exp rience',
                'url' => 'https://top-bar.vercel.app/',
                'gif_url' => 'https://data.textstudio.com/output/sample/animated/3/2/6/5/public-1-5623.gif',
                'background_color' => '#1E293B',
                'text_color' => '#FFFFFF',
            ]
        ];

        foreach ($links as $link) {
            Link::create($link);
        }
    }
}
