<?php

namespace App\Actions\Paket;

use App\Models\Paket;

class DestroyPaket
{
    public function handle(Paket $paket): void
    {
        $paket->delete();
    }
}
