<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Http;

class ReCaptcha implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
 public function validate(string $attribute, mixed $value, Closure $fail): void
    {
       
        // Send POST request to Google's reCAPTCHA verification endpoint
        $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
            'secret'   => config('services.recaptcha.secret_key'),
            'response' => $value, // No need to fetch from request again
            'remoteip' => request()->ip(),
        ])->json();
    
        if (!($response['success'] ?? false)) {
            $fail('The recaptcha is invalid.');
        }
       

        // Optional: Uncomment to debug
        // dd($response);
    }
  

}