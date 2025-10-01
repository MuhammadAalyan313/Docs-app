<!-- resources/views/documents/index.blade.php -->
@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>All Documents</h1>
    <a href="{{ route('documents.create') }}" class="btn btn-primary">
        <i class="fas fa-upload"></i> Upload Document
    </a>
</div>

@if($documents->isEmpty())
<div class="text-center py-5">
    <i class="fas fa-folder-open fa-4x text-muted mb-3"></i>
    <h3>No documents yet</h3>
    <p class="text-muted">Upload your first document to get started.</p>
    <a href="{{ route('documents.create') }}" class="btn btn-primary">
        <i class="fas fa-upload"></i> Upload Document
    </a>
</div>
@else
<div class="row">
    @foreach($documents as $document)
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex align-items-center mb-3">
                    @if($document->isImage())
                    <i class="fas fa-image text-primary fa-2x me-3"></i>
                    @elseif($document->extension == 'pdf')
                    <i class="fas fa-file-pdf text-danger fa-2x me-3"></i>
                    @elseif(in_array($document->extension, ['doc', 'docx']))
                    <i class="fas fa-file-word text-primary fa-2x me-3"></i>
                    @else
                    <i class="fas fa-file text-secondary fa-2x me-3"></i>
                    @endif
                    <div>
                        <h6 class="card-title mb-0">{{ Str::limit($document->original_name, 25) }}</h6>
                        <small class="text-muted">{{ $document->getFormattedSize() }}</small>
                    </div>
                </div>
                <p class="card-text">
                    <small class="text-muted">
                        Uploaded: {{ $document->created_at->format('M j, Y') }}
                    </small>
                </p>
            </div>
            <div class="card-footer">
                <div class="btn-group w-100">
                    <a href="{{ route('documents.show', $document->id) }}" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-eye"></i>
                    </a>
                    <a href="{{ route('documents.download', $document->id) }}" class="btn btn-sm btn-outline-success">
                        <i class="fas fa-download"></i>
                    </a>
                    <form action="{{ route('documents.destroy', $document->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger" 
                                onclick="return confirm('Are you sure you want to delete this document?')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="d-flex justify-content-center">
    {{ $documents->links() }}
</div>
@endif
@endsection