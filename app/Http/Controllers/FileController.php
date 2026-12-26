<?php

namespace App\Http\Controllers;

use App\Models\LeadFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class FileController extends Controller
{
    public function index(Request $request)
    {
        $query = LeadFile::with('lead')->whereHas('lead', fn ($lead) => $lead->genuine());

        if (is_string($request->category) && ! in_array($request->category, ['', 'All'], true)) {
            $query->where('category', $request->category);
        }

        if (is_string($request->search) && $request->search !== '') {
            // Grouped, so the search does not cancel the category filter.
            $query->where(fn ($match) => $match
                ->where('original_name', 'like', '%'.$request->search.'%')
                ->orWhereHas('lead', fn ($lead) => $lead->where('name', 'like', '%'.$request->search.'%')));
        }

        $files = $query->latest()->paginate(15)->withQueryString();

        return view('admin.files.index', compact('files'));
    }

    public function download(LeadFile $file)
    {
        if (Storage::disk(LeadFile::DISK)->exists($file->file_path)) {
            return Storage::disk(LeadFile::DISK)->download($file->file_path, $file->original_name);
        }

        return redirect()->back()->with('error', 'File not found on server.');
    }

    public function updateCategory(Request $request, LeadFile $file)
    {
        $validated = $request->validate([
            'category' => ['required', Rule::in(LeadFile::CATEGORIES)],
        ]);

        $file->update(['category' => $validated['category']]);

        return redirect()->back()->with('success', 'File category updated successfully.');
    }
}
