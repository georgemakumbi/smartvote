<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <title>Verify OTP</title>
</head>

<body>

    <h2>Email Verification</h2>

    <p>
        Enter the six-digit verification code
        sent to your official student email.
    </p>

    @if(session('status'))
        <p>{{ session('status') }}</p>
    @endif

    @if($errors->any())
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    @endif

    <form method="POST"
          action="{{ route('student.register.verify.submit') }}">

        @csrf

        <label>Verification Code</label>

        <input
            type="text"
            name="code"
            inputmode="numeric"
            maxlength="6"
            pattern="[0-9]{6}"
            required
        >

        <button type="submit">
            Verify Code
        </button>

    </form>

</body>
</html>