@extends('layouts.app')

@section('title', 'New Booking')

@section('content')

<div class="page-header">
    <div>
        <h1 class="page-title">New Booking</h1>
        <p class="page-subtitle">Check availability and create a new reservation.</p>
    </div>
    <a href="{{ route('reservations.index') }}" class="btn btn-outline">
        <i class="fa-solid fa-arrow-left"></i> Back to Front Desk
    </a>
</div>

<div class="card mb-4">
    <h3 style="margin-bottom: 1.5rem; font-size: 1.1rem; border-bottom: 1px solid var(--border-color); padding-bottom: 1rem;">
        <i class="fa-solid fa-magnifying-glass" style="color: var(--primary); margin-right: 8px;"></i> Availability Search
    </h3>
    
    <form action="{{ route('reservations.create') }}" method="GET" class="flex gap-4 items-center" style="align-items: flex-end;">
        <div class="form-group" style="flex: 1; margin-bottom: 0;">
            <label class="form-label">Check-in Date <span style="color: var(--danger);">*</span></label>
            <input type="date" name="check_in_date" class="form-control" value="{{ $checkInDate ?? '' }}" required>
        </div>
        <div class="form-group" style="flex: 1; margin-bottom: 0;">
            <label class="form-label">Check-out Date <span style="color: var(--danger);">*</span></label>
            <input type="date" name="check_out_date" class="form-control" value="{{ $checkOutDate ?? '' }}" required>
        </div>
        <button type="submit" class="btn btn-primary" style="height: 42px;">
            <i class="fa-solid fa-search"></i> Check Rooms
        </button>
    </form>
</div>

@if($checkInDate && $checkOutDate)
    <h3 style="margin: 2rem 0 1rem; font-size: 1.1rem;"><i class="fa-solid fa-bed" style="color: var(--primary); margin-right: 8px;"></i> Available Inventory</h3>
    
    @if($availableRooms->isEmpty())
        <div class="card" style="text-align: center; padding: 4rem 0;">
            <i class="fa-solid fa-calendar-xmark" style="font-size: 3rem; color: var(--warning); margin-bottom: 1rem;"></i>
            <h4 style="font-size: 1.25rem; margin-bottom: 0.5rem;">No Rooms Available</h4>
            <p class="text-muted">There is no inventory matching the selected dates. Please adjust your search parameters.</p>
        </div>
    @else
        <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 1.5rem;">
            @foreach($availableRooms as $room)
                <div class="card" style="display: flex; flex-direction: column; position: relative; overflow: hidden;">
                    <!-- Top color accent based on room type -->
                    <div style="position: absolute; top: 0; left: 0; right: 0; height: 4px; background: var(--primary);"></div>
                    
                    <div class="flex justify-between items-center mb-4 mt-2">
                        <div style="font-size: 1.25rem; font-weight: 700;">Room {{ $room->room_number }}</div>
                        <span class="badge badge-confirmed" style="font-size: 0.7rem;">{{ ucfirst($room->type) }}</span>
                    </div>
                    
                    <div style="margin-bottom: 1.5rem;">
                        <span style="font-size: 2rem; font-weight: 700; color: var(--text-main);">${{ number_format($room->price_per_night, 2) }}</span>
                        <span class="text-muted">/ night</span>
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-bottom: 1.5rem; padding: 1rem; background: var(--bg-base); border-radius: 0.5rem;">
                        <div>
                            <div class="text-muted" style="font-size: 0.75rem; text-transform: uppercase;">Capacity</div>
                            <div style="font-weight: 600;"><i class="fa-solid fa-user-group" style="margin-right: 5px; color: var(--primary);"></i> {{ $room->capacity }} Person(s)</div>
                        </div>
                        <div>
                            <div class="text-muted" style="font-size: 0.75rem; text-transform: uppercase;">Floor</div>
                            <div style="font-weight: 600;"><i class="fa-solid fa-building" style="margin-right: 5px; color: var(--primary);"></i> {{ $room->floor ?? 'N/A' }}</div>
                        </div>
                    </div>
                    
                    <form action="{{ route('reservations.store') }}" method="POST" style="margin-top: auto;">
                        @csrf
                        <input type="hidden" name="room_id" value="{{ $room->id }}">
                        <input type="hidden" name="check_in_date" value="{{ $checkInDate }}">
                        <input type="hidden" name="check_out_date" value="{{ $checkOutDate }}">
                        <button type="submit" class="btn btn-primary" style="width: 100%; justify-content: center;">
                            <i class="fa-solid fa-check-circle"></i> Complete Booking
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
@endif

@endsection
