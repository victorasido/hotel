@extends('layouts.app')

@section('title', 'System Settings')

@section('content')
<div class="page-header">
    <div>
        <h1 class="page-title">System Settings</h1>
        <p class="page-subtitle">Configure hotel profile, billing variables, and user roles.</p>
    </div>
    <button class="btn btn-primary" onclick="alert('Settings save functionality coming in Phase 5.')">
        <i class="fa-solid fa-save"></i> Save Changes
    </button>
</div>

<div class="flex gap-4" style="align-items: flex-start;">
    <!-- Settings Sidebar -->
    <div class="card" style="width: 250px; padding: 1rem;">
        <ul style="list-style: none;">
            <li>
                <a href="#" style="display: block; padding: 0.75rem 1rem; border-radius: 0.5rem; background: var(--bg-hover); color: var(--primary); text-decoration: none; font-weight: 500; margin-bottom: 0.5rem;">
                    <i class="fa-solid fa-hotel" style="width: 24px;"></i> Hotel Profile
                </a>
            </li>
            <li>
                <a href="#" style="display: block; padding: 0.75rem 1rem; border-radius: 0.5rem; color: var(--text-muted); text-decoration: none; font-weight: 500; margin-bottom: 0.5rem;">
                    <i class="fa-solid fa-money-bill" style="width: 24px;"></i> Billing & Taxes
                </a>
            </li>
            <li>
                <a href="#" style="display: block; padding: 0.75rem 1rem; border-radius: 0.5rem; color: var(--text-muted); text-decoration: none; font-weight: 500;">
                    <i class="fa-solid fa-shield-halved" style="width: 24px;"></i> Roles & Permissions
                </a>
            </li>
        </ul>
    </div>

    <!-- Settings Content -->
    <div class="card" style="flex: 1;">
        <h3 style="margin-bottom: 1.5rem; font-size: 1.1rem; border-bottom: 1px solid var(--border-color); padding-bottom: 1rem;">Hotel Configuration</h3>
        
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem;">
            <div class="form-group">
                <label class="form-label">Hotel Name</label>
                <input type="text" class="form-control" value="{{ $settings['hotel_name'] }}">
            </div>
            <div class="form-group">
                <label class="form-label">Contact Email</label>
                <input type="email" class="form-control" value="{{ $settings['email'] }}">
            </div>
            <div class="form-group">
                <label class="form-label">Phone Number</label>
                <input type="text" class="form-control" value="{{ $settings['phone'] }}">
            </div>
            <div class="form-group">
                <label class="form-label">Currency Format</label>
                <input type="text" class="form-control" value="{{ $settings['currency'] }}">
            </div>
            <div class="form-group" style="grid-column: span 2;">
                <label class="form-label">Address</label>
                <input type="text" class="form-control" value="{{ $settings['address'] }}">
            </div>
        </div>
    </div>
</div>
@endsection
