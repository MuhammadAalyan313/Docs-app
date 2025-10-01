<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
      public function index()
    {
        $documents = Document::where('user_id', Auth::id())
                            ->orderBy('created_at', 'desc')
                            ->paginate(10);
        
        return view('documents.index', compact('documents'));
    }

       public function create()
    {
        return view('documents.create');
    }

      public function store(Request $request)
    {
        $request->validate([
            'document' => 'required|file|max:10240|mimes:pdf,png,jpg,jpeg,doc,docx,txt',
        ]);

        $file = $request->file('document');
        
        $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $filePath = $file->storeAs('documents', $fileName, 'public');

        Document::create([
            'user_id' => Auth::id(),
            'original_name' => $file->getClientOriginalName(),
            'file_name' => $fileName,
            'file_path' => $filePath,
            'file_size' => $file->getSize(),
            'mime_type' => $file->getMimeType(),
            'extension' => $file->getClientOriginalExtension(),
        ]);

        return redirect()->route('documents.index')
                        ->with('success', 'Document uploaded successfully!');
    }

    public function show($id){
        $document = Document::where('user_id', Auth::id())->findOrFail($id);
        return view('documents.show', compact('document'));
    }

    public function destroy($id){
        $document = Document::where('user_id', Auth::id())->findOrfail($id);
        Storage::disk('public')->delete($document->file_path);
        $document->delete();
        return redirect()->route('documents.index')
                        ->with('success', 'Document Delete Successfully');
    }
}
