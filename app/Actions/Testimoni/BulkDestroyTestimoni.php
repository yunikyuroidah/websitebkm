<?php

namespace App\Actions\Testimoni;

use App\Models\Testimonial;
use Illuminate\Http\Request;

class BulkDestroyTestimoni
{
    public function handle(Request $request): int
    {
        $request->validate(['ids' => 'required|array', 'ids.*' => 'integer|exists:testimonials,id']);

        Testimonial::whereIn('id', $request->ids)->delete();

        return count($request->ids);
    }
}
