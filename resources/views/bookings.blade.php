@extends('app')

@section('title', 'New Appointment - DaHustla Barbershop')

@section('content')
<div class="row">
  <div class="col-12 grid-margin">
    <h3 class="font-weight-bold mb-1">New Appointment</h3>
    <p class="text-muted mb-0">Manually create a booking for a walk-in or phone customer</p>
  </div>
</div>

<div class="row">
  <div class="col-md-6">
    <div class="card">
      <div class="card-body">
        @if ($errors->any())
          <div class="alert alert-danger">
            <ul class="mb-0">
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        <form action="{{ url('/bookings/create') }}" method="POST">
          @csrf

          <div class="form-group">
            <label>Client Name</label>
            <input type="text" name="customer_name" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Phone Number</label>
            <input type="text" name="customer_phone" class="form-control" required>
          </div>

          <div class="form-group">
            <label>Email (optional)</label>
            <input type="email" name="customer_email" class="form-control">
          </div>

          <div class="form-group">
            <label>Select Service</label>
            <select name="service_id" class="form-control" required>
              <option value="">Choose a service</option>
              @foreach($services as $service)
                <option value="{{ $service->id }}">{{ $service->service_name }} (K{{ number_format($service->price, 2) }})</option>
              @endforeach
            </select>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Appointment Date</label>
                <input type="date" name="booking_date" class="form-control" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Appointment Time</label>
                <input type="time" name="booking_time" class="form-control" required>
              </div>
            </div>
          </div>

          <div class="form-group">
            <label>Notes (optional)</label>
            <textarea name="notes" class="form-control" rows="3"></textarea>
          </div>

          <button type="submit" class="btn btn-success">Schedule Session</button>
          <a href="{{ url('/bookingManagement') }}" class="btn btn-link text-muted">Cancel</a>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection