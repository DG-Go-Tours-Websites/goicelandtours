<?php

namespace App\Http\Requests;

use App\Models\QuizStep;
use App\Services\Recaptcha;
use App\Support\Phone;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class EnquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'form_name' => ['required', 'in:hero_quiz,header_modal,package_quote,ask_question,contact'],
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'country_code' => ['required', 'regex:/^\+\d{1,4}$/'],
            'phone' => ['required', 'string', 'max:30'],
            'preferred_date' => ['nullable', 'string', 'max:60'],
            'second_quote' => ['nullable', 'string', 'max:60'],
            'special_request' => ['nullable', 'string', 'max:2000'],
            'time_of_year' => ['nullable', 'string', 'max:40'],
            'group_size' => ['nullable', 'string', 'max:20'],
            'nights' => ['nullable', 'string', 'max:20'],
            'package_id' => ['nullable', 'integer', 'exists:packages,id'],
            'answers' => ['nullable', 'array'],
            'answers.*' => ['nullable', 'string', 'max:120'],
            // "accepted" fails for missing, false, "0", "off", etc.: the box must really be ticked.
            'consent' => ['accepted'],
            'g-recaptcha-response' => ['required', 'string'],
            'website' => ['max:0'], // honeypot: humans leave it empty
        ];
    }

    public function messages(): array
    {
        return [
            'consent.accepted' => 'Please tick the box to agree before sending your enquiry.',
            'g-recaptcha-response.required' => "Please tick \"I'm not a robot\".",
            'website.max' => 'Submission rejected.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $v) {
            if ($v->errors()->isNotEmpty()) {
                return;
            }
            if (! Phone::toE164($this->input('country_code'), $this->input('phone'))) {
                $v->errors()->add('phone', 'Please enter a valid phone number.');
            }
            if (! Recaptcha::verify($this->input('g-recaptcha-response'), $this->ip())) {
                $v->errors()->add('g-recaptcha-response', "Verification failed. Please tick \"I'm not a robot\" and try again.");
            }
        });
    }

    /** Quiz answers limited to known, active steps, keyed by step key. */
    public function cleanAnswers(): array
    {
        $allowed = QuizStep::active()->pluck('question', 'key');
        $clean = [];
        foreach ((array) $this->input('answers', []) as $key => $value) {
            if ($allowed->has($key) && $value !== null && $value !== '') {
                $clean[$key] = ['question' => $allowed[$key], 'answer' => strip_tags($value)];
            }
        }

        return $clean;
    }
}
