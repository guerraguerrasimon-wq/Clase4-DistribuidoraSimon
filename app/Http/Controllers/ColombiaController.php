<?php

namespace App\Http\Controllers;

use App\Services\ColombiaApiService;
use Illuminate\View\View;

class ColombiaController extends Controller
{
    public function departments(ColombiaApiService $service): View
    {
        $result = $service->getDepartments();

        return view('colombia.departments', [
            'departments' => $result['data'],
            'errorMessage' => $result['ok'] ? null : $result['message'],
        ]);
    }
}
