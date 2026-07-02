@extends('app')

@section('title', 'Dashboard - DaHustla Barbershop')

@section('content')
<div class="row">
  <div class="col-12 grid-margin">
    <div class="d-flex justify-content-between align-items-center flex-wrap">
      <div>
        <h3 class="font-weight-bold mb-1">Dashboard</h3>
        <p class="text-muted mb-0">Live metrics and synchronization center for DaHustla Barbershop</p>
      </div>
      <a href="{{ url('/bookings/create') }}" class="btn btn-success">+ New Appointment</a>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-xl-4 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <div class="row">
          <div class="col-9">
            <div class="d-flex align-items-center align-self-start">
              <h3 class="mb-0">K{{ number_format($totalCompletedRevenue, 2) }}</h3>
            </div>
            <h6 class="text-muted font-weight-normal">Total Revenue</h6>
          </div>
          <div class="col-3">
            <div class="icon icon-box-success">
              <span class="mdi mdi-cash-multiple icon-item"></span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-4 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <div class="row">
          <div class="col-9">
            <div class="d-flex align-items-center align-self-start">
              <h3 class="mb-0">{{ $activeBookings }}</h3>
            </div>
            <h6 class="text-muted font-weight-normal">Active Bookings</h6>
          </div>
          <div class="col-3">
            <div class="icon icon-box-warning">
              <span class="mdi mdi-calendar-clock icon-item"></span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-4 col-sm-6 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <div class="row">
          <div class="col-9">
            <div class="d-flex align-items-center align-self-start">
              <h3 class="mb-0">{{ $servicesCount }}</h3>
            </div>
            <h6 class="text-muted font-weight-normal">Services Provided</h6>
          </div>
          <div class="col-3">
            <div class="icon icon-box-info">
              <span class="mdi mdi-content-cut icon-item"></span>
            </div>
          </div>
        </div>
        <p class="text-muted mb-0" style="font-size: 0.85rem;">Most popular: {{ $mostPopularServiceName }}</p>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <div class="d-flex flex-row justify-content-between">
          <h4 class="card-title mb-1">Upcoming Appointments Queue</h4>
          <p class="text-muted mb-1">Next 5 scheduled visits</p>
        </div>
        <div class="row">
          <div class="col-12">
            <div class="preview-list">
              @forelse($upcomingAppointments as $appointment)
                <div class="preview-item border-bottom">
                  <div class="preview-thumbnail">
                    <div class="preview-icon bg-primary">
                      <i class="mdi mdi-account"></i>
                    </div>
                  </div>
                  <div class="preview-item-content d-sm-flex flex-grow">
                    <div class="flex-grow">
                      <h6 class="preview-subject">{{ $appointment->customer_name }}</h6>
                      <p class="text-muted mb-0">
                        {{ $appointment->service->service_name ?? 'N/A' }}
                        @if($appointment->payment_method === 'cash')
                          <span class="badge badge-secondary ml-1">Pay at Shop</span>
                        @elseif($appointment->payment_status === 'paid')
                          <span class="badge badge-success ml-1">Paid</span>
                        @else
                          <span class="badge badge-warning ml-1">Payment Pending</span>
                        @endif
                      </p>
                    </div>
                    <div class="mr-auto text-sm-right pt-2 pt-sm-0">
                      <p class="text-muted mb-0">{{ \Carbon\Carbon::parse($appointment->booking_date)->format('M j, Y') }}</p>
                      <p class="text-muted mb-0">{{ \Carbon\Carbon::parse($appointment->booking_time)->format('g:i A') }}</p>
                    </div>
                  </div>
                </div>
              @empty
                <p class="text-muted text-center py-4 mb-0">No upcoming appointments.</p>
              @endforelse
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">Quick Sync</h4>
        <p class="text-muted">Sync your service catalog, update pricing, and manage availability in real-time.</p>
        <a href="{{ url('/analytics') }}" class="btn btn-outline-success">Manage Catalog Services</a>
      </div>
    </div>
  </div>
</div>
@endsection