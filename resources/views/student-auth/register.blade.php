<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Registration</title>
</head>

<body>

    <h1>Kyambogo University</h1>

    <h2>Online Voting System</h2>

    <h3>Create Student Account</h3>

    @if(session('status'))
        <p>{{ session('status') }}</p>
    @endif

    @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST"
          action="{{ route('student.register.send-otp') }}">

        @csrf

        <label>Student Registration Number</label>

        <input
            type="text"
            name="student_number"
            value="{{ old('student_number') }}"
            placeholder="Enter your registration number"
            required
        >

        <button type="submit">
            Send Verification Code
        </button>

    </form>

    <p>
        Already have an account?

        <a href="{{ route('student.login') }}">
            Login here
        </a>
    </p>

</body>
</html>