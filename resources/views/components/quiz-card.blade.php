{{--
    Hero quiz, as on the reference: one question per screen, steps/options come from the database (editable in admin).
    There are no Next or Back buttons and no progress bar: clicking a tile or choosing from a dropdown moves on.
    Answers are kept in Alpine state and submitted in ONE request together with the contact details.
    Without JavaScript the question screens stay hidden and the plain contact form is shown, so no lead is lost.
--}}
@props(['steps'])
@php
    $uid = 'q'.\Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(5));
    $siteKey = \App\Services\Recaptcha::siteKey();
    $consentCompany = \App\Models\SiteSetting::companyName();
    $keys = $steps->pluck('key')->values();
@endphp
<div class="mx-auto w-full max-w-[780px] border-y-[10px] border-brand-ice bg-white p-[15px] text-brand-ink shadow-xl" id="quiz">
    <h2 class="sr-only">Start Your Adventure</h2>

    <form method="POST" action="{{ route('enquiry.store') }}" novalidate class="relative"
          x-data="enquiryForm({ formName: 'hero_quiz', steps: @js($keys) })" @submit.prevent="submit($event)">
        @csrf
        <input type="hidden" name="form_name" value="hero_quiz">
        @foreach ($keys as $key)
            <input type="hidden" name="answers[{{ $key }}]" :value="answers['{{ $key }}'] ?? ''">
        @endforeach

        {{-- Question screens (hidden until Alpine runs, so no-JS visitors see the plain form) --}}
        @foreach ($steps as $i => $s)
            <fieldset x-cloak x-show="step === {{ $i }} && !done" class="min-w-0">
                @if ($s->type === 'select')
                    <legend class="mb-[11px] w-full text-left font-system text-[18px] font-bold leading-[27px] text-[#333] sm:text-center">{{ $s->question }}</legend>
                    <label for="{{ $uid }}-{{ $s->key }}" class="sr-only">{{ $s->question }} Press Enter to confirm when using a keyboard.</label>
                    <div class="relative">
                        <select id="{{ $uid }}-{{ $s->key }}" x-model="answers['{{ $s->key }}']"
                                class="h-[50px] w-full appearance-none border border-[#ccc] bg-[#f7f7f7] pl-[11px] pr-12 text-left text-base text-[#666] focus:border-brand-primary focus:outline-2 focus:outline-brand-primary"
                                @pointerdown="keyed = false" @keydown="keyed = true" @keydown.enter.prevent="$el.value && next()"
                                @keydown.tab="if ($el.value && !$event.shiftKey) { $event.preventDefault(); next() }"
                                @change="choose('{{ $s->key }}', $el.value)">
                            <option value="">Please select...</option>
                            @foreach ($s->options as $o)<option value="{{ $o->value }}">{{ $o->label }}</option>@endforeach
                        </select>
                        <x-icon name="chevron-down" class="pointer-events-none absolute right-2 top-1/2 h-8 w-8 -translate-y-1/2 text-[#666] [stroke-width:3.5]" />
                    </div>
                @else
                    <legend class="mb-[25px] w-full text-center font-system text-[18px] font-bold leading-[27px] text-[#333]">{{ $s->question }}</legend>
                    <div class="flex flex-wrap justify-center gap-2.5 px-2.5 pb-[15px] sm:px-[15px]">
                        @foreach ($s->options as $o)
                            <button type="button" @click="pick('{{ $s->key }}', @js($o->value))"
                                    :class="answers['{{ $s->key }}'] === @js($o->value) ? 'border-[#e8650a]' : 'border-[#ccc]'"
                                    class="flex min-h-[130px] w-[calc(50%-5px)] flex-col items-center border bg-white px-2 pb-3 pt-[15px] text-center font-system text-[18px] leading-5 text-[#333] transition hover:border-[#e8650a] focus-visible:outline-2 focus-visible:outline-brand-primary sm:min-h-[122px] sm:w-[172px]">
                                @php $picture = 'images/ref/home/quiz-'.\Illuminate\Support\Str::slug($o->value).'.webp'; @endphp
                                @if (is_file(public_path($picture)))
                                    <img src="{{ asset($picture) }}" alt="" width="50" height="50" class="mb-1 h-[50px] w-[50px] object-contain">
                                @elseif ($o->icon)
                                    {{-- Answers added in admin: an icon name or an emoji --}}
                                    @if (in_array($o->icon, ['pin','route','users','flower','sun','leaf','snowflake','bus','car','steering','guide','help','shield','badge','coin','calendar','check','clock','group']))
                                        <x-icon :name="$o->icon" class="mb-1 h-[50px] w-[50px] text-brand-navy" />
                                    @else
                                        <span aria-hidden="true" class="mb-1 text-3xl leading-[50px]">{{ $o->icon }}</span>
                                    @endif
                                @endif
                                <span>{{ $o->label }}</span>
                            </button>
                        @endforeach
                    </div>
                @endif
            </fieldset>
        @endforeach

        {{-- Final step: contact details only, as on the reference. Visible without JS (see .quiz-fields in app.css). --}}
        <div class="quiz-fields quiz-quote" :class="{ 'is-visible': onFinalStep }" x-show="!done">
            @include('partials.quiz-contact-fields', ['uid' => $uid, 'dynamic' => false, 'siteKey' => $siteKey, 'consentCompany' => $consentCompany])
        </div>

        <div x-show="done" x-cloak class="rounded bg-green-50 p-4 text-green-900" role="status">
            <strong>Thank you!</strong> Your enquiry has been sent. Taking you to the confirmation page…
        </div>
    </form>

</div>
