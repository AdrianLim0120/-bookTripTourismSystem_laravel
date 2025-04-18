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
    <form action="{{ route('admin.profile.updateInfo', ['id' => $user->user_id]) }}" method="post">
        @csrf

        <div class="form-row">
            <label for="name">Full Name</label>

            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
        </div>

        <div class="form-row">
            <label for="contact_number">Contact Number</label>
            <input type="tel" id="contact_number" name="contact_number"
                value="{{ old('contact_number', $user->contact_number) }}" required>

        </div>



        <div class="form-actions">
            <button type="submit" class="btn-submit">
                <i class="fas fa-save"></i> Update Info
            </button>
            <a href="{{ route('admin') }}" class="btn-cancel">
                <i class="fas fa-times"></i> Cancel
            </a>
        </div>
    </form>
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