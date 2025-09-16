<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;


class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'role'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'otp',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'otp_expires_at' => 'datetime',
            'password' => 'hashed',

        ];
    }

    public function sessions()
    {
        return $this->hasMany(Session::class, 'user_id');
    }

    //OTP
    public function generateOtp(int $minutes = 10): string
    {
        $otp = (string) random_int(100000, 999999);
        $this->otp = Hash::make($otp);
        $this->otp_expires_at = Carbon::now()->addMinutes($minutes);
        $this->save();

        return $otp;
    }

    public function verifyOtp(string $inputOtp): bool
    {
        if (!$this->otp || !$this->otp_expires_at) {
            return false;
        }

        if (Carbon::now()->gt($this->otp_expires_at)) {
            return false;
        }

        if (!Hash::check($inputOtp, $this->otp)) {
            return false;
        }


        $this->otp = null;
        $this->otp_expires_at = null;
        $this->email_verified_at = Carbon::now();
        $this->save();

        return true;
    }
}
