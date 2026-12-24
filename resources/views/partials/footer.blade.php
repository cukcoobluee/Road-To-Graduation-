<footer class="w-full bg-surface-container-low mt-space-xl">
    <div class="max-w-[1440px] mx-auto px-gutter md:px-margin pt-space-lg pb-space-lg">
        <div class="flex flex-col md:flex-row items-center justify-between gap-space-md">

            <div class="flex flex-col gap-1 text-center md:text-left">
                <span class="font-headline-sm text-headline-sm text-primary tracking-tight">Road To Graduation</span>
                <span class="font-body-sm text-body-sm text-on-surface-variant italic">“A journey to a greater tomorrow.”</span>
            </div>

            <nav class="flex items-center gap-space-md font-label-lg text-label-lg text-on-surface-variant" aria-label="Navigasi footer">
                <a class="hover:text-primary transition-colors" href="{{ route('home') }}">Beranda</a>
                <a class="hover:text-primary transition-colors" href="{{ route('card.collection') }}">Card Collection</a>
                <a class="hover:text-primary transition-colors" href="{{ route('about') }}">Tentang</a>
            </nav>

        </div>

        <p class="mt-space-md pt-space-sm border-t border-outline-variant/40 text-center font-body-sm text-body-sm text-on-surface-variant">
            © {{ date('Y') }} Road To Graduation. All rights reserved.
        </p>
    </div>
</footer>
