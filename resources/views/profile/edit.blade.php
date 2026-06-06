@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Profile Information</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('patch')
                    
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">NAME</label>
                        <input type="text" class="form-control" name="name" value="{{ old('name', Auth::user()->name) }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">EMAIL</label>
                        <input type="email" class="form-control" name="email" value="{{ old('email', Auth::user()->email) }}" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </form>
            </div>
        </div>
        
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">Update Password</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('patch')
                    
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">CURRENT PASSWORD</label>
                        <input type="password" class="form-control" name="current_password">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">NEW PASSWORD</label>
                        <input type="password" class="form-control" name="password">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">CONFIRM PASSWORD</label>
                        <input type="password" class="form-control" name="password_confirmation">
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Update Password</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection