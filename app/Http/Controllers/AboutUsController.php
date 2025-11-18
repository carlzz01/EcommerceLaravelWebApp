<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutUsController extends Controller
{
    /**
     * Display the About Us page.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Pinalitan ang 'about-us' ng 'aboutus.index' para tumugma sa:
        // resources/views/aboutus/index.blade.php
        return view('aboutus.index');
    }
}