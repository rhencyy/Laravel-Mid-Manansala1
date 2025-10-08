<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PortfolioController extends Controller

{

    public function index()

    {

        // Your portfolio data - you can modify these details

        $portfolio = [

            'name' => 'rhency',

            'title' => 'Full Stack Web Developer',

            'email' => 'rhencydeleon@gmail.com',

            'phone' => '09944006183',

            'location' => 'PH, Manila',

            'bio' => 'gamer',

            'profile_image' => 'https://lh3.googleusercontent.com/a/ACg8ocL9jvQo6nsadUkIHwH8FWFDyyMXsw19aPGVv9648E9xzNQwcL64=s288-c-no',

            'skills' => ['Laravel', 'PHP', 'JavaScript', 'HTML5', 'CSS3'],

            'projects' => [], // Project data

            'experience' => [], // Experience data

            'education' => [], // Education data

            'social_links' => [] // Social media links

        ];

        return view('portfolio.index', compact('portfolio'));

    }

}