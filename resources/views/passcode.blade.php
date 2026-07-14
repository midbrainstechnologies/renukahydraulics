

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enter Passcode - Renuka Hydraulics</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="d-flex justify-content-center align-items-center vh-100 bg-light">
    <div class="card shadow p-4" style="width: 22rem;">
        <h3 class="text-center mb-3">Enter Passcode</h3>
        <p class="text-center text-muted" style="font-size: small">Some pages are locked and need a passcode to get full access. Please contact the owner.</p>
        
        @if(session('error'))
            <div class="alert alert-danger text-center">{{ session('error') }}</div>
        @endif

        <form action="{{ url('/passcode-verify') }}" method="POST">
            @csrf
            <div class="mb-3">
                <input type="password" name="passcode" class="form-control" placeholder="Enter Passcode" required>
            </div>
            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-primary">Submit</button>
                <a href="dashboard" class="btn btn-danger">Cancel</a>
            </div>
        </form>
    </div>
</body>
</html>
