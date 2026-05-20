<?php

namespace App\Actions\Faq;

use App\Models\Faq;
use Illuminate\Http\Request;

class BulkDestroyFaq
{
    public function handle(Request $request): int
    {
        $request->validate(['ids' => 'required|array', 'ids.*' => 'integer|exists:faqs,id']);

        Faq::whereIn('id', $request->ids)->delete();

        return count($request->ids);
    }
}
