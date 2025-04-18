<div class="admin-profile-container">
    <div class="admin-profile-header">
        <h2>Admin Profile</h2>
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
    </div>

    <!-- Form 1: Update Personal Info -->
    <div class="admin-profile-card">
        <form action="{{ route('admin.profile.updateInfo', ['id' => Auth::user()->user_id]) }}" method="post">
            @csrf

            <div class="form-row">
                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}">

                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}">

                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="contact_number">Contact Number</label>
                    <input type="tel" id="contact_number" name="contact_number"
                        value="{{ old('contact_number', $user->contact_number) }}">

                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-save">Save Info</button>
            </div>
        </form>
    </div>

    <!-- Form 2: Change Password -->
    <div class="admin-profile-card" style="margin-top: 2rem;">
        <form action="{{ route('admin.profile.updatePassword', ['id' => Auth::user()->user_id]) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="password-section">
                <h3>Change Password</h3>
                <div class="form-row">
                    <div class="form-group">
                        <label for="password">New Password</label>
                        <input type="password" id="password" name="password" required>
                        @error('password')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Confirm Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-save">Change Password</button>
            </div>
        </form>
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

    .form-row {
        display: flex;
        gap: 1.5rem;
        margin-bottom: 1.5rem;
    }

    .form-group {
        flex: 1;
    }

    .form-group label {
        display: block;
        margin-bottom: 0.5rem;
        font-weight: 500;
        color: #4a5568;
    }

    .form-group input {
        width: 100%;
        padding: 0.75rem;
        border: 1px solid #e2e8f0;
        border-radius: 0.375rem;
        font-size: 1rem;
    }

    .form-group input:focus {
        border-color: #4299e1;
        outline: none;
        box-shadow: 0 0 0 3px rgba(66, 153, 225, 0.2);
    }

    .error-message {
        color: #e53e3e;
        font-size: 0.875rem;
        margin-top: 0.25rem;
    }

    .password-section {
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid #edf2f7;
    }

    .password-section h3 {
        font-size: 1.25rem;
        color: #2d3748;
        margin-bottom: 1rem;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
        gap: 1rem;
        margin-top: 2rem;
    }

    .btn-save {
        background-color: #4299e1;
        color: white;
        padding: 0.75rem 1.5rem;
        border: none;
        border-radius: 0.375rem;
        font-weight: 500;
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .btn-save:hover {
        background-color: #3182ce;
    }

    .btn-cancel {
        background-color: #edf2f7;
        color: #4a5568;
        padding: 0.75rem 1.5rem;
        border-radius: 0.375rem;
        text-decoration: none;
        font-weight: 500;
        transition: background-color 0.2s;
    }

    .btn-cancel:hover {
        background-color: #e2e8f0;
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