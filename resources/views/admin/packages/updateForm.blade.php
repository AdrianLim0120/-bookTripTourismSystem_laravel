<x-admin-header />

<div class="form-container">
    <div class="form-header">
        <h1>Update Package</h1>
        <a href="{{ route('admin') }}" class="btn-back">
            <i class="fas fa-arrow-left"></i> Back to Packages
        </a>
    </div>

    <div class="form-card">
        <form action="{{ route('packages.update', ['id' => $package->package_id]) }}" method="post">
            @csrf

            <div class="form-group">
                <label for="package_name">Package Name</label>
                <input type="text" id="package_name" name="package_name"
                    value="{{ old('package_name', $package->package_name) }}" required>
            </div>

            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="5"
                    required>{{ old('description', $package->description) }}</textarea>
            </div>

            <div class="form-group">
                <label for="photo_path">Image URL</label>
                <input type="url" id="photo_path" name="photo_path"
                    value="{{ old('photo_path', $package->photo_path) }}" placeholder="https://example.com/image.jpg">
                @if($package->photo_path)
                    <div class="image-preview">
                        <img src="{{ $package->photo_path }}" alt="Current package image" class="preview-image">
                    </div>
                @endif
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Update Package
                </button>
                <a href="{{ route('admin') }}" class="btn-cancel">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<style>
    /* Base styles */
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f7f7f7;
        padding: 20px;
    }

    .form-container {
        max-width: 800px;
        margin: 0 auto;
    }

    .form-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .form-header h1 {
        margin: 0;
        color: #2b2b2b;
    }

    .btn-back {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 8px 15px;
        background-color: #6c757d;
        color: white;
        text-decoration: none;
        border-radius: 4px;
        transition: background-color 0.3s;
    }

    .btn-back:hover {
        background-color: #5a6268;
    }

    /* Form card */
    .form-card {
        background-color: white;
        border-radius: 8px;
        padding: 30px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    /* Form elements */
    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 500;
        color: #495057;
    }

    .form-group input[type="text"],
    .form-group input[type="number"],
    .form-group input[type="date"],
    .form-group input[type="url"],
    .form-group textarea {
        width: 100%;
        padding: 10px 15px;
        border: 1px solid #ced4da;
        border-radius: 4px;
        font-size: 1rem;
        transition: border-color 0.3s, box-shadow 0.3s;
    }

    .form-group textarea {
        min-height: 120px;
        resize: vertical;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: #80bdff;
        outline: 0;
        box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
    }

    /* Image preview */
    .image-preview {
        margin-top: 15px;
    }

    .preview-image {
        max-width: 200px;
        max-height: 150px;
        border-radius: 4px;
        border: 1px solid #eee;
    }

    /* Form actions */
    .form-actions {
        display: flex;
        gap: 15px;
        margin-top: 30px;
    }

    .btn-submit,
    .btn-cancel {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 10px 20px;
        border-radius: 4px;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-submit {
        background-color: #28a745;
        color: white;
        border: none;
    }

    .btn-submit:hover {
        background-color: #218838;
    }

    .btn-cancel {
        background-color: #6c757d;
        color: white;
        text-decoration: none;
    }

    .btn-cancel:hover {
        background-color: #5a6268;
    }

    /* Responsive adjustments */
    @media (max-width: 768px) {
        .form-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 15px;
        }

        .form-actions {
            flex-direction: column;
        }

        .btn-submit,
        .btn-cancel {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<script>
    // Live image preview for URL changes
    document.getElementById('photo_path').addEventListener('input', function (e) {
        const preview = document.querySelector('.image-preview');
        if (e.target.value) {
            if (!preview) {
                const div = document.createElement('div');
                div.className = 'image-preview';
                const img = document.createElement('img');
                img.className = 'preview-image';
                img.alt = 'Package image preview';
                img.onerror = function () {
                    this.style.display = 'none';
                };
                div.appendChild(img);
                e.target.parentNode.appendChild(div);
            }
            document.querySelector('.preview-image').src = e.target.value;
        } else if (preview) {
            preview.remove();
        }
    });
</script>