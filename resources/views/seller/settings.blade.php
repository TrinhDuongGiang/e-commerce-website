@extends('layouts.seller')

@section('title', 'Seller Settings')

@section('styles')
<style>
    .page-header { margin-bottom: 30px; }
    .page-title h1 { font-size: 24px; font-weight: 700; color: var(--admin-dark); }
    .page-title p { color: #64748B; font-size: 14px; }

    .settings-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
        gap: 30px;
    }

    .settings-card {
        background: white;
        padding: 25px;
        border-radius: 20px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.03);
    }

    .settings-card h3 {
        margin-bottom: 20px;
        font-size: 18px;
        border-bottom: 1px solid #F1F5F9;
        padding-bottom: 10px;
    }

    .form-group { margin-bottom: 20px; }

    .form-label {
        display: block;
        margin-bottom: 8px;
        font-size: 14px;
        font-weight: 500;
        color: #64748B;
    }

    .form-input {
        width: 100%;
        padding: 12px;
        border: 1.5px solid #E2E8F0;
        border-radius: 10px;
        font-family: inherit;
    }

    .btn-save {
        background: var(--admin-primary);
        color: white;
        border: none;
        padding: 12px 25px;
        border-radius: 10px;
        cursor: pointer;
        font-weight: 600;
        width: 100%;
    }

    .settings-alert {
        padding: 12px 16px;
        border-radius: 10px;
        margin-bottom: 20px;
        font-size: 14px;
    }

    .settings-alert.success {
        background: #DCFCE7;
        color: #166534;
    }

    .settings-alert.error {
        background: #FEE2E2;
        color: #991B1B;
    }
</style>
@endsection

@section('content')
<div class="page-header">
    <div class="page-title">
        <h1>Store Settings</h1>
        <p>Update your store information and preferences.</p>
    </div>
</div>

@if (session('success'))
    <div class="settings-alert success">
        {{ session('success') }}
    </div>
@endif

@if ($errors->any())
    <div class="settings-alert error">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<div class="settings-grid">
    <div class="settings-card">
        <h3>General Information</h3>

        <form action="{{ route('seller.settings.personal-information.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label">Full Name</label>
                <input
                    type="text"
                    name="name"
                    class="form-input"
                    value="{{ old('name', $user->name) }}"
                    required
                >
            </div>

            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input
                    type="email"
                    name="email"
                    class="form-input"
                    value="{{ old('email', $user->email) }}"
                    required
                >
            </div>

            <div class="form-group">
                <label class="form-label">Phone Number</label>
                <input
                    type="tel"
                    name="phno"
                    class="form-input"
                    value="{{ old('phno', $user->info?->phno) }}"
                    required
                >
            </div>

            <div class="form-group">
                <label class="form-label">Address</label>
                <input
                    type="text"
                    name="address"
                    class="form-input"
                    value="{{ old('address', $user->info?->address) }}"
                    required
                >
            </div>

            <button type="submit" class="btn-save">
                Update Personal Information
            </button>
        </form>
    </div>

    <div class="settings-card">
        <h3>Security</h3>

        @if ($errors->security->any())
            <div class="settings-alert error">
                @foreach ($errors->security->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if (session('success'))
            <div class="settings-alert success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->security->any())
            <div class="settings-alert error">
                @foreach ($errors->security->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form action="{{ route('seller.settings.security.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label">Current Password</label>
                <input
                    type="password"
                    name="current_password"
                    class="form-input"
                    placeholder="Enter current password"
                    required
                >
            </div>

            <div class="form-group">
                <label class="form-label">New Password</label>
                <input
                    type="password"
                    name="new_password"
                    class="form-input"
                    placeholder="Enter new password"
                    required
                >
            </div>

            <button type="submit" class="btn-save">
                Update Security
            </button>
        </form>
    </div>
</div>
@endsection
