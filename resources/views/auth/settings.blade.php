@extends('layouts.log2home')

@section('title', 'User Settings')

@section('content')

<style>
    :root {
        --primary-color: #4f46e5;
        --bg-color: #f9fafb;
        --card-bg: #ffffff;
        --text-main: #111827;
        --text-muted: #6b7280;
        --border-color: #e5e7eb;
        --success: #10b981;
        --error: #ef4444;
        --warning-bg: #fffbeb;
        --warning-text: #92400e;
    }

    .settings-wrapper {
        max-width: 1400px; /* Nilakihan ko pa konti para sa 3 columns */
        margin: 2rem auto;
        padding: 0 1.5rem;
        font-family: 'Inter', sans-serif;
    }

    .settings-header {
        margin-bottom: 2rem;
    }

    .settings-header h1 {
        font-size: 1.875rem;
        color: var(--text-main);
        font-weight: 700;
    }

    /* Updated Grid to support 3 cards in landscape */
    .settings-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
        align-items: stretch;
    }

    .section-card {
        background: var(--card-bg);
        border: 1px solid var(--border-color);
        border-radius: 12px;
        padding: 2rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        display: flex;
        flex-direction: column;
    }

    .section-card h2 {
        font-size: 1.25rem;
        margin-bottom: 1.5rem;
        color: var(--text-main);
        border-bottom: 1px solid var(--border-color);
        padding-bottom: 0.75rem;
    }

    .form-group {
        margin-bottom: 1.25rem;
    }

    .form-group label {
        display: block;
        font-size: 0.875rem;
        font-weight: 600;
        color: var(--text-muted);
        margin-bottom: 0.5rem;
    }

    .form-control {
        width: 100%;
        padding: 0.625rem;
        border: 1px solid var(--border-color);
        border-radius: 6px;
        font-size: 1rem;
        transition: border-color 0.2s;
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    }

    /* Note Card Specific Styles */
    .note-box {
        background-color: var(--warning-bg);
        border-left: 4px solid #f59e0b;
        padding: 1rem;
        border-radius: 4px;
        font-size: 0.875rem;
        color: var(--warning-text);
        margin-bottom: 1rem;
    }

    .profile-preview {
        display: flex;
        align-items: center;
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .profile-preview img {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--border-color);
    }

    .btn-update {
        background-color: var(--primary-color);
        color: white;
        padding: 0.625rem 1.25rem;
        border-radius: 6px;
        border: none;
        font-weight: 600;
        cursor: pointer;
        transition: opacity 0.2s;
        width: 100%;
        margin-top: auto; /* Push button to bottom */
    }

    .btn-update:hover { opacity: 0.9; }

    .toast {
        padding: 1rem;
        border-radius: 8px;
        margin-bottom: 1.5rem;
        color: white;
        font-weight: 500;
    }
    .toast-success { background-color: var(--success); }
    .toast-error { background-color: var(--error); }

    /* Responsive */
    @media (max-width: 1024px) {
        .settings-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .settings-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="settings-wrapper">
    <div class="settings-header">
        <h1>Account Settings</h1>
        <p style="color: var(--text-muted)">Manage your profile information, security, and personal notes.</p>
        
    </div>
<div class="note-box">
    <strong>Auto Logout:</strong>
    Your account will automatically log out after
    <strong>{{ $sessionLifetime }} minutes</strong>
    of inactivity.
</div>
    @if(session('success'))
    <div class="toast toast-success">{{ session('success') }}</div>
    @endif

    <div class="settings-grid">
        <div class="section-card">
            <h2>Profile Information</h2>
            <form action="{{ route('settings.profile') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="profile-preview">
                    <img src="{{ $user->profile_picture ? asset('storage/profile/'.$user->profile_picture) : asset('image/default-avatar.png') }}" alt="Avatar">
                    <div class="form-group">
                        <label>Change Photo</label>
                        <input type="file" name="profile_picture" class="form-control" style="border:none; padding:0;">
                    </div>
                </div>

                <div class="form-group">
                    <label>Username</label>
                    <input type="text" name="username" class="form-control" value="{{ $user->username }}" required>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" value="{{ $user->email }}" required>
                </div>

                <button type="submit" class="btn-update">Save Changes</button>
            </form>
        </div>

        <div class="section-card">
            <h2>Security</h2>
            <form action="{{ route('settings.password') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Current Password</label>
                    <input type="password" name="current_password" class="form-control" placeholder="••••••••" required>
                </div>

                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>

                <div class="form-group">
                    <label>Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn-update">Update Password</button>
            </form>
        </div>

       <div class="section-card">
    <h2>Quick Notes & Reminders</h2>
    
    <div style="display: flex; flex-direction: column; gap: 1rem;">
        <div class="note-item" style="background: #f3f4f6; padding: 1rem; border-radius: 8px; border-left: 4px solid var(--primary-color);">
            <strong style="display: block; color: var(--text-main); margin-bottom: 0.25rem;">Security Tip</strong>
            <p style="margin: 0; font-size: 0.875rem; color: var(--text-muted);">Never share your password with anyone, even administrators.</p>
        </div>

        <div class="note-item" style="background: #f3f4f6; padding: 1rem; border-radius: 8px; border-left: 4px solid #10b981;">
            <strong style="display: block; color: var(--text-main); margin-bottom: 0.25rem;">Profile Photo</strong>
            <p style="margin: 0; font-size: 0.875rem; color: var(--text-muted);">Use a clear professional photo (JPG or PNG, max 2MB).</p>
        </div>

        <div class="note-item" style="background: #f3f4f6; padding: 1rem; border-radius: 8px; border-left: 4px solid #f59e0b;">
            <strong style="display: block; color: var(--text-main); margin-bottom: 0.25rem;">Email Updates</strong>
            <p style="margin: 0; font-size: 0.875rem; color: var(--text-muted);">Changing your email will require re-verification on your next login.</p>
        </div>

        <div class="note-item" style="background: #f3f4f6; padding: 1rem; border-radius: 8px; border-left: 4px solid #ef4444;">
            <strong style="display: block; color: var(--text-main); margin-bottom: 0.25rem;">Support</strong>
            <p style="margin: 0; font-size: 0.875rem; color: var(--text-muted);">Need help? Contact support@yourdomain.com for account issues.</p>
        </div>
    </div>

    <div style="margin-top: auto; padding-top: 1.5rem; text-align: center; font-size: 0.75rem; color: var(--text-muted);">
        Last checked: {{ date('M d, Y') }}
    </div>
</div>
    </div>
</div>

@endsection