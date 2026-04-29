<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create product draft</title>
</head>
<body>
    @if (session('status'))
        <p>{{ session('status') }}</p>
    @endif

    <form method="POST" action="{{ route('demo.products.store') }}">
        @csrf

        <label>
            Name
            <input name="name" value="{{ old('name') }}">
        </label>
        @error('name')
            <p>{{ $message }}</p>
        @enderror

        <label>
            SKU
            <input name="sku" value="{{ old('sku') }}">
        </label>
        @error('sku')
            <p>{{ $message }}</p>
        @enderror

        <button type="submit">Save draft</button>
    </form>
</body>
</html>
