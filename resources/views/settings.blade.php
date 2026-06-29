@extends('app')

@section('title', 'Profile Settings - DaHustla Barbershop')

@section('content')
<div class="row">
  <div class="col-12 grid-margin">
    <h3 class="font-weight-bold mb-1">Profile & Settings</h3>
    <p class="text-muted mb-0">Manage your account details</p>
  </div>
</div>

<div class="row">
  <div class="col-md-4 grid-margin stretch-card">
    <div class="card">
      <div class="card-body text-center">
        <div class="mb-3">
          <span class="mdi mdi-account-circle" style="font-size: 5rem; color:#D4AF37;"></span>
        </div>
        <h4 class="mb-1">{{ $user->name }}</h4>
        <p class="text-muted text-uppercase" style="font-size: 0.85rem; letter-spacing: 1px;">
          {{ $user->role ?? 'Barbershop Specialist' }}
        </p>
      </div>
    </div>
  </div>

  <div class="col-md-8 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">Account Details</h4>

        @if ($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form action="{{ url('/login') }}" method="POST">
          @csrf
          @method('PUT')

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Phone Number</label>
                <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone ?? '') }}" placeholder="+260 97 0000000">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>New Password</label>
                <input type="password" name="password" class="form-control" placeholder="Leave blank to keep current">
              </div>
            </div>
          </div>

          <button type="submit" class="btn btn-success mt-2">Save Changes</button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection