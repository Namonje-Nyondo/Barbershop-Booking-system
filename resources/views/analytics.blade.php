@extends('app')

@section('title', 'Service Management - DaHustla Barbershop')

@section('content')
@php
    $editingService = isset($currentService) ? $currentService : null;

    if (request()->has('edit_id') && !$editingService) {
        $editingService = \App\Models\Service::find(request('edit_id'));
    }
@endphp

<div class="row">
  <div class="col-12 grid-margin">
    <h3 class="font-weight-bold mb-1">Services Management</h3>
    <p class="text-muted mb-0">Add, edit, and manage your barbershop's service catalog</p>
  </div>
</div>

<div class="row">
  <div class="col-md-8">
    @forelse($services as $service)
      <div class="card grid-margin">
        <div class="card-body d-flex align-items-center justify-content-between">
          <div class="d-flex align-items-center" style="gap: 16px;">
            @if($service->image)
              <img src="{{ asset('storage/' . $service->image) }}" alt="{{ $service->service_name }}" style="width:70px; height:70px; object-fit:cover; border-radius:8px;">
            @else
              <div style="width:70px; height:70px; border-radius:8px; background:#f1f1f1; display:flex; align-items:center; justify-content:center; color:#aaa;">
                <i class="mdi mdi-image-off" style="font-size:1.5rem;"></i>
              </div>
            @endif
            <div>
              <h5 class="mb-1">{{ $service->service_name }}</h5>
              <p class="text-muted mb-1">{{ $service->description ?? 'No description provided.' }}</p>
              <span class="font-weight-bold text-success">K{{ number_format($service->price, 2) }}</span>
              <span class="text-muted ms-2" style="font-size: 0.85rem;">{{ $service->duration }} mins</span>
            </div>
          </div>

          <div class="dropdown">
            <button class="btn btn-sm btn-outline-secondary" type="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="mdi mdi-dots-vertical"></i>
            </button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="{{ url('/analytics?edit_id=' . $service->id) }}">Edit</a></li>
              <li>
                <form action="{{ url('/services/' . $service->id) }}" method="POST" data-confirm="Are you sure you want to delete this service?">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="dropdown-item text-danger border-0 bg-transparent w-100 text-start">Delete</button>
                </form>
              </li>
            </ul>
          </div>
        </div>
      </div>
    @empty
      <div class="card">
        <div class="card-body text-center text-muted py-5">
          No services found. Create your first one using the panel.
        </div>
      </div>
    @endforelse
  </div>

  <div class="col-md-4">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">{{ $editingService ? 'Edit Service' : 'Add New Service' }}</h4>

        @if ($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form action="{{ $editingService ? url('/services/' . $editingService->id) : url('/services') }}" method="POST" enctype="multipart/form-data">
          @csrf
          @if($editingService)
            @method('PUT')
          @endif

          <div class="form-group">
            <label>Service Image</label>
            <input type="file" name="image" class="form-control" accept="image/*">
            @if($editingService && $editingService->image)
              <small class="text-muted d-block mt-1">
                Current: <img src="{{ asset('storage/' . $editingService->image) }}" style="height:30px; vertical-align:middle; border-radius:4px;">
              </small>
            @endif
          </div>

          <div class="form-group">
            <label>Service Name</label>
            <input type="text" name="service_name" class="form-control" placeholder="e.g., Beard Sculpting" value="{{ $editingService ? $editingService->service_name : '' }}" required>
          </div>

          <div class="form-group">
            <label>Price (K)</label>
            <input type="number" step="0.01" name="price" class="form-control" placeholder="0.00" value="{{ $editingService ? $editingService->price : '' }}" required>
          </div>

          <div class="form-group">
            <label>Duration (minutes)</label>
            <input type="number" name="duration" class="form-control" placeholder="30" value="{{ $editingService ? $editingService->duration : '' }}" required>
          </div>

          <div class="form-group">
            <label>Description</label>
            <textarea name="description" class="form-control" rows="3" placeholder="Brief details about the cut...">{{ $editingService ? $editingService->description : '' }}</textarea>
          </div>

          <button type="submit" class="btn btn-success w-100">
            {{ $editingService ? 'Update Service' : 'Save Service' }}
          </button>

          @if($editingService)
            <a href="{{ url('/analytics') }}" class="btn btn-link w-100 text-muted">Cancel Editing</a>
          @endif
        </form>
      </div>
    </div>
  </div>
</div>
@endsection