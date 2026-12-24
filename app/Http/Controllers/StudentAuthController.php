<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <title>Student Login</title>
</head>

<body>

    <h1>Kyambogo University</h1>

    <h2>Online Voting System</h2>

    <h3>Student Login</h3>

    @if(session('status'))
        <p>{{ session('status') }}</p>
    @endif

    @if($errors->any())
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    @endif

    <form method="POST"
          action="{{ route('student.login.submit') }}">

        @csrf

        <label>Student Registration Number</label>

        <input
            type="text"
            name="student_number"
            value="{{ old('student_number') }}"
            required
        >

        <br><br>

        <label>Password</label>

        <input
            type="password"
            name="password"
            required
        >

        <br><br>

        <label>
            <input
                type="checkbox"
                name="remember"
                value="1"
            >

            Remember me
        </label>

        <br><br>

        <button type="submit">
            Login
        </button>

    </form>

    <p>
        Don't have an account?

        <a href="{{ route('student.register') }}">
            Register here
        </a>
    </p>

</body>
</html>