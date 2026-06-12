@extends('layouts.app')

@section('title', 'Front Desk Dashboard')

@section('content')

<style>
    /* Dashboard specific styles */
    .kpi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }
    
    .kpi-card {
        background-color: var(--bg-surface);
        border: 1px solid var(--border-color);
        border-radius: 0.75rem;
        padding: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1.25rem;
        transition: transform 0.2s;
    }
    
    .kpi-card:hover { transform: translateY(-3px); }
    
    .kpi-icon {
        width: 50px;
        height: 50px;
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }
    
    .kpi-icon.arrivals { background: var(--info-bg); color: var(--info); }
    .kpi-icon.departures { background: var(--warning-bg); color: var(--warning); }
    .kpi-icon.in-house { background: var(--success-bg); color: var(--success); }
    .kpi-icon.available { background: rgba(168, 85, 247, 0.1); color: #a855f7; }
    
    .kpi-value { font-size: 1.75rem; font-weight: 700; color: var(--text-main); line-height: 1.2; }
    .kpi-label { font-size: 0.875rem; color: var(--text-muted); font-weight: 500; }
    
    /* Toolbar */
    .toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.5rem;
    }
</style>

<div class="page-header">
    <div>
        <h1 class="page-title">Front Desk Operations</h1>
        <p class="page-subtitle">Overview of today's activities and all active reservations.</p>
    </div>
    <a href="{{ route('reservations.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus"></i> New Booking
    </a>
</div>

<!-- KPI Cards -->
<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-icon arrivals"><i class="fa-solid fa-plane-arrival"></i></div>
        <div>
            <div class="kpi-value">{{ $kpi['arrivals'] ?? 0 }}</div>
            <div class="kpi-label">Arrivals Today</div>
        </div>
    </div>
    
    <div class="kpi-card">
        <div class="kpi-icon departures"><i class="fa-solid fa-plane-departure"></i></div>
        <div>
            <div class="kpi-value">{{ $kpi['departures'] ?? 0 }}</div>
            <div class="kpi-label">Departures Today</div>
        </div>
    </div>
    
    <div class="kpi-card">
        <div class="kpi-icon in-house"><i class="fa-solid fa-bed"></i></div>
        <div>
            <div class="kpi-value">{{ $kpi['in_house'] ?? 0 }}</div>
            <div class="kpi-label">In-House Guests</div>
        </div>
    </div>
    
    <div class="kpi-card">
        <div class="kpi-icon available"><i class="fa-solid fa-door-open"></i></div>
        <div>
            <div class="kpi-value">{{ $kpi['available_rooms'] ?? 0 }}</div>
            <div class="kpi-label">Available Rooms</div>
        </div>
    </div>
</div>

<!-- Data Table -->
<div class="card">
    <div class="toolbar">
        <h3 style="font-size: 1.1rem; font-weight: 600;">Active Reservations</h3>
        <div class="flex gap-2">
            <button class="btn btn-outline" style="padding: 0.4rem 0.8rem;"><i class="fa-solid fa-filter"></i> Filter</button>
            <button class="btn btn-outline" style="padding: 0.4rem 0.8rem;"><i class="fa-solid fa-download"></i> Export</button>
        </div>
    </div>

    @if($reservations->isEmpty())
        <div style="text-align: center; padding: 3rem 0; color: var(--text-muted);">
            <i class="fa-regular fa-folder-open" style="font-size: 3rem; margin-bottom: 1rem; opacity: 0.5;"></i>
            <p>No reservations found in the system.</p>
        </div>
    @else
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th style="width: 80px;">Res ID</th>
                        <th>Guest Name</th>
                        <th>Room</th>
                        <th>Dates</th>
                        <th>Status</th>
                        <th style="text-align: right;">Total Price</th>
                        <th style="text-align: right;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($reservations as $res)
                    <tr>
                        <td style="color: var(--text-muted); font-weight: 500;">#{{ str_pad($res->id, 5, '0', STR_PAD_LEFT) }}</td>
                        <td>
                            <div style="font-weight: 600;">{{ $res->user->name }}</div>
                            <div style="font-size: 0.8rem; color: var(--text-muted);">{{ $res->user->email }}</div>
                        </td>
                        <td>
                            <div style="font-weight: 600;">{{ $res->room->room_number }}</div>
                            <div style="font-size: 0.8rem; color: var(--text-muted); text-transform: capitalize;">{{ $res->room->type }}</div>
                        </td>
                        <td>
                            <div style="font-weight: 500;">
                                {{ \Carbon\Carbon::parse($res->check_in_date)->format('M d') }} 
                                <i class="fa-solid fa-arrow-right" style="font-size: 0.7rem; color: var(--text-muted); margin: 0 4px;"></i> 
                                {{ \Carbon\Carbon::parse($res->check_out_date)->format('M d') }}
                            </div>
                            <div style="font-size: 0.8rem; color: var(--text-muted);">{{ $res->nights }} night(s)</div>
                        </td>
                        <td>
                            <span class="badge badge-{{ $res->status }}">{{ str_replace('_', ' ', $res->status) }}</span>
                        </td>
                        <td style="text-align: right; font-weight: 600;">
                            ${{ number_format($res->total_price, 2) }}
                        </td>
                        <td>
                            <div class="flex items-center justify-between" style="justify-content: flex-end; gap: 0.5rem;">
                                @if($res->canCheckIn())
                                    <form action="{{ route('reservations.check-in', $res) }}" method="POST" title="Check In">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn-icon success"><i class="fa-solid fa-sign-in-alt"></i></button>
                                    </form>
                                @endif

                                @if($res->canCheckOut())
                                    <form action="{{ route('reservations.check-out', $res) }}" method="POST" title="Check Out">
                                        @csrf @method('PATCH')
                                        <button type="submit" class="btn-icon danger"><i class="fa-solid fa-sign-out-alt"></i></button>
                                    </form>
                                @endif

                                <a href="{{ route('reservations.invoice', $res) }}" target="_blank" class="btn-icon" title="Print Invoice">
                                    <i class="fa-solid fa-print"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
