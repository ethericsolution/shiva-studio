<footer class="bg-dark py-8 text-[#d8c4c5] sm:py-[35px]">
    <div class="mx-auto flex w-[min(1120px,92%)] flex-col items-start justify-between gap-5 sm:flex-row sm:items-center">
        <a href="{{ url('/') }}" class="shrink-0" aria-label="Shiva Studio home">
            <img src="{{ asset('logo.jpeg') }}" alt="Shiva Studio logo" class="h-12 w-auto sm:h-14">
        </a>
        <p class="text-[0.85rem]">© {{ now()->year }} Shiva Studio. All rights reserved.</p>
        <div class="flex flex-wrap items-center gap-x-4 gap-y-2 text-[0.85rem]">
            <a href="https://www.instagram.com/studio_.shiva" target="_blank" rel="noopener noreferrer" class="py-1 hover:text-pink">Instagram</a>
            <a href="tel:+525522194660" class="py-1 hover:text-pink">+52 55 2219 4660</a>
        </div>
    </div>
</footer>
