@extends('layouts.app')

@section('title', 'Guests')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Guest CRM</h1>
        <p class="page-subtitle">View and manage all registered guests.</p>
    </div>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Guest Name</th>
                    <th>Contact Email</th>
                    <th>Joined Date</th>
                    <th style="text-align: right;">Total Stays</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($guests as $guest)
                <tr>
                    <td style="font-weight: 600;">
                        <div class="flex items-center gap-2">
                            <div class="avatar" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                {{ substr($guest->name, 0, 1) }}
                            </div>
                            {{ $guest->name }}
                        </div>
                    </td>
                    <td class="text-muted">{{ $guest->email }}</td>
                    <td>{{ $guest->created_at->format('M d, Y') }}</td>
                    <td style="text-align: right;">
                        <span class="badge badge-confirmed" style="font-size: 0.8rem;">{{ $guest->reservations_count }}</span>
                    </td>
                    <td style="text-align: right;">
                        <button class="btn-icon" title="View Profile" onclick="alert('Profile view coming in future update.')">
                            <i class="fa-solid fa-address-card"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 3rem; color: var(--text-muted);">
                        No guests registered yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
