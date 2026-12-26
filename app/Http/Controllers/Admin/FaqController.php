<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Concerns\ManagesListedContent;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\FaqRequest;
use App\Models\Faq;
use App\Models\Service;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    use ManagesListedContent;

    public function index(): View
    {
        $faqs = Faq::query()->ordered()->with('service')->get();

        return view('admin.faqs.index', [
            // General questions first, then one group per service.
            'groups' => $faqs->sortBy(fn (Faq $faq) => $faq->service?->title ?? '')
                ->groupBy(fn (Faq $faq) => $faq->service?->title ?? 'General questions (homepage)'),
        ]);
    }

    public function create(): View
    {
        return $this->form(new Faq(['is_published' => true]));
    }

    public function store(FaqRequest $request): RedirectResponse
    {
        Faq::create([...$request->validated(), 'sort_order' => $this->nextPosition(Faq::class)]);

        return redirect()->route('admin.faqs.index')->with('success', 'The question was added.');
    }

    public function edit(Faq $faq): View
    {
        return $this->form($faq);
    }

    public function update(FaqRequest $request, Faq $faq): RedirectResponse
    {
        $faq->update($request->validated());

        return redirect()->route('admin.faqs.index')->with('success', 'The question was updated.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $faq->delete();

        return redirect()->route('admin.faqs.index')->with('success', 'The question was deleted.');
    }

    public function publish(Faq $faq): RedirectResponse
    {
        return $this->togglePublished($faq, 'The question');
    }

    public function reorder(Request $request): JsonResponse
    {
        return $this->saveOrder($request, Faq::class);
    }

    private function form(Faq $faq): View
    {
        return view('admin.faqs.form', [
            'faq' => $faq,
            'services' => Service::query()->ordered()->pluck('title', 'id'),
        ]);
    }
}
