<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create User</title>
</head>
<body>

@if(session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

<form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div>
        <label for="name">Name:</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required>
        @error('name')
        <div class="error" style="color: red;">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="name">City:</label>
        <input type="text" id="city" name="city" value="{{ old('city') }}" required>
        @error('city')
        <div class="error" style="color: red;">{{ $message }}</div>
        @enderror
    </div>

    <div>
        <label for="image">Image:</label>
        <input type="file" id="image" name="image" accept="image/*" required>
        @error('image')
        <div class="error" style="color: red;">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit">Submit</button>
</form>

</body>
</html>
