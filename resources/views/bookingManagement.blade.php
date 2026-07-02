@extends('app')

@section('title', 'Bookings Management - DaHustla Barbershop')

@section('content')
<div class="row">
  <div class="col-12 grid-margin">
    <div class="d-flex justify-content-between align-items-center flex-wrap">
      <div>
        <h3 class="font-weight-bold mb-1">Bookings Management</h3>
        <p class="text-muted mb-0">View, filter, and update customer appointments</p>
      </div>
      <a href="{{ url('/bookings/create') }}" class="btn btn-success">+ New Appointment</a>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12 grid-margin">
    <div class="d-flex flex-wrap gap-2">
      <a href="{{ url('/bookingManagement') }}" class="btn btn-sm {{ !$statusFilter || $statusFilter == 'All' ? 'btn-primary' : 'btn-outline-primary' }}">
        All ({{ $counts['All'] }})
      </a>
      <a href="{{ url('/bookingManagement?status=Pending') }}" class="btn btn-sm {{ $statusFilter == 'Pending' ? 'btn-warning' : 'btn-outline-warning' }}">
        Pending ({{ $counts['Pending'] }})
      </a>
      <a href="{{ url('/bookingManagement?status=Confirmed') }}" class="btn btn-sm {{ $statusFilter == 'Confirmed' ? 'btn-success' : 'btn-outline-success' }}">
        Confirmed ({{ $counts['Confirmed'] }})
      </a>
      <a href="{{ url('/bookingManagement?status=Completed') }}" class="btn btn-sm {{ $statusFilter == 'Completed' ? 'btn-info' : 'btn-outline-info' }}">
        Completed ({{ $counts['Completed'] }})
      </a>
      <a href="{{ url('/bookingManagement?status=Cancelled') }}" class="btn btn-sm {{ $statusFilter == 'Cancelled' ? 'btn-danger' : 'btn-outline-danger' }}">
        Cancelled ({{ $counts['Cancelled'] }})
      </a>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-12 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">Appointments</h4>
        <div class="table-responsive">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>Client</th>
                <th>Service</th>
                <th>Scheduled</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($bookings as $booking)
                <tr>
                  <td>
                    <h6 class="mb-1">{{ $booking->customer_name }}</h6>
                    <p class="text-muted mb-0" style="font-size: 0.85rem;">{{ $booking->customer_phone }}</p>
                  </td>
                  <td>{{ $booking->service->service_name ?? 'Premium Grooming Session' }}</td>
                  <td>
                    <span class="d-block">{{ \Carbon\Carbon::parse($booking->booking_date)->format('F j, Y') }}</span>
                    <span class="d-block text-muted" style="font-size: 0.85rem;">{{ \Carbon\Carbon::parse($booking->booking_time)->format('g:i A') }}</span>
                  </td>
                  <td>
                    @php
                      $badgeClass = match($booking->status) {
                          'Pending' => 'badge-warning',
                          'Confirmed' => 'badge-success',
                          'Completed' => 'badge-info',
                          'Cancelled' => 'badge-danger',
                          default => 'badge-secondary',
                      };
                    @endphp
                    <span class="badge {{ $badgeClass }}">{{ $booking->status }}</span>
                  </td>
                  <td>
                    <div class="d-flex gap-2 align-items-center">
                      <form action="{{ url('/bookings/' . $booking->id . '/status') }}" method="POST">
                        @csrf
                        @method('PUT')
                        <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" style="width: auto;">
                          <option value="Pending" {{ $booking->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                          <option value="Confirmed" {{ $booking->status == 'Confirmed' ? 'selected' : '' }}>Confirmed</option>
                          <option value="Completed" {{ $booking->status == 'Completed' ? 'selected' : '' }}>Completed</option>
                          <option value="Cancelled" {{ $booking->status == 'Cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                      </form>

                      <form action="{{ url('/bookings/' . $booking->id) }}" method="POST" data-confirm="Are you sure you want to delete this booking?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="text-center text-muted py-4">
                    No bookings found{{ $statusFilter && $statusFilter !== 'All' ? ' for status: ' . $statusFilter : '' }}.
                  </td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        {{-- Pagination links: requires $bookings to come from ->paginate() in the controller,
             not ->get(). withQueryString() on the controller side keeps the active
             status filter (?status=Pending etc.) intact across page clicks. --}}
        <div class="d-flex justify-content-center mt-4">
          {{ $bookings->links() }}
        </div>

      </div>
    </div>
  </div>
</div>
@endsection
