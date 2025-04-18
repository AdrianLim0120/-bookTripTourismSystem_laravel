<x-admin-header />

<div class="form-container">
    <div class="form-header">
        <h1>Create New Package</h1>
    </div>

    <div class="form-card">
        <form action="{{ route('packages.create') }}" method="POST">
            @csrf

            <div class="form-grid">
                <!-- Left Column -->
                <div class="form-column">
                    <div class="form-group">
                        <label>Package Name</label>
                        <input type="text" name="package_name" required
                            placeholder="e.g., Johor Theme Park Adventure">
                    </div>
                    
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="5" required
                            placeholder="Package details..."></textarea>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="form-column">
                    <div class="form-group">
                        <label>Price (RM)</label>
                        <input type="number" step="0.01" name="price" required placeholder="200.00">
                    </div>
                    
                    <div class="form-group">
                        <label>Date</label>
                        <input type="date" name="date" required min="{{ now()->format('Y-m-d') }}">
                    </div>
                    
                    <div class="form-group">
                        <label>Image URL</label>
                        <input type="url" name="photo_path"
                            placeholder="https://example.com/image.jpg">
                        <small class="hint-text">Paste a direct image link</small>
                        <div class="image-preview-container" style="display: none;">
                            <img id="imagePreview" class="preview-image" alt="Image preview">
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn-submit">
                    <i class="fas fa-save"></i> Create Package
                </button>
                <a href="{{ route('admin') }}" class="btn-cancel">
                    <i class="fas fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<style>
    /* Base styles from your card design */
    body {
        font-family: 'Arial', sans-serif;
        background-color: #f7f7f7;
        padding: 20px;
    }

    .form-container {
        max-width: 1000px;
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
        font-size: 1.8rem;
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

    /* Form card styling */
    .form-card {
        background-color: white;
        border-radius: 15px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        padding: 30px;
        transition: transform 0.3s ease-in-out;
    }

    .form-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 10px rgba(0, 0, 0, 0.15);
    }

    /* Form grid layout */
    .form-grid {
        display: grid;
        gap: 30px;
        grid-template-columns: repeat(2, 1fr);
    }

    @media (max-width: 768px) {
        .form-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Form elements */
    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: #333;
    }

    .form-group input[type="text"],
    .form-group input[type="number"],
    .form-group input[type="date"],
    .form-group input[type="url"],
    .form-group textarea {
        width: 100%;
        padding: 12px 15px;
        border: 1px solid #ddd;
        border-radius: 8px;
        font-size: 1rem;
        transition: all 0.3s;
    }

    .form-group textarea {
        min-height: 150px;
        resize: vertical;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        border-color: #00aaff;
        outline: none;
        box-shadow: 0 0 0 2px rgba(0, 170, 255, 0.2);
    }

    .hint-text {
        display: block;
        margin-top: 5px;
        font-size: 0.8rem;
        color: #666;
    }

    /* Image preview */
    .preview-image {
        width: 100%;
        max-height: 200px;
        object-fit: cover;
        border-radius: 8px;
        margin-top: 10px;
        display: none;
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
        padding: 12px 20px;
        border-radius: 8px;
        font-size: 1rem;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-submit {
        background-color: #00aaff;
        color: white;
        border: none;
    }

    .btn-submit:hover {
        background-color: #0077cc;
    }

    .btn-cancel {
        background-color: #6c757d;
        color: white;
        text-decoration: none;
    }

    .btn-cancel:hover {
        background-color: #5a6268;
    }
</style>

<script>
    // Live image preview for URL changes
    document.querySelector('input[name="photo_path"]').addEventListener('input', function(e) {
        const previewContainer = document.querySelector('.image-preview-container');
        const previewImage = document.getElementById('imagePreview');
        
        if (e.target.value) {
            previewContainer.style.display = 'block';
            previewImage.src = e.target.value;
            previewImage.style.display = 'block';
            previewImage.onerror = function() {
                this.style.display = 'none';
            };
        } else {
            previewContainer.style.display = 'none';
        }
    });
</script>