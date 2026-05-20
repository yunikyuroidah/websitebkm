<?php

namespace App\Actions\Dokumentasi;

use App\Models\Dokumentasi;
use Illuminate\Http\Request;

class BulkDestroyDokumentasi
{
    public function handle(Request $request): int
    {
        $request->validate(['ids' => 'required|array', 'ids.*' => 'integer|exists:dokumentasis,id']);

        Dokumentasi::whereIn('id', $request->ids)->delete();

        return count($request->ids);
    }
}
