<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DataCompany;
use Illuminate\Http\Request;

class AdminDataCompanyController extends Controller
{
    public function edit()
    {
        $dataCompany = DataCompany::singleton();

        return view('admin.data-company.edit', compact('dataCompany'));
    }

    public function update(Request $request)
    {
        $dataCompany = DataCompany::singleton();

        $validated = $request->validate([
            'whatsapp_utama' => ['required', 'regex:/^[0-9]{8,15}$/'],
            'whatsapp_booking_paket' => ['required', 'regex:/^[0-9]{8,15}$/'],
            'perizinan' => ['nullable', 'file', 'mimes:pdf', 'max:10240'],
        ], [
            'whatsapp_utama.regex' => 'Nomor WhatsApp utama harus berupa 8-15 digit angka.',
            'whatsapp_booking_paket.regex' => 'Nomor WhatsApp booking paket harus berupa 8-15 digit angka.',
        ]);

        if ($request->hasFile('perizinan')) {
            $validated['perizinan'] = file_get_contents($request->file('perizinan')->getRealPath());
        } else {
            unset($validated['perizinan']);
        }

        $dataCompany->fill($validated);
        $dataCompany->save();

        return back()->with('success', 'Data company berhasil diperbarui.');
    }
}
