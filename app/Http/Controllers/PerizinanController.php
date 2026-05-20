<?php

namespace App\Http\Controllers;

use App\Models\DataCompany;

class PerizinanController extends Controller
{
    public function index()
    {
        $dataCompany = DataCompany::singleton();

        return view('public.perizinan', compact('dataCompany'));
    }

    public function file()
    {
        $dataCompany = DataCompany::singleton();

        if (! $dataCompany->perizinan) {
            abort(404);
        }

        return response($dataCompany->perizinan, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="perizinan.pdf"',
        ]);
    }
}
