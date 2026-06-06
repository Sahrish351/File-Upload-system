@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <h4 class="mb-0">
                                <i class="bi bi-files me-2 text-primary"></i>
                                My Files
                                <span class="badge bg-secondary ms-2">{{ $files->total() }} total</span>
                            </h4>
                        </div>
                        <div class="col-md-6">
                            <form action="{{ route('files.index') }}" method="GET" class="d-flex gap-2">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control" 
                                           placeholder="Search files..." value="{{ request('search') }}">
                                    <button class="btn btn-primary" type="submit">
                                        <i class="bi bi-search"></i> Search
                                    </button>
                                    @if(request('search'))
                                        <a href="{{ route('files.index') }}" class="btn btn-secondary">
                                            <i class="bi bi-x-circle"></i> Clear
                                        </a>
                                    @endif
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="card-body">
                    @if($files->isEmpty())
                        <div class="text-center py-5">
                            <i class="bi bi-inbox-fill" style="font-size: 4rem; color: #ccc;"></i>
                            <h4 class="mt-3 text-muted">No files found</h4>
                            <p class="text-muted">Upload your first file to get started</p>
                            <a href="{{ route('files.create') }}" class="btn btn-primary mt-2">
                                <i class="bi bi-upload"></i> Upload Files
                            </a>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th>#</th>
                                        <th>File Name</th>
                                        <th>Type</th>
                                        <th>Size</th>
                                        <th>Uploaded</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($files as $index => $file)
                                        <tr>
                                            <td>{{ $files->firstItem() + $index }}</td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <i class="bi {{ $file->iconClass }} me-2 fs-4"></i>
                                                    <strong>{{ Str::limit($file->original_name, 40) }}</strong>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary text-uppercase">{{ $file->file_type }}</span>
                                            </td>
                                            <td>{{ $file->formatted_size }}</td>
                                            <td>{{ $file->created_at->format('d/m/Y') }}</td>
                                            <td>
                                                <div class="btn-group btn-group-sm">
                                                    @if($file->isImage())
                                                        <a href="{{ route('files.preview', $file) }}" 
                                                           class="btn btn-outline-info" target="_blank">
                                                            <i class="bi bi-eye"></i>
                                                        </a>
                                                    @endif
                                                    <a href="{{ route('files.download', $file) }}" 
                                                       class="btn btn-outline-success">
                                                        <i class="bi bi-download"></i>
                                                    </a>
                                                    <button type="button" 
                                                            class="btn btn-outline-danger"
                                                            data-bs-toggle="modal"
                                                            data-bs-target="#deleteModal{{ $file->id }}">
                                                        <i class="bi bi-trash"></i>
                                                    </button>
                                                </div>
                                                
                                                <!-- Delete Modal -->
                                                <div class="modal fade" id="deleteModal{{ $file->id }}" tabindex="-1">
                                                    <div class="modal-dialog modal-dialog-centered">
                                                        <div class="modal-content">
                                                            <div class="modal-header bg-danger text-white">
                                                                <h5 class="modal-title">Confirm Delete</h5>
                                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                            </div>
                                                            <div class="modal-body">
                                                                <p>Are you sure you want to delete this file?</p>
                                                                <p><strong>{{ $file->original_name }}</strong></p>
                                                            </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                <form action="{{ route('files.destroy', $file) }}" method="POST">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit" class="btn btn-danger">Delete</button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- YEH LINE DELETE KARO -->
                        <!-- <div class="d-flex justify-content-center mt-4">
                            {{ $files->appends(['search' => request('search')])->links() }}
                        </div> -->
                        
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- YEH WALA PAGINATION RAKHO (SAHI HAI) -->
<div class="container">
    <div class="d-flex justify-content-between align-items-center mt-4 pt-3 border-top">
        <div class="text-muted small">
            Showing {{ $files->firstItem() }} to {{ $files->lastItem() }} of {{ $files->total() }} results
        </div>
        <nav>
            <ul class="pagination mb-0">
                @if ($files->onFirstPage())
                    <li class="page-item disabled"><span class="page-link">← Previous</span></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $files->previousPageUrl() }}">← Previous</a></li>
                @endif
                
                @for ($i = 1; $i <= $files->lastPage(); $i++)
                    <li class="page-item {{ $files->currentPage() == $i ? 'active' : '' }}">
                        <a class="page-link" href="{{ $files->url($i) }}">{{ $i }}</a>
                    </li>
                @endfor
                
                @if ($files->hasMorePages())
                    <li class="page-item"><a class="page-link" href="{{ $files->nextPageUrl() }}">Next →</a></li>
                @else
                    <li class="page-item disabled"><span class="page-link">Next →</span></li>
                @endif
            </ul>
        </nav>
    </div>
</div>
@endsection