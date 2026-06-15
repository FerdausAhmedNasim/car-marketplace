{{-- resources/views/layouts/admin.blade.php --}}
{{-- Admin এর জন্য আলাদা layout — public navbar/footer নেই --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin — {{ config('app.name', 'CarHubBD') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    {{ $slot }}
</body>
</html>
