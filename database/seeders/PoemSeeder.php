<?php

namespace Database\Seeders;

use App\Models\Poem;
use Illuminate\Database\Seeder;

class PoemSeeder extends Seeder
{
    public function run(): void
    {
        $poems = [
            [
                'title'   => 'Demain, dès l\'aube…',
                'author'  => 'Victor Hugo',
                'content' => "Demain, dès l'aube, à l'heure où blanchit la campagne,\n"
                           . "Je partirai. Vois-tu, je sais que tu m'attends.\n"
                           . "J'irai par la forêt, j'irai par la montagne.",
            ],
            [
                'title'   => 'Le Ciel est mort',
                'author'  => 'Paul Verlaine',
                'content' => "— Le Ciel est mort. — Vers toi j'accours ! donne, ô matière,\n"
                           . "L'oubli de l'Idéal cruel et du Péché\n"
                           . "A ce martyr qui vient partager la litière.",
            ],
            [
                'title'   => 'POV : Ta mère déforme ce que tu dis',
                'author'  => '@km_97k24',
                'content' => "— Hakunamatata.\n —Hein, Quoi? Tu me dis couniamanmanw?\n"
                           . "— Non mais j'ai pas dis ça!!.",
            ],
            [
                'title' => 'Lorem ipsum',
                'author' => 'Nobody',
                'content' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.'
                . 'Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.' 
                . 'Duis aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. '
                . 'Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.'
            ],
        ];

        foreach ($poems as $poem) {
            Poem::updateOrCreate(
                ['title' => $poem['title']],
                $poem
            );
        }
    }
}