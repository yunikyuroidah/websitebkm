<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Faq\BulkDestroyFaq;
use App\Actions\Faq\DestroyFaq;
use App\Actions\Faq\StoreFaq;
use App\Actions\Faq\UpdateFaq;
use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class AdminFaqController extends Controller
{
    public function index(Request $request)
    {
        $query = Faq::latest();

        if ($request->filled('search')) {
            $query->where('pertanyaan', 'like', '%' . $request->search . '%');
        }

        $faqs = $query->paginate(10)->appends($request->query());
        return view('admin.faq.index', compact('faqs'));
    }

    public function bulkDestroy(Request $request, BulkDestroyFaq $action)
    {
        $count = $action->handle($request);
        ActivityLogService::log('FAQ', 'hapus data', [
            'ids' => $request->input('ids', []),
            'count' => $count,
        ]);
        return redirect('/admin/faq')->with('success', $count . ' FAQ berhasil dihapus.');
    }

    public function create()
    {
        return view('admin.faq.create');
    }

    public function store(Request $request, StoreFaq $action)
    {
        try {
            $faq = $action->handle($request);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        ActivityLogService::log('FAQ', 'tambahkan data', [
            'id' => $faq->id,
            'pertanyaan' => $faq->pertanyaan,
        ]);

        return redirect('/admin/faq')->with('success', 'FAQ berhasil ditambahkan.');
    }

    public function edit(Faq $faq)
    {
        return view('admin.faq.edit', compact('faq'));
    }

    public function update(Request $request, Faq $faq, UpdateFaq $action)
    {
        try {
            $faq = $action->handle($request, $faq);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        ActivityLogService::log('FAQ', 'update data', [
            'id' => $faq->id,
            'pertanyaan' => $faq->pertanyaan,
        ]);

        return redirect('/admin/faq')->with('success', 'FAQ berhasil diperbarui.');
    }

    public function destroy(Faq $faq, DestroyFaq $action)
    {
        $payload = [
            'id' => $faq->id,
            'pertanyaan' => $faq->pertanyaan,
        ];
        $action->handle($faq);
        ActivityLogService::log('FAQ', 'hapus data', $payload);
        return redirect('/admin/faq')->with('success', 'FAQ berhasil dihapus.');
    }
}
