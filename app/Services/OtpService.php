<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;

use App\Models\Otp;
use Carbon\Carbon;
use App\Mail\OtpMail; 

class OtpService
{
    /**
     * Generate a new OTP for the given email.
     */
    public function generateOtp(string $email): string
    {
        // Delete any existing OTPs for this email to keep it clean
        Otp::where('email', $email)->delete();

        $otpCode = rand(100000, 999999);
        // Using string format to ensure leading zeros if any (though rand range prevents it here)
        $otpCode = str_pad($otpCode, 6, '0', STR_PAD_LEFT);

        Otp::create([
            'email' => $email,
            'otp' => $otpCode,
            'expires_at' => Carbon::now()->addMinutes(10), // OTP valid for 10 minutes
        ]);

        return $otpCode;
    }

    /**
     * Verify the OTP for the given email.
     */
    public function verifyOtp(string $email, string $otpCode): bool
    {
        $otpRecord = Otp::where('email', $email)
            ->where('otp', $otpCode)
            ->first();

        if (! $otpRecord) {
            return false;
        }

        if (Carbon::now()->greaterThan($otpRecord->expires_at)) {
            $otpRecord->delete(); // Cleanup expired

            return false;
        }

        return true;
    }

    /**
     * Delete the OTP record after successful usage.
     */
    public function deleteOtp(string $email, string $otpCode): void
    {
        Otp::where('email', $email)->where('otp', $otpCode)->delete();
    }

    public function sendOtp($email, $otp)
    {
        Mail::to($email)->send(new OtpMail($otp));
    }
}
