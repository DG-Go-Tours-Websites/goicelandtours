{{-- Inner pages only, as on the reference: phone and email on the left, quick links on the right. --}}
<div class="hidden bg-brand-navy text-white md:block">
    <div class="mx-auto flex max-w-site flex-wrap items-center justify-between gap-x-6 gap-y-1 px-4 py-2.5 lg:px-[60px] lg:py-3">
        <div class="flex flex-wrap items-center gap-x-8 gap-y-1 text-[14px] leading-[26px] lg:text-[17px]">
            <a href="tel:{{ $site['phone_href'] }}" class="inline-flex items-center gap-2.5 hover:underline"><x-icon name="phone" class="h-5 w-5" />{{ $site['phone'] }}</a>
            <a href="mailto:{{ $site['email'] }}" class="inline-flex items-center gap-2.5 hover:underline"><x-icon name="mail" class="h-5 w-5" />{{ $site['email'] }}</a>
        </div>
        <nav class="hidden items-center gap-4 text-[16px] font-light uppercase leading-5 sm:flex" aria-label="Quick">
            <a href="{{ route('blog.index') }}" class="hover:underline">Blogs</a><span aria-hidden="true">|</span>
            <a href="{{ route('pages.show', 'faqs') }}" class="hover:underline">FAQs</a><span aria-hidden="true">|</span>
            <a href="{{ route('pages.show', 'contact-us') }}" class="hover:underline">Contact Us</a>
        </nav>
    </div>
</div>
