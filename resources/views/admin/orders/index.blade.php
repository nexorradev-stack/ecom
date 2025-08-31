@extends('layouts.app')
@push('head')
    <link rel="stylesheet" href="{{ asset('assets/css/admin-order.css') }}">
@endpush

@section('content')
<div class="orders-wrapper">
    <h2 class="orders-title">📦 Manage Orders</h2>

    <table class="orders-table">
        <thead>
            <tr>
                <th>ID</th>
                <th>User</th>
                <th>Status</th>
                <th>Total</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                <tr>
                    <td>#{{ $order->id }}</td>
                    <td>{{ $order->user->name ?? 'N/A' }}</td>
                    <td>
                        <span class="status {{ $order->status }}">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td>Rs {{ number_format($order->total, 2) }}</td>
                    <td>{{ $order->created_at->format('d M Y') }}</td>
                    <td>
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="btn-view">View</a>
                         
                      <form action="{{ route('admin.orders.destroy', $order->id) }}" method="POST" style="display:inline;">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn-delete" onclick="return confirm('Are you sure you want to delete this order?')">Delete</button>
</form>

                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="no-data">No orders found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection


<style>
    /* === Admin Orders Table === */
.orders-wrapper {
  padding: 20px;
  background: #121212;
  color: #eee;
  border-radius: 12px;
  box-shadow: 0 6px 20px rgba(0,0,0,0.4);
}

.orders-title {
  font-size: 20px;
  font-weight: 600;
  margin-bottom: 16px;
  color: #fff;
}

.orders-table {
  width: 100%;
  border-collapse: collapse;
  background: #1f1f1f;
  border-radius: 10px;
  overflow: hidden;
}

.orders-table th,
.orders-table td {
  padding: 12px 16px;
  text-align: left;
}

.orders-table thead {
  background: #2a2a2a;
}

.orders-table th {
  font-size: 14px;
  color: #bbb;
  text-transform: uppercase;
  letter-spacing: 0.5px;
}

.orders-table tbody tr {
  border-bottom: 1px solid #333;
  transition: background 0.2s;
}

.orders-table tbody tr:hover {
  background: #292929;
}

.no-data {
  text-align: center;
  padding: 20px;
  color: #aaa;
  font-style: italic;
}

/* Status Labels */
.status {
  padding: 4px 8px;
  border-radius: 6px;
  font-size: 12px;
  font-weight: 600;
  text-transform: capitalize;
}

.status.pending {
  background: #ff9800;
  color: #fff;
}

.status.completed {
  background: #4caf50;
  color: #fff;
}

.status.cancelled {
  background: #f44336;
  color: #fff;
}

/* Action Buttons */
.btn-view,
.btn-edit,
.btn-delete {
  display: inline-block;
  padding: 6px 10px;
  border-radius: 6px;
  font-size: 12px;
  text-decoration: none;
  margin-right: 4px;
  transition: 0.2s;
  border: none;
  cursor: pointer;
}

.btn-view {
  background: #2196f3;
  color: #fff;
}

.btn-edit {
  background: #ffc107;
  color: #000;
}

.btn-delete {
  background: #e53935;
  color: #fff;
}

.btn-view:hover { background: #1976d2; }
.btn-edit:hover { background: #e0a800; }
.btn-delete:hover { background: #c62828; }

</style>