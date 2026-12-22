<?php

namespace App\Controllers;

use App\Models\FacilityModel;
use App\Models\PackageModel;

/**
 * Public pages. Anyone can open these without logging in.
 */
class Pages extends BaseController
{
    public function index(): string
    {
        return view('home_view', [
            'title'    => 'Home',
            'packages' => (new PackageModel())->getWithFacility(),
            // Photos for the banner slideshow
            'slides'   => (new FacilityModel())->where('image !=', '')->orderBy('facility_id', 'DESC')->findAll(),
        ]);
    }

    public function about(): string
    {
        return view('about_view', ['title' => 'About']);
    }

    public function directory(): string
    {
        return view('directory_view', [
            'title'      => 'Games & Facilities',
            'games'      => $this->games(),
            'facilities' => (new FacilityModel())->findAll(),
        ]);
    }

    public function policy(): string
    {
        return view('policy_view', ['title' => 'Website Policy']);
    }

    public function notFound(): string
    {
        $this->response->setStatusCode(404);

        return view('not_found_view', ['title' => 'Page Not Found']);
    }

    /**
     * Games are display-only, so they are kept here instead of in the database.
     * To add a game, add one line to this list.
     */
    private function games(): array
    {
        return [
            ['name' => 'EA Sports FC 25',        'genre' => 'Sports',   'players' => '1-4 players', 'adult' => false],
            ['name' => 'NBA 2K25',               'genre' => 'Sports',   'players' => '1-4 players', 'adult' => false],
            ['name' => 'Gran Turismo 7',         'genre' => 'Racing',   'players' => '1-2 players', 'adult' => false],
            ['name' => 'Tekken 8',               'genre' => 'Fighting', 'players' => '1-2 players', 'adult' => false],
            ['name' => 'It Takes Two',           'genre' => 'Co-op',    'players' => '2 players',   'adult' => false],
            ['name' => 'Overcooked! All You Can Eat', 'genre' => 'Co-op', 'players' => '1-4 players', 'adult' => false],
            ['name' => "Marvel's Spider-Man 2",  'genre' => 'Action',   'players' => '1 player',    'adult' => false],
            ['name' => 'Mortal Kombat 1',        'genre' => 'Fighting', 'players' => '1-2 players', 'adult' => true],
        ];
    }
}
