@extends('layouts.app')

@section('title', 'Room Inventory')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Room Inventory</h1>
        <p class="page-subtitle">Manage hotel rooms and view their current status.</p>
    </div>
    <button class="btn btn-primary" onclick="alert('Creating new rooms is coming in Phase 5!')">
        <i class="fa-solid fa-plus"></i> Add Room
    </button>
</div>

<div class="card">
    @if($rooms->isEmpty())
        <div style="text-align: center; padding: 3rem 0; color: var(--text-muted);">
            <i class="fa-solid fa-bed" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
            <p>No rooms exist in the inventory.</p>
        </div>
    @else
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th style="width: 100px;">Room No.</th>
                        <th>Type</th>
                        <th>Capacity</th>
                        <th>Floor</th>
                        <th>Price/Night</th>
                        <th>Status</th>
                        <th style="text-align: right;">Total Bookings</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($rooms as $room)
                    <tr>
                        <td style="font-weight: 700; color: var(--primary);">{{ $room->room_number }}</td>
                        <td style="text-transform: capitalize; font-weight: 500;">{{ $room->type }}</td>
                        <td><i class="fa-solid fa-user-group text-muted mr-1"></i> {{ $room->capacity }}</td>
                        <td>{{ $room->floor ?? '-' }}</td>
                        <td style="font-weight: 600;">${{ number_format($room->price_per_night, 2) }}</td>
                        <td>
                            @if($room->status == 'available')
                                <span class="badge badge-confirmed">Available</span>
                            @elseif($room->status == 'occupied')
                                <span class="badge badge-pending">Occupied</span>
                            @else
                                <span class="badge badge-checked_out">{{ ucfirst($room->status) }}</span>
                            @endif
                        </td>
                        <td style="text-align: right;">{{ $room->reservations_count }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
