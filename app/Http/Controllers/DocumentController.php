<?php

namespace App\Http\Controllers;

use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $documents = Document::with('user')->latest()->paginate(15);
        return view('documents.index', compact('documents'));
    }

    public function create()
    {
        return view('documents.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'file' => 'required|file|max:10240',
        ]);

        $path = $request->file('file')->store('documents', 'public');

        Document::create([
            'title' => $request->title,
            'path' => $path,
            'user_id' => auth()->id(),
        ]);

        return redirect()->route('documents.index')->with('success', 'Sənəd yükləndi!');
    }

    public function show(string $id)
    {
        $document = Document::with('user')->findOrFail($id);
        return view('documents.show', compact('document'));
    }

    public function edit(string $id)
    {
        $document = Document::findOrFail($id);
        return view('documents.edit', compact('document'));
    }

    public function update(Request $request, string $id)
    {
        $document = Document::findOrFail($id);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
        ]);

        $document->update($validated);
        return redirect()->route('documents.index')->with('success', 'Document updated');
    }

    public function destroy(string $id)
    {
        $document = Document::findOrFail($id);
        Storage::disk('public')->delete($document->path);
        $document->delete();

        return redirect()->route('documents.index')->with('success', 'Document deleted');
    }
}
