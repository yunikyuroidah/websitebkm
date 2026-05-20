<?php

namespace App\Actions\Faq;

use App\Models\Faq;
use Illuminate\Http\Request;

class UpdateFaq
{
    public function handle(Request $request, Faq $faq): Faq
    {
        $validated = $request->validate([
            'pertanyaan' => 'required|string|max:255',
            'jawaban' => 'required|string',
            'urutan' => 'nullable|integer|min:0',
        ]);

        $validated['urutan'] = $validated['urutan'] ?? 0;

        $faq->update($validated);

        return $faq;
    }
}
