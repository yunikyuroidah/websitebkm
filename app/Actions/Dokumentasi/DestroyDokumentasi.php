<?php

namespace App\Actions\Dokumentasi;

use App\Models\Dokumentasi;

class DestroyDokumentasi
{
    public function handle(Dokumentasi $dokumentasi): void
    {
        $dokumentasi->delete();
    }
}
