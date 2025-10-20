<!DOCTYPE html>
<html>

<head>
    <title>Storage Up Example</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f5f5f5;
            color: #333;
        }

        h1 {
            color: #2c3e50;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .section {
            margin-bottom: 30px;
            padding: 20px;
            background-color: #f9f9f9;
            border-radius: 5px;
        }

        .upload-form {
            display: flex;
            flex-direction: column;
        }

        .input-group {
            margin-bottom: 15px;
        }

        .input-file {
            margin-bottom: 10px;
            padding: 10px;
        }

        .btn {
            padding: 10px 15px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background-color: #3498db;
            color: white;
        }

        .btn-primary:hover {
            background-color: #2980b9;
        }

        .btn-danger {
            background-color: #e74c3c;
            color: white;
        }

        .btn-danger:hover {
            background-color: #c0392b;
        }

        .files-list {
            list-style: none;
            padding: 0;
        }

        .file-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 15px;
            border-bottom: 1px solid #eee;
            background-color: white;
            margin-bottom: 5px;
        }

        .file-info {
            display: flex;
            align-items: center;
            flex: 1;
        }

        .file-name {
            font-weight: bold;
            margin-right: 10px;
        }

        .file-size {
            color: #7f8c8d;
            font-size: 0.9em;
        }

        .file-actions {
            display: flex;
            align-items: center;
        }

        .alert {
            padding: 10px 15px;
            margin-bottom: 15px;
            border-radius: 4px;
        }

        .alert-success {
            background-color: #dff0d8;
            color: #3c763d;
            border: 1px solid #d6e9c6;
        }

        .alert-error {
            background-color: #f2dede;
            color: #a94442;
            border: 1px solid #ebccd1;
        }

        .alert-warning {
            background-color: #fcf8e3;
            color: #8a6d3b;
            border: 1px solid #faebcc;
        }
    </style>
</head>

<body>
    <div class="container">
        <h1>Storage Up Example</h1>
        <p>Storage Up Example is an application for managing file storage.</p>
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                {{ session('error') }}
            </div>
        @endif

        @if (session('warning'))
            <div class="alert alert-warning">
                {{ session('warning') }}
            </div>
        @endif

        <!-- Upload Files Form -->
        <div class="section">
            <h2>Upload Files</h2>
            <form class="upload-form" action="/test-upload" method="POST" enctype="multipart/form-data">
                @csrf <!-- CSRF token placeholder -->
                <div class="input-group">
                    <input type="file" name="file" id="file-upload" class="input-file" multiple>
                </div>
                <div class="input-group">
                    <button type="submit" class="btn btn-primary">Upload</button>
                </div>
            </form>
        </div>

        <!-- List Uploaded Files -->
        <div class="section">
            <h2>Uploaded Files</h2>
            <ul class="files-list">
                <!-- Example of file items (static) -->
                @foreach ($files as $file)
                    <li class="file-item">
                        <div class="file-info">
                            <div class="file-name">{{ $file->original_name }}</div>
                            <div class="file-size">{{ $file->size }}</div>
                        </div>
                        <div class="file-actions">
                            <form action="/test-delete/{{ $file->id }}" method="POST" style="display: inline;">
                                @method('DELETE')
                                @csrf <!-- CSRF token placeholder -->
                                <button type="submit"
                                    onclick="return confirm('Are you sure you want to delete this file?')"
                                    class="btn btn-danger">Delete</button>
                            </form>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</body>

</html>
