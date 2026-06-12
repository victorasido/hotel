@extends('layouts.app')

@section('title', 'Invoices')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">Billing & Invoices</h1>
        <p class="page-subtitle">View and print invoices for active or past reservations.</p>
    </div>
</div>

<div class="card">
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Invoice No.</th>
                    <th>Date Issued</th>
                    <th>Billed To</th>
                    <th>Status</th>
                    <th style="text-align: right;">Amount</th>
                    <th style="text-align: right;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($invoices as $res)
                <tr>
                    <td style="font-weight: 600;">INV-{{ str_pad($res->id, 6, '0', STR_PAD_LEFT) }}</td>
                    <td class="text-muted">{{ $res->created_at->format('M d, Y') }}</td>
                    <td>
                        <div style="font-weight: 500;">{{ $res->user->name }}</div>
                        <div style="font-size: 0.8rem;" class="text-muted">{{ $res->user->email }}</div>
                    </td>
                    <td>
                        @if($res->status == 'checked_out')
                            <span class="badge badge-checked_out">Paid / Closed</span>
                        @else
                            <span class="badge badge-pending">Pending Settlement</span>
                        @endif
                    </td>
                    <td style="text-align: right; font-weight: 600;">${{ number_format($res->total_price, 2) }}</td>
                    <td style="text-align: right;">
                        <a href="{{ route('reservations.invoice', $res) }}" target="_blank" class="btn btn-outline" style="padding: 0.4rem 0.8rem; font-size: 0.85rem;">
                            <i class="fa-solid fa-print"></i> Print Receipt
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 3rem; color: var(--text-muted);">
                        No invoices generated yet.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
