
# Laravel Secure File Upload

A reusable implementation for handling file uploads securely in Laravel applications.

File uploads can introduce security risks when applications trust user-provided filenames, extensions, or file types. This project demonstrates a safer approach using Laravel's validation and filesystem features.

## Features

- File size validation
- MIME type validation
- Extension validation
- Randomized filenames
- Private file storage
- Reusable Form Request validation
- Safe file download response
- Clear validation error messages

## Requirements

- PHP 8.2+
- Laravel 11+

## Installation

Copy the request class into:

```text
app/Http/Requests/UploadFileRequest.php
```

Copy the controller into:

```text
app/Http/Controllers/UploadFileController.php
```

## Configure Storage

Use a private filesystem disk for uploaded files.

In `config/filesystems.php`, configure a private disk:

```php
'private_uploads' => [
    'driver' => 'local',
    'root' => storage_path('app/private/uploads'),
    'throw' => false,
],
```

Do not expose this directory directly through the public web server.

## Configure Routes

Add the upload route to `routes/web.php` or your API routes.

```php
use App\Http\Controllers\UploadFileController;
use Illuminate\Support\Facades\Route;

Route::post('/upload', [UploadFileController::class, 'store'])
    ->middleware('auth');
```

For API applications, use the appropriate authentication middleware.

## Upload Form

Example HTML form:

```html
<form
    method="POST"
    action="/upload"
    enctype="multipart/form-data"
>
    <input type="hidden" name="_token" value="{{ csrf_token() }}">

    <input type="file" name="file" required>

    <button type="submit">Upload</button>
</form>
```

## Validation Rules

The request validates:

- Allowed file types
- Allowed extensions
- Maximum file size
- Required file input

Example allowed types:

```text
pdf
jpg
jpeg
png
```

Adjust these rules according to the application's requirements.

## Storage Behavior

Uploaded files are stored on the private disk.

Laravel generates a randomized filename instead of using the original filename.

This helps prevent filename collisions and reduces the risk of path manipulation through user-provided names.

## Downloading Files

Use an authenticated controller action to retrieve private files.

```php
return Storage::disk('private_uploads')
    ->download($path);
```

Before downloading, verify that the authenticated user is authorized to access the requested file.

Never accept an arbitrary filesystem path from the request.

## Security Notes

- Never trust the original filename.
- Validate both file content and extension.
- Keep executable files out of upload directories.
- Store sensitive files outside the public directory.
- Apply authorization before downloading files.
- Use HTTPS for file uploads.
- Consider malware scanning for high-risk applications.
- Set upload limits in PHP and the web server as well.

## Testing

Run the Laravel test suite:

```bash
php artisan test
```

Test both valid and invalid uploads, including oversized files and unsupported extensions.

## License

MIT
