<!-- resources/views/documents/show.blade.php -->
@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>Document Details</h4>
                <div>
                    <a href="{{ route('documents.download', $document->id) }}" class="btn btn-success btn-sm">
                        <i class="fas fa-download"></i> Download
                    </a>
                    <form action="{{ route('documents.destroy', $document->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" 
                                onclick="return confirm('Are you sure you want to delete this document?')">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </form>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>File Name:</strong> {{ $document->original_name }}
                    </div>
                    <div class="col-md-6">
                        <strong>File Type:</strong> {{ $document->mime_type }}
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>File Size:</strong> {{ $document->getFormattedSize() }}
                    </div>
                    <div class="col-md-6">
                        <strong>Uploaded:</strong> {{ $document->created_at->format('F j, Y g:i A') }}
                    </div>
                </div>

                <hr>

                <h5>Preview</h5>
                @if($document->isImage())
                <div class="text-center">
                    <img src="{{ Storage::url($document->file_path) }}" 
                         alt="{{ $document->original_name }}" 
                         class="img-fluid" 
                         style="max-height: 500px;">
                </div>
                @else
                <div class="alert alert-info text-center">
                    <i class="fas fa-file fa-3x mb-3"></i>
                    <p>Preview not available for this file type.</p>
                    <p>Click the download button to view the file.</p>
                </div>
                @endif
            </div>
            <div class="card-footer">
                <a href="{{ route('documents.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Back to Documents
                </a>
            </div>
        </div>
    </div>
</div>
@endsection