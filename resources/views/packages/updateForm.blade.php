<div class="container">
    <h1>Update Package</h1>

    <form action="{{ route('packages.update', ['id' => $package->package_id]) }}" method="post">
        @csrf

        <div class="form-group">
            <label for="package_name">Package Name</label>
            <input type="text" class="form-control" id="package_name" name="package_name"
                value="{{ old('package_name', $package->package_name) }}" required>
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3"
                required>{{ old('description', $package->description) }}</textarea>
        </div>


        <button type="submit" class="btn btn-primary">Update Package</button>
        <a href="{{ route('admin') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>