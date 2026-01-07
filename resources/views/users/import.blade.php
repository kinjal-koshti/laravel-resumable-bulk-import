<!DOCTYPE html>
<html>
<head>
    <title>User CSV Import</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body>

<h2>User CSV Import</h2>

<form method="POST" action="{{ route('users.import') }}" enctype="multipart/form-data">
    @csrf
    <input type="file" name="csv" required>
    <button type="submit">Upload CSV</button>
</form>


</body>
</html>
