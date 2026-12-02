{{--
    Hero quiz: one question per step, steps/options come from the database (editable in admin).
    Tiles advance on click, dropdowns use Next, Back + progress bar, answers kept in Alpine state and
    submitted in ONE request together with the contact details. Without JavaScript the step panels stay
    hidden and the plain contact form below them is shown, so no lead is lost.
--}}
@props(['steps'])
@php
    $uid = 'q'.\Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(5));
    $siteKey = \App\Services\Recaptcha::siteKey();
    $consentCompany = \App\Models\SiteSetting::companyName();
    $keys = $steps->pluck('key')->values();
@endphp
<div class="rounded-xl border-4 border-brand-accent bg-white p-5 text-brand-ink shadow-xl sm:p-6" id="quiz">
    <h2 class="text-center text-xl font-bold uppercase tracking-wide text-brand-navy">Start Your Adventure</h2>

    <form method="POST" action="{{ route('enquiry.store') }}" novalidate class="relative mt-4"
          x-data="enquiryForm({ formName: 'hero_quiz', steps: @js($keys) })" @submit.prevent="submit($event)">
        @csrf
        <input type="hidden" name="form_name" value="hero_quiz">
        @foreach ($keys as $key)
            <input type="hidden" name="answers[{{ $key }}]" :value="answers['{{ $key }}'] ?? ''">
        @endforeach

        {{-- Progress (JS only) --}}
        <div x-cloak x-show="isQuiz && !done" class="mb-4">
            <div class="mb-1 flex justify-between text-xs text-brand-ink/70">
                <span x-text="onFinalStep ? 'Last step: your details' : 'Question ' + (step + 1) + ' of ' + steps.length"></span>
                <span x-text="progress + '%'"></span>
            </div>
            <div class="h-2 overflow-hidden rounded bg-brand-tint-2" role="progressbar" aria-label="Quiz progress" :aria-valuenow="progress" aria-valuemin="0" aria-valuemax="100">
                <div class="h-full bg-brand-cta transition-all" :style="'width:' + progress + '%'"></div>
            </div>
        </div>

        {{-- Question panels (hidden until Alpine runs, so no-JS visitors see the plain form) --}}
        @foreach ($steps as $i => $s)
            <fieldset x-cloak x-show="step === {{ $i }} && !done" class="min-w-0">
                <legend class="mb-3 text-center text-lg font-semibold text-brand-navy">{{ $s->question }}</legend>
                @if ($s->type === 'select')
                    <label for="{{ $uid }}-{{ $s->key }}" class="sr-only">{{ $s->question }}</label>
                    <select id="{{ $uid }}-{{ $s->key }}" x-model="answers['{{ $s->key }}']" class="w-full rounded border border-gray-400 bg-white px-3 py-3">
                        <option value="">Select…</option>
                        @foreach ($s->options as $o)<option value="{{ $o->value }}">{{ $o->label }}</option>@endforeach
                    </select>
                    <button type="button" @click="next()" :disabled="!answers['{{ $s->key }}']"
                            class="mt-3 w-full rounded bg-brand-cta px-5 py-3 font-medium text-white disabled:opacity-50">Next</button>
                @else
                    <div class="grid gap-2 {{ $s->options->count() <= 2 ? 'grid-cols-2' : 'sm:grid-cols-2' }}">
                        @foreach ($s->options as $o)
                            <button type="button" @click="pick('{{ $s->key }}', @js($o->value))"
                                    :class="answers['{{ $s->key }}'] === @js($o->value) ? 'border-brand-accent bg-orange-50' : 'border-gray-300'"
                                    class="rounded-lg border-2 px-3 py-3 text-sm font-medium text-brand-navy hover:border-brand-accent focus-visible:outline-2 focus-visible:outline-brand-primary">
                                @if ($o->icon)<span aria-hidden="true" class="mr-1">{{ $o->icon }}</span>@endif{{ $o->label }}
                            </button>
                        @endforeach
                    </div>
                @endif
                <button type="button" x-show="step > 0" @click="back()" class="mt-3 text-sm font-medium text-brand-primary underline">&larr; Back</button>
            </fieldset>
        @endforeach

        {{-- Final step: contact details. Visible without JS (see .quiz-fields in app.css). --}}
        <div class="quiz-fields space-y-4" :class="{ 'is-visible': onFinalStep }" x-show="!done">
            <button type="button" x-cloak x-show="isQuiz" @click="back()" class="text-sm font-medium text-brand-primary underline">&larr; Back</button>
            <div x-cloak x-show="isQuiz && Object.keys(answers).length" class="rounded bg-brand-tint p-3 text-xs">
                <p class="mb-1 font-semibold text-brand-navy">Your answers</p>
                <ul class="space-y-0.5">
                    @foreach ($steps as $s)
                        <li x-show="answers['{{ $s->key }}']" x-cloak>{{ $s->question }} <strong x-text="answers['{{ $s->key }}']"></strong></li>
                    @endforeach
                </ul>
            </div>
            @include('partials.enquiry-fields', ['uid' => $uid, 'extras' => false, 'dynamic' => false, 'siteKey' => $siteKey, 'consentCompany' => $consentCompany])
        </div>

        <div x-show="done" x-cloak class="rounded bg-green-50 p-4 text-green-900" role="status">
            <strong>Thank you!</strong> Your enquiry has been sent. Taking you to the confirmation page…
        </div>
    </form>

    <p class="mt-4 flex items-center justify-center gap-1 text-xs text-brand-ink/70">
        <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
        Takes less than 30 seconds
    </p>
</div>
