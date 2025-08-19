<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class MainController extends Controller
{
    public function showView(): View
    {
        // method 1
        /* $data = [
            'name' => 'Gian',
            'phone' => '123456789'
        ];

        return view('admin.newPage3', $data);
        */

        // method 2 
        /* return view('admin.newPage3', [
            'name' => 'Gian',
            'phone' => '123456789'
        ]);
        */

        // method 3
        /* return view('admin.newPage3')
                ->with('name', 'Gian')
                ->with('phone', '123456789'); */

        // method 4
        $name = "Gian";
        $phone = "1230000";

        return view('admin.newPage3', compact('name', 'phone'));
    }
}
