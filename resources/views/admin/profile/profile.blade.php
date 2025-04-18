<div class="admin-profile-container">
    <div class="admin-profile-header">
        <h2>Admin Profile</h2>
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
    </div>

    <!-- Profile Information Display -->
    <div class="admin-profile-card">
        <div class="profile-info">
            <div class="info-row">
                <span class="info-label">Full Name:</span>
                <span class="info-value">{{ $user->name }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Email:</span>
                <span class="info-value">{{ $user->email }}</span>
            </div>

            <div class="info-row">
                <span class="info-label">Contact Number:</span>
                <span class="info-value">{{ $user->contact_number }}</span>
            </div>
        </div>

        <div class="profile-actions">
            <a href="{{ route('admin.profile.updateInfoForm', ['id' => $user->user_id]) }}" class="btn-edit">
                Edit Personal Info
            </a>

        </div>
    </div>
</div>

<style>
    .admin-profile-container {
        max-width: 900px;
        margin: 2rem auto;
        padding: 0 1rem;
    }

    .admin-profile-header {
        margin-bottom: 1.5rem;
    }

    .admin-profile-header h2 {
        font-size: 1.8rem;
        color: #2d3748;
        margin-bottom: 0.5rem;
    }

    .admin-profile-card {
        background: white;
        border-radius: 0.5rem;
        padding: 2rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    .profile-info {
        margin-bottom: 2rem;
    }

    .info-row {
        display: flex;
        margin-bottom: 1rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #edf2f7;
    }

    .info-label {
        font-weight: 500;
        color: #4a5568;
        width: 150px;
    }

    .info-value {
        color: #2d3748;
        flex: 1;
    }

    .profile-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
    }

    .btn-edit {
        background-color: #4299e1;
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 0.375rem;
        text-decoration: none;
        font-weight: 500;
        transition: background-color 0.2s;
        text-align: center;
        flex: 1;
    }

    .btn-edit:hover {
        background-color: #3182ce;
    }

    .btn-change-password {
        background-color: #48bb78;
        color: white;
        padding: 0.75rem 1.5rem;
        border-radius: 0.375rem;
        text-decoration: none;
        font-weight: 500;
        transition: background-color 0.2s;
        text-align: center;
        flex: 1;
    }

    .btn-change-password:hover {
        background-color: #38a169;
    }

    .alert-success {
        background-color: #f0fff4;
        color: #2f855a;
        padding: 1rem;
        border-radius: 0.375rem;
        border-left: 4px solid #48bb78;
        margin-bottom: 1.5rem;
    }
</style>