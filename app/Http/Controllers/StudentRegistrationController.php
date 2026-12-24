<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\StudentRegistry;
use App\Models\OtpVerification;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

class StudentRegistrationController extends Controller
{
    // Display registration page
    public function showStart()
    {
        return view('student-auth.register');
    }

    // Generate and send OTP
    public function sendOtp(Request $request)
    {
        $validated = $request->validate([
            'student_number' => [
                'required',
                'string',
                'max:50'
            ],
        ]);

        // Find eligible student in official registry
        $student = StudentRegistry::where(
            'student_number',
            $validated['student_number']
        )
        ->where('is_eligible', true)
        ->first();

        // Prevent duplicate accounts
        if (
            !$student ||
            User::where(
                'student_number',
                $student->student_number
            )->exists()
        ) {
            return back()->with(
                'status',
                'If your details match the approved register, registration instructions will be sent to your official email.'
            );
        }

        // Generate six-digit OTP
        $otp = (string) random_int(100000, 999999);

        // Store hashed OTP
        OtpVerification::updateOrCreate(

            [
                'student_registry_id' => $student->id
            ],

            [
                'code_hash' => Hash::make($otp),

                'attempts' => 0,

                'expires_at' => now()->addMinutes(5),
            ]
        );

        // Send OTP to official university email
        Mail::raw(
            "Your Kyambogo University Online Voting System verification code is: {$otp}. This code expires in 5 minutes. Do not share it with anyone.",
            function ($message) use ($student) {

                $message
                    ->to($student->official_email)
                    ->subject('Voting System Account Verification');
            }
        );

        // Store temporary registration details in session
        $request->session()->put(
            'registration.student_registry_id',
            $student->id
        );

        return redirect()
            ->route('student.register.verify')
            ->with(
                'status',
                'A verification code has been sent to your official email.'
            );
    }

    // Display OTP verification page
    public function showVerify(Request $request)
    {
        if (!$request->session()->has(
            'registration.student_registry_id'
        )) {
            return redirect()->route('student.register');
        }

        return view('student-auth.verify-otp');
    }

    // Verify OTP
    public function verifyOtp(Request $request)
    {
        $validated = $request->validate([
            'code' => [
                'required',
                'digits:6'
            ],
        ]);

        $studentId = $request->session()->get(
            'registration.student_registry_id'
        );

        if (!$studentId) {
            return redirect()->route('student.register');
        }

        $otp = OtpVerification::where(
            'student_registry_id',
            $studentId
        )->first();

        if (
            !$otp ||
            $otp->expires_at->isPast() ||
            $otp->attempts >= 5
        ) {
            return back()->withErrors([
                'code' => 'The code has expired or exceeded the allowed attempts. Request a new code.'
            ]);
        }

        // Count every verification attempt
        $otp->increment('attempts');

        $otp->refresh();

        // Compare submitted OTP with stored hash
        if (!Hash::check($validated['code'], $otp->code_hash)) {

            return back()->withErrors([
                'code' => 'Incorrect verification code.'
            ]);
        }

        // OTP has been used. Remove it.
        $otp->delete();

        $request->session()->forget(
            'registration.student_registry_id'
        );

        // Remember that this registration session was verified
        $request->session()->put([
            'registration.verified_registry_id' => $studentId,
            'registration.verified_at' => now()->timestamp,
        ]);

        return redirect()->route('student.register.password');
    }

    // Display password creation page
    public function showPassword(Request $request)
    {
        if (!$this->hasFreshVerification($request)) {

            $request->session()->forget('registration');

            return redirect()->route('student.register');
        }

        return view('student-auth.create-password');
    }

    // Complete student registration
    public function completeRegistration(Request $request)
    {
        if (!$this->hasFreshVerification($request)) {

            $request->session()->forget('registration');

            return redirect()->route('student.register');
        }

        $validated = $request->validate([

            'password' => [
                'required',
                'confirmed',
                Password::min(12)
                    ->mixedCase()
                    ->numbers()
                    ->symbols(),
            ],

        ]);

        $studentId = $request->session()->get(
            'registration.verified_registry_id'
        );

        // Use a transaction to protect account creation
        $user = DB::transaction(function () use (
            $studentId,
            $validated
        ) {

            $student = StudentRegistry::whereKey($studentId)
                ->lockForUpdate()
                ->first();

            if (!$student || !$student->is_eligible) {
                throw ValidationException::withMessages([
                    'password' => 'Your student registration is not eligible.'
                ]);
            }

            if (User::where(
                'student_number',
                $student->student_number
            )->exists()) {
                throw ValidationException::withMessages([
                    'password' => 'An account already exists for this registration number.'
                ]);
            }

            $user = new User();

            $user->name = $student->full_name;

            $user->email = $student->official_email;

            $user->student_number = $student->student_number;

            $user->password = Hash::make(
                $validated['password']
            );

            $user->role = 'student';

            $user->is_eligible = true;

            $user->student_verified_at = now();

            $user->email_verified_at = now();

            $user->save();

            return $user;
        });

        // Remove temporary registration information
        $request->session()->forget('registration');

        return redirect()
            ->route('student.login')
            ->with(
                'status',
                'Your account has been created successfully. You can now log in.'
            );
    }

    // Check whether OTP verification is still valid
    private function hasFreshVerification(Request $request): bool
    {
        $studentId = $request->session()->get(
            'registration.verified_registry_id'
        );

        $verifiedAt = $request->session()->get(
            'registration.verified_at'
        );

        if (!$studentId || !$verifiedAt) {
            return false;
        }

        $age = now()->timestamp - (int) $verifiedAt;

        return $age >= 0 && $age <= 600;
    }
}