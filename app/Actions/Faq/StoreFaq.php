<?php

namespace App\Actions\Faq;

use App\Models\Faq;
use Illuminate\Http\Request;

class StoreFaq
{
    public function handle(Request $request): Faq
    {
        $validated = $request->validate([
            'pertanyaan' => 'required|string|max:255',
            'jawaban' => 'required|string',
            'urutan' => 'nullable|integer|min:0',
        ]);

        $validated['urutan'] = $validated['urutan'] ?? 0;
        $validated['user_id'] = session('admin_user')->id;

        return Faq::create($validated);
    }
}
