<!DOCTYPE html>
<html>

<head>
    <title>Student Dashboard</title>
</head>

<body>

    <h1>Welcome to Kyambogo Online Voting System</h1>

    <h2>
        Hello, {{ auth()->user()->name }}
    </h2>

    <p>
        Registration Number:

        {{ auth()->user()->student_number }}
    </p>

    <p>
        Your account has been verified successfully.
    </p>

    <form method="POST"
          action="{{ route('student.logout') }}">

        @csrf

        <button type="submit">
            Logout
        </button>

    </form>

</body>

</html>