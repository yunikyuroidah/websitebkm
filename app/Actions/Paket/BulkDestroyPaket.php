<?php

namespace App\Actions\Paket;

use App\Models\Paket;
use Illuminate\Http\Request;

class BulkDestroyPaket
{
    public function handle(Request $request): int
    {
        $request->validate(['ids' => 'required|array', 'ids.*' => 'integer|exists:pakets,id']);

        Paket::whereIn('id', $request->ids)->delete();

        return count($request->ids);
    }
}
