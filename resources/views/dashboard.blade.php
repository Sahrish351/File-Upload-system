@extends('layouts.app')

@section('content')
<!-- Welcome Section -->
<div class="mb-5">
    <h1 class="display-6 fw-bold mb-2">Welcome back {{ Auth::user()->name }}! </h1>
    <p class="text-muted">Here's what's happening with your files today.</p>
</div>

<!-- Stats Cards - Large & Beautiful -->
<div class="row g-4 mb-5">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="stat-icon" style="background: #eff6ff;">
                    <i class="bi bi-files fs-3" style="color: #3b82f6;"></i>
                </div>
                <span class="badge badge-custom">Total</span>
            </div>
            <div class="stat-number">{{ \App\Models\File::where('user_id', Auth::id())->count() }}</div>
            <div class="stat-label">Total Files</div>
            <div class="mt-2 small text-muted">
                <i class="bi bi-arrow-up-short text-success"></i> 
                +{{ \App\Models\File::where('user_id', Auth::id())->whereDate('created_at', today())->count() }} today
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="stat-icon" style="background: #f0fdf4;">
                    <i class="bi bi-hdd-stack fs-3" style="color: #22c55e;"></i>
                </div>
                <span class="badge badge-custom">Storage</span>
            </div>
            <div class="stat-number">
                {{ number_format(\App\Models\File::where('user_id', Auth::id())->sum('file_size') / 1048576, 1) }}
                <span style="font-size: 1rem;">MB</span>
            </div>
            <div class="stat-label">Total Storage Used</div>
            <div class="progress mt-3" style="height: 4px;">
                @php
                    $totalStorage = \App\Models\File::where('user_id', Auth::id())->sum('file_size');
                    $percentage = min(($totalStorage / (100 * 1048576)) * 100, 100);
                @endphp
                <div class="progress-bar" style="width: {{ $percentage }}%; background: #22c55e;"></div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="stat-icon" style="background: #fef3c7;">
                    <i class="bi bi-image fs-3" style="color: #eab308;"></i>
                </div>
                <span class="badge badge-custom">Media</span>
            </div>
            <div class="stat-number">
                {{ \App\Models\File::where('user_id', Auth::id())->whereIn('file_type', ['jpg', 'jpeg', 'png', 'gif'])->count() }}
            </div>
            <div class="stat-label">Images & Media</div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div class="stat-icon" style="background: #fce7f3;">
                    <i class="bi bi-file-text fs-3" style="color: #ec4899;"></i>
                </div>
                <span class="badge badge-custom">Docs</span>
            </div>
            <div class="stat-number">
                {{ \App\Models\File::where('user_id', Auth::id())->whereIn('file_type', ['pdf', 'docx', 'txt'])->count() }}
            </div>
            <div class="stat-label">Documents</div>
        </div>
    </div>
</div>

<!-- Quick Action Row -->
<div class="row g-4 mb-5">
    <div class="col-md-6">
        <div class="main-card">
            <div class="card-header-custom">
                <h5 class="mb-0 fw-semibold">Quick Upload</h5>
                <p class="text-muted small mb-0">Upload files in seconds</p>
            </div>
            <div class="p-4 text-center">
                <i class="bi bi-cloud-upload fs-1" style="color: #cbd5e0;"></i>
                <p class="mt-3 text-muted">Drag & drop or click to upload</p>
                <a href="{{ route('files.create') }}" class="btn btn-primary-custom px-4">
                    <i class="bi bi-plus-lg me-2"></i>Upload Files
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="main-card">
            <div class="card-header-custom">
                <h5 class="mb-0 fw-semibold">Storage Overview</h5>
                <p class="text-muted small mb-0">Your storage usage</p>
            </div>
            <div class="p-4">
                @php
                    $totalMB = \App\Models\File::where('user_id', Auth::id())->sum('file_size') / 1048576;
                    $usedPercentage = min(($totalMB / 100) * 100, 100);
                @endphp
                <div class="d-flex justify-content-between mb-2">
                    <span class="small fw-semibold">Used Space</span>
                    <span class="small text-muted">{{ number_format($totalMB, 1) }} MB / 100 MB</span>
                </div>
                <div class="progress mb-3" style="height: 8px;">
                    <div class="progress-bar" style="width: {{ $usedPercentage }}%; background: #3b82f6;"></div>
                </div>
                <div class="text-muted small">
                    <i class="bi bi-info-circle me-1"></i>
                    {{ number_format(100 - $totalMB, 1) }} MB remaining
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recent Files Section -->
<div class="main-card">
    <div class="card-header-custom d-flex justify-content-between align-items-center">
        <div>
            <h5 class="mb-0 fw-semibold">Recent Uploads</h5>
            <p class="text-muted small mb-0">Your latest files</p>
        </div>
        <a href="{{ route('files.index') }}" class="btn btn-outline-custom btn-sm">View All</a>
    </div>
    
    <div>
        @php
            $recentFiles = \App\Models\File::where('user_id', Auth::id())->latest()->limit(6)->get();
        @endphp
        
        @if($recentFiles->isEmpty())
            <div class="text-center py-5">
                <i class="bi bi-inbox fs-1" style="color: #cbd5e0;"></i>
                <h6 class="mt-3 text-muted">No files yet</h6>
                <p class="small text-muted">Upload your first file to get started</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table-custom table">
                    <thead>
                        <tr>
                            <th>File Name</th>
                            <th>Type</th>
                            <th>Size</th>
                            <th>Uploaded</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentFiles as $file)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="bi {{ $file->iconClass }} fs-5 me-3" style="color: #6c757d;"></i>
                                        <div>
                                            <div class="fw-medium">{{ Str::limit($file->original_name, 35) }}</div>
                                            <div class="small text-muted">{{ $file->file_name }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="badge-custom">{{ strtoupper($file->file_type) }}</span></td>
                                <td class="text-muted">{{ $file->formatted_size }}</td>
                                <td class="text-muted">{{ $file->created_at->format('M d, Y') }}</td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('files.download', $file) }}" class="btn btn-outline-custom" title="Download">
                                            <i class="bi bi-download"></i>
                                        </a>
                                        <button type="button" class="btn btn-outline-custom text-danger" 
                                                data-bs-toggle="modal" data-bs-target="#deleteModal{{ $file->id }}"
                                                title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<!-- Delete Modals -->
@foreach($recentFiles as $file)
<div class="modal fade" id="deleteModal{{ $file->id }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header border-0 pb-0">
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center pt-0">
                <div class="mb-3">
                    <div class="bg-danger bg-opacity-10 d-inline-block p-3 rounded-circle">
                        <i class="bi bi-trash3 fs-1 text-danger"></i>
                    </div>
                </div>
                <h5 class="mb-2">Delete this file?</h5>
                <p class="text-muted mb-3">Are you sure you want to delete <strong>{{ $file->original_name }}</strong>? This action cannot be undone.</p>
                <form action="{{ route('files.destroy', $file) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="button" class="btn btn-outline-custom" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger ms-2">Delete Permanently</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection