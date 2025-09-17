<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use App\Models\Admin\About;

class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function showAbout()
    {
        //
        return view('admin.menu.about.index');
    }
}
