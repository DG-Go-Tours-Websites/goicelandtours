{{--
    Hero quiz: one question per step, steps/options come from the database (editable in admin).
    Tiles advance on click, dropdowns use Next, Back + progress bar, answers kept in Alpine state and
    submitted in ONE request together with the contact details. Without JavaScript the step panels stay
    hidden and the plain contact form below them is shown, so no lead is lost.
    Styling follows the reference: white card, thick light-blue top/bottom border, outlined icon tiles.
--}}
@props(['steps'])
@php
    $uid = 'q'.\Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(5));
    $siteKey = \App\Services\Recaptcha::siteKey();
    $consentCompany = \App\Models\SiteSetting::companyName();
    $keys = $steps->pluck('key')->values();
@endphp
<div class="mx-auto w-full max-w-[780px] border-y-[10px] border-brand-ice bg-white p-5 text-brand-ink shadow-xl sm:p-7 lg:pb-[60px]" id="quiz">
    <h2 class="sr-only">Start Your Adventure</h2>

    <form method="POST" action="{{ route('enquiry.store') }}" novalidate class="relative"
          x-data="enquiryForm({ formName: 'hero_quiz', steps: @js($keys) })" @submit.prevent="submit($event)">
        @csrf
        <input type="hidden" name="form_name" value="hero_quiz">
        @foreach ($keys as $key)
            <input type="hidden" name="answers[{{ $key }}]" :value="answers['{{ $key }}'] ?? ''">
        @endforeach

        {{-- Progress (JS only) --}}
        <div x-cloak x-show="isQuiz && !done && step > 0" class="mb-4">
            <div class="mb-1 flex justify-between text-xs text-brand-ink/80">
                <span x-text="onFinalStep ? 'Last step: your details' : 'Question ' + (step + 1) + ' of ' + steps.length"></span>
                <span x-text="progress + '%'"></span>
            </div>
            <div class="h-2 overflow-hidden rounded bg-brand-tint-2" role="progressbar" aria-label="Quiz progress" :aria-valuenow="progress" aria-valuemin="0" aria-valuemax="100">
                <div class="h-full bg-brand-primary transition-all" :style="'width:' + progress + '%'"></div>
            </div>
        </div>

        {{-- Question panels (hidden until Alpine runs, so no-JS visitors see the plain form) --}}
        @foreach ($steps as $i => $s)
            <fieldset x-cloak x-show="step === {{ $i }} && !done" class="min-w-0">
                <legend class="mb-4 w-full text-center font-system text-[18px] font-bold leading-[27px] text-[#333]">{{ $s->question }}</legend>
                @if ($s->type === 'select')
                    <label for="{{ $uid }}-{{ $s->key }}" class="sr-only">{{ $s->question }}</label>
                    <select id="{{ $uid }}-{{ $s->key }}" x-model="answers['{{ $s->key }}']" class="w-full rounded border border-gray-400 bg-white px-3 py-3">
                        <option value="">Select…</option>
                        @foreach ($s->options as $o)<option value="{{ $o->value }}">{{ $o->label }}</option>@endforeach
                    </select>
                    <button type="button" @click="next()" :disabled="!answers['{{ $s->key }}']"
                            class="mt-3 w-full rounded bg-brand-cta px-5 py-3 font-medium text-white disabled:opacity-50">Next</button>
                @else
                    <div class="grid gap-3 grid-cols-2 {{ $s->options->count() <= 2 ? '' : 'sm:grid-cols-4' }}">
                        @foreach ($s->options as $o)
                            <button type="button" @click="pick('{{ $s->key }}', @js($o->value))"
                                    :class="answers['{{ $s->key }}'] === @js($o->value) ? 'border-brand-primary bg-brand-tint' : 'border-gray-300 bg-white'"
                                    class="flex min-h-[7.5rem] flex-col items-center justify-center gap-2 border px-2 py-3 text-center font-system text-[18px] leading-5 text-[#333] transition hover:border-brand-primary focus-visible:outline-2 focus-visible:outline-brand-primary">
                                @php $picture = 'images/ref/home/quiz-'.\Illuminate\Support\Str::slug($o->value).'.webp'; @endphp
                                @if (is_file(public_path($picture)))
                                    <img src="{{ asset($picture) }}" alt="" width="50" height="50" class="h-[50px] w-[50px]">
                                @elseif ($o->icon)
                                    @if (view()->exists('components.icon') && in_array($o->icon, ['pin','route','users','flower','sun','leaf','snowflake','bus','car','steering','guide','help','shield','badge','coin','calendar','check','clock','group']))
                                        <x-icon :name="$o->icon" class="h-11 w-11 text-brand-navy" />
                                    @else
                                        <span aria-hidden="true" class="text-3xl leading-none">{{ $o->icon }}</span>
                                    @endif
                                @endif
                                <span>{{ $o->label }}</span>
                            </button>
                        @endforeach
                    </div>
                @endif
                <button type="button" x-show="step > 0" @click="back()" class="mt-4 inline-flex items-center gap-1 text-sm font-medium text-brand-primary underline"><x-icon name="arrow-left" class="h-4 w-4" /> Back</button>
            </fieldset>
        @endforeach

        {{-- Final step: contact details. Visible without JS (see .quiz-fields in app.css). --}}
        <div class="quiz-fields space-y-4" :class="{ 'is-visible': onFinalStep }" x-show="!done">
            <button type="button" x-cloak x-show="isQuiz" @click="back()" class="inline-flex items-center gap-1 text-sm font-medium text-brand-primary underline"><x-icon name="arrow-left" class="h-4 w-4" /> Back</button>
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

</div>
