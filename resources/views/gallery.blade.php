<!DOCTYPE html>
<html>
<head>
    <title>Fancy Image Gallery</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f5e6d3; /* soft sandle background */
        }

        h2 {
            color: #5c4033; /* warm brown title */
            font-weight: bold;
            text-shadow: 1px 1px 1px #ccc;
        }

        .upload-form {
            background: #fff8f1;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .gallery-img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 12px;
            transition: transform 0.4s ease, box-shadow 0.4s ease;
        }

        .gallery-img:hover {
            transform: scale(1.08);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.25);
            cursor: pointer;
        }

        .delete-btn {
            position: absolute;
            top: -4px;
            right: 3px;
            z-index: 2;
            background: rgba(255, 0, 0, 0.8);
            color: white;
            border: none;
            padding: 4px 8px;
            border-radius: 50%;
            font-weight: bold;
            box-shadow: 0 2px 5px rgba(0,0,0,0.3);
        }

        .delete-btn:hover {
            background: red;
        }

        .modal-content {
            border-radius: 20px;
            box-shadow: 0 0 30px rgba(0,0,0,0.6);
            animation: fadeIn 0.5s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
    </style>
</head>
<body>

<div class="container mt-5">
    <h2 class="text-center mb-4">📸 Fancy Image Gallery</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <!-- Upload Form -->
    <div class="upload-form mb-4">
        <form action="{{ route('upload') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="input-group">
                <input type="file" name="images[]" multiple class="form-control" required>
                <button class="btn btn-warning fw-bold text-dark">Upload</button>
            </div>
        </form>
    </div>

    <!-- Gallery -->
    <div class="row g-4">
        @foreach($images as $img)
            <div class="col-sm-6 col-md-4 col-lg-3 position-relative">
                <!-- Delete Button -->
                <form action="{{ route('image.delete', $img->id) }}" method="POST" onsubmit="return confirm('Delete this image?');" class="">
                    @csrf
                    @method('DELETE')
                    <button class="delete-btn">&times;</button>
                </form>

                <!-- Image with Modal Trigger -->
                <img src="{{ asset('uploads/'.$img->filename) }}"
                     class="gallery-img"
                     data-bs-toggle="modal"
                     data-bs-target="#imageModal"
                     onclick="showImage('{{ asset('uploads/'.$img->filename) }}')">
            </div>
        @endforeach
    </div>
</div>

<!-- Image Preview Modal -->
<div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content bg-dark text-white">
            <div class="modal-header">
                <h5 class="modal-title">Image Preview</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body text-center">
                <img id="modalImage" src="" class="img-fluid rounded" style="max-height: 80vh;">
            </div>
        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function showImage(src) {
        document.getElementById('modalImage').src = src;
    }
</script>

</body>
</html>
