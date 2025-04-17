<div class="container">
    <h1>Create New Package</h1>

    <form action="{{ route('packages.create') }}" method="POST">
        @csrf

        <div class="row">
            <!-- Left Column -->
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label>Package Name</label>
                    <input type="text" name="package_name" class="form-control" required
                        placeholder="e.g., Johor Theme Park Adventure">
                </div>

                <div class="form-group mb-3">
                    <label>Description</label>
                    <textarea name="description" class="form-control" rows="5" required
                        placeholder="Package details..."></textarea>
                </div>
            </div>

            <!-- Right Column -->
            <div class="col-md-6">
                <div class="form-group mb-3">
                    <label>Price (RM)</label>
                    <input type="number" step="0.01" name="price" class="form-control" required placeholder="200.00">
                </div>

                <div class="form-group mb-3">
                    <label>Date</label>
                    <input type="date" name="date" class="form-control" required min="{{ now()->format('Y-m-d') }}">
                </div>

                <div class="form-group mb-3">
                    <label>Image URL</label>
                    <input type="url" name="photo_path" class="form-control"
                        placeholder="https://example.com/image.jpg">
                    <small class="text-muted">Paste a direct image link</small>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Create Package
        </button>
        <a href="{{ route('admin') }}" class="btn btn-secondary">
            <i class="fas fa-times"></i> Cancel
        </a>
    </form>
</div>