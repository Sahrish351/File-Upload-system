@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <h4 class="mb-0">
                        <i class="bi bi-upload me-2 text-primary"></i>
                        Upload Files
                    </h4>
                </div>
                
                <div class="card-body">
                    <form action="{{ route('files.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="mb-4">
                            <label class="form-label fw-bold">Select Files</label>
                            
                            <input type="file" 
                                   name="files[]" 
                                   class="form-control @error('files.*') is-invalid @enderror" 
                                   multiple 
                                   accept=".pdf,.jpg,.jpeg,.png,.zip,.docx"
                                   required>
                            
                            @error('files.*')
                                <div class="invalid-feedback d-block">
                                    {{ $message }}
                                </div>
                            @enderror
                            
                            <small class="text-muted d-block mt-2">
                                <i class="bi bi-info-circle"></i> 
                                Supported formats: PDF, JPG, PNG, ZIP, DOCX (Max size: 10MB per file)
                            </small>
                        </div>
                        
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="bi bi-cloud-arrow-up"></i> Upload
                            </button>
                            <a href="{{ route('files.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-arrow-left"></i> Back to Files
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection