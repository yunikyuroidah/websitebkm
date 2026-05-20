<?php

namespace App\Actions\Faq;

use App\Models\Faq;

class DestroyFaq
{
    public function handle(Faq $faq): void
    {
        $faq->delete();
    }
}
