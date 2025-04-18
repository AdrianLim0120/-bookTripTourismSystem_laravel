<x-admin-header />

<div class="admin-header-container">
    <div class="admin-header-content">
        <h1 class="admin-title">
            <i class="fas fa-box-open header-icon"></i>
            Packages Management
        </h1>
        <a href="{{ route('packages.createForm') }}" class="btn-create-package">
            <i class="fas fa-plus"></i>
            <span>Add New Package</span>
        </a>
    </div>
    <div class="admin-header-divider"></div>
</div>

<!-- Converted table to card grid -->
<div id="packageGrid">
    @foreach($packages as $package)
        <div class="package-card">
            <div class="package-image">
                @if($package->photo_path)
                    <img src="{{ $package->photo_path }}" alt="{{ $package->package_name }}">
                @else
                    <div class="no-image">No Image</div>
                @endif
            </div>

            <div class="package-content">
                <h3>{{ $package->package_name }}</h3>
                <p class="package-id">ID: {{ $package->package_id }}</p>
                <p class="package-description">{{ Str::limit($package->description, 80) }}</p>
                <p class="package-is_active">
                    Status:
                    @if($package->is_active == 1)
                        <span class="status-active">Active</span>
                    @else
                        <span class="status-inactive">Inactive</span>
                    @endif
                </p>
                <div class="package-meta">
                    <span class="price">RM {{ number_format($package->price, 2) }}</span>
                    <span class="bookings">{{ $package->bookings_count ?? count($package->bookings) }} Bookings</span>
                </div>

                <div class="package-actions">
                    <a href="{{ route('package.bookings', $package->package_id) }}" class="btn-action view-bookings">
                        <i class="fas fa-list"></i> View Bookings
                    </a>
                    <a href="{{ route('packages.updateForm', $package->package_id) }}" class="btn-action edit">
                        <i class="fas fa-edit"></i> Edit
                    </a>
                    <form action="{{ route('packages.delete', $package->package_id) }}" method="get" class="action-form">
                        <button type="submit" class="btn-action delete">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </form>
                    <form action="{{ route('packages.inactive', $package->package_id) }}" method="get"
                        class="action-form inactive-form">
                        <button type="button" class="btn-action inactive-btn">
                            <i class="fas fa-toggle-off"></i> Inactive
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>
</div>

<style>
    /* Base styles */
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f7f7f7;
        padding: 20px;
    }

    /* Header styles */
    .admin-header-container {
        margin-bottom: 2rem;
    }

    .admin-header-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0 1rem;
    }

    .admin-title {
        font-size: 1.8rem;
        font-weight: 600;
        color: #2c3e50;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .header-icon {
        color: #7f8c8d;
        font-size: 1.5rem;
    }

    .btn-create-package {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.65rem 1.15rem;
        background-color: #a0d9b4;
        color: #2c3e50;
        text-decoration: none;
        border-radius: 6px;
        font-weight: 500;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(0, 0, 0, 0.05);
        transition: all 0.2s ease;
    }

    .btn-create-package:hover {
        background-color: #8bc9a3;
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
    }

    .btn-create-package i {
        font-size: 0.9rem;
        color: #2c3e50;
    }

    .admin-header-divider {
        height: 1px;
        background-color: #ecf0f1;
        margin-top: 1.25rem;
    }

    /* Package grid styles */
    #packageGrid {
        display: grid;
        gap: 20px;
        grid-template-columns: repeat(3, 1fr);
        margin: 20px;
        padding: 20px;
    }

    /* Package card styling */
    .package-card {
        position: relative;
        background-color: white;
        border-radius: 15px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        overflow: hidden;
        transition: transform 0.3s ease-in-out;
        height: auto;
    }

    .package-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 10px rgba(0, 0, 0, 0.15);
    }

    .package-image {
        width: 100%;
        height: 200px;
        overflow: hidden;
    }

    .package-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .no-image {
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eee;
        color: #777;
    }

    .package-content {
        padding: 15px;
    }

    .package-content h3 {
        margin: 0 0 10px 0;
        font-size: 1.25rem;
        color: #2b2b2b;
    }

    .package-id {
        font-size: 0.8rem;
        color: #666;
        margin: 0 0 10px 0;
    }

    .package-description {
        font-size: 0.875rem;
        color: #333;
        margin: 0 0 15px 0;
    }

    .package-is_active {
        font-size: 0.875rem;
        color: #333;
        margin: 0 0 15px 0;
    }

    .package-meta {
        display: flex;
        justify-content: space-between;
        margin-bottom: 15px;
    }

    .price {
        font-weight: bold;
        color: #2b2b2b;
    }

    .bookings {
        font-size: 0.8rem;
        color: #666;
    }

    /* Action buttons */
    .package-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .btn-action {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 6px 10px;
        font-size: 0.8rem;
        border-radius: 4px;
        text-decoration: none;
        transition: background-color 0.3s;
    }

    .view-bookings {
        background-color: #17a2b8;
        color: white;
    }

    .edit {
        background-color: #ffc107;
        color: #212529;
    }

    .delete {
        background-color: #dc3545;
        color: white;
        border: none;
        cursor: pointer;
    }

    .inactive-btn {
        background-color: #6c757d;
        color: white;
        border: none;
        cursor: pointer;
    }

    .action-form {
        margin: 0;
    }

    /* Responsive adjustments */
    @media (max-width: 1024px) {
        #packageGrid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 768px) {
        .admin-header-content {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }

        .admin-title {
            font-size: 1.5rem;
        }

        .btn-create-package {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 640px) {
        #packageGrid {
            grid-template-columns: 1fr;
        }

        .admin-header {
            flex-direction: column;
            gap: 10px;
        }
    }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.querySelectorAll('.inactive-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            const form = btn.closest('form');
            Swal.fire({
                title: 'Are you sure?',
                text: 'This will mark the package as inactive.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, inactive it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>

@php
    $deleteAlert = session('deleteAlert');
@endphp

@if(isset($deleteAlert))
    <script>
        Swal.fire({
            icon: @json($deleteAlert['type']),
            title: @json($deleteAlert['message']),
            confirmButtonColor: '#3085d6'
        });
    </script>
@endif

@php
    $inactiveAlert = session('inactiveAlert');
@endphp

@isset($inactiveAlert)
    <script>
        Swal.fire({
            icon: @json($inactiveAlert['type']),   // success / error
            title: @json($inactiveAlert['message']),
            confirmButtonColor: '#3085d6'
        });
    </script>
@endisset