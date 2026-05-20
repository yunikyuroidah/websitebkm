<?php

namespace App\Actions\Testimoni;

use App\Models\Testimonial;

class DestroyTestimoni
{
    public function handle(Testimonial $testimonial): void
    {
        $testimonial->delete();
    }
}
