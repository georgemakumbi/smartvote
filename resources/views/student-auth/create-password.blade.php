<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <title>Create Password</title>
</head>

<body>

    <h2>Create Your Password</h2>

    <p>
        Your email has been verified.
        Create a secure password to complete registration.
    </p>

    @if($errors->any())
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    @endif

    <form method="POST"
          action="{{ route('student.register.complete') }}">

        @csrf

        <label>Password</label>

        <input
            type="password"
            name="password"
            required
        >

        <br><br>

        <label>Confirm Password</label>

        <input
            type="password"
            name="password_confirmation"
            required
        >

        <br><br>

        <button type="submit">
            Create Account
        </button>

    </form>

</body>
</html>