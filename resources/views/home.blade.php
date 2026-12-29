<x-layouts.app title="Shiva Studio | Luxury Nail Salon"
    description="Shiva Studio is a luxury nail salon offering manicures, pedicures, nail art and beauty treatments."
    body-class="overflow-x-clip bg-cream font-sans leading-relaxed text-dark antialiased" main-class="grow"
    :landing="true">
    <section
        class="grid min-h-[100svh] items-end bg-[linear-gradient(180deg,rgba(255,250,247,0.96)_0%,rgba(255,250,247,0.88)_42%,rgba(255,250,247,0.55)_100%),url('https://images.unsplash.com/photo-1604654894610-df63bc536371?auto=format&fit=crop&w=1200&q=85')] bg-cover bg-center pb-12 pt-28 sm:items-center sm:pb-16 sm:pt-24 md:min-h-[750px] md:bg-[linear-gradient(90deg,rgba(255,250,247,0.98)_0%,rgba(255,250,247,0.8)_45%,rgba(255,250,247,0.18)_100%),url('https://images.unsplash.com/photo-1604654894610-df63bc536371?auto=format&fit=crop&w=1800&q=85')] md:pb-0">
        <div class="mx-auto w-[min(1120px,92%)]">
            <div class="max-w-[700px]">
                <span
                    class="mb-3 inline-block text-[0.72rem] font-bold uppercase tracking-[0.16em] text-primary sm:text-[0.78rem]">Luxury
                    nail care studio</span>
                <h1
                    class="mb-5 font-display text-[2.35rem] font-normal leading-[1.12] text-primary-dark sm:text-5xl md:mb-[22px] md:text-[clamp(3.2rem,7vw,6rem)]">
                    Your nails deserve<br><em class="font-medium text-primary">the best.</em>
                </h1>
                <p class="mb-7 max-w-[480px] text-base text-muted sm:mb-[30px] sm:text-[1.06rem]">
                    Relax, refresh, and let our talented nail artists create a look that is uniquely yours.
                </p>
                <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap sm:gap-3.5">
                    <a href="#contact"
                        class="inline-flex min-h-12 w-full items-center justify-center rounded-full bg-primary px-6 text-[0.92rem] font-bold text-white transition duration-300 hover:-translate-y-0.5 hover:bg-primary-dark sm:min-h-[50px] sm:w-auto">Book
                        an appointment</a>
                    <a href="#services"
                        class="inline-flex min-h-12 w-full items-center justify-center rounded-full border border-primary bg-white/70 px-6 text-[0.92rem] font-bold text-primary-dark transition duration-300 hover:bg-primary hover:text-white sm:min-h-[50px] sm:w-auto sm:bg-transparent">Explore
                        services</a>
                </div>
                <div class="mt-7 flex items-start gap-2.5 text-[0.86rem] text-muted sm:mt-[35px] sm:items-center">
                    <strong class="text-xl leading-none text-primary">★</strong>
                    <span>Rated 4.9/5 by more than 250 happy clients</span>
                </div>
            </div>
        </div>
    </section>

    <section class="py-14 sm:py-[70px] md:py-[95px]" id="about">
        <div class="mx-auto grid w-[min(1120px,92%)] items-center gap-10 md:grid-cols-2 md:gap-[75px]">
            <div
                class="relative mx-auto w-full max-w-[560px] overflow-hidden rounded-[120px_120px_18px_18px] sm:overflow-visible md:mx-0 md:max-w-none">
                <img class="block h-[340px] w-full rounded-[120px_120px_18px_18px] object-cover sm:h-[420px] md:h-[540px] md:rounded-[180px_180px_18px_18px]"
                    src="https://images.unsplash.com/photo-1610992015732-2449b76344bc?auto=format&fit=crop&w=900&q=85"
                    alt="Nail technician working on a client" loading="lazy">
                <div
                    class="absolute right-2 bottom-4 grid size-[92px] rotate-[8deg] place-items-center rounded-full bg-primary p-3 text-center font-display text-[0.78rem] leading-tight text-white sm:right-0 sm:bottom-8 sm:size-[110px] sm:p-5 sm:text-[0.9rem] md:-right-[25px] md:size-[145px] md:text-[1.1rem]">
                    Beauty in every detail</div>
            </div>
            <div>
                <span
                    class="mb-3 inline-block text-[0.72rem] font-bold uppercase tracking-[0.16em] text-primary sm:text-[0.78rem]">Welcome
                    to Shiva Studio</span>
                <h2
                    class="mb-4 font-display text-[1.85rem] leading-[1.15] text-primary-dark sm:text-[clamp(2rem,4vw,3.2rem)]">
                    More than a manicure, it’s self-care.</h2>
                <p class="mb-6 text-muted">We believe every appointment should feel like a little escape. Our studio
                    combines beautiful design, careful technique, and a relaxing atmosphere.</p>
                <ul class="about-check grid gap-3 text-[#5b4e50]">
                    <li>Premium products and professional tools</li>
                    <li>Experienced and creative nail artists</li>
                    <li>Clean, comfortable, and welcoming studio</li>
                    <li>Custom nail designs for every occasion</li>
                </ul>
                <a href="#contact"
                    class="mt-7 inline-flex min-h-12 w-full items-center justify-center rounded-full border border-primary px-6 text-[0.92rem] font-bold text-primary-dark transition duration-300 hover:bg-primary hover:text-white sm:min-h-[50px] sm:w-auto">Meet
                    our team</a>
            </div>
        </div>
    </section>

    <section class="bg-soft-pink py-14 sm:py-[70px] md:py-[95px]" id="services">
        <div class="mx-auto w-[min(1120px,92%)]">
            <div class="mx-auto mb-8 max-w-[650px] text-center sm:mb-12">
                <span
                    class="mb-3 inline-block text-[0.72rem] font-bold uppercase tracking-[0.16em] text-primary sm:text-[0.78rem]">Our
                    services</span>
                <h2
                    class="mb-4 font-display text-[1.85rem] leading-[1.15] text-primary-dark sm:text-[clamp(2rem,4vw,3.2rem)]">
                    Polished to perfection</h2>
                <p class="text-muted">From simple and elegant to bold and artistic, we have a service for every style.
                </p>
            </div>
            <div class="grid gap-4 sm:grid-cols-2 md:grid-cols-3 md:gap-[22px]">
                <article
                    class="rounded-[18px] border border-primary/15 bg-white px-5 py-7 text-center shadow-soft transition duration-300 hover:-translate-y-[7px] hover:shadow-lift sm:px-[25px] sm:py-8">
                    <div
                        class="mx-auto mb-5 grid size-[65px] place-items-center rounded-full bg-soft-pink text-[1.65rem] text-primary-dark">
                        ✦</div>
                    <h3 class="mb-2.5 font-display text-[1.45rem] leading-[1.15] text-primary-dark">Manicure</h3>
                    <p class="text-[0.9rem] text-muted">Shape, cuticle care, gentle massage, and your choice of polish.
                    </p>
                </article>
                <article
                    class="rounded-[18px] border border-primary/15 bg-white px-5 py-7 text-center shadow-soft transition duration-300 hover:-translate-y-[7px] hover:shadow-lift sm:px-[25px] sm:py-8">
                    <div
                        class="mx-auto mb-5 grid size-[65px] place-items-center rounded-full bg-soft-pink text-[1.65rem] text-primary-dark">
                        ♡</div>
                    <h3 class="mb-2.5 font-display text-[1.45rem] leading-[1.15] text-primary-dark">Pedicure</h3>
                    <p class="text-[0.9rem] text-muted">A relaxing foot soak, exfoliation, massage, and flawless finish.
                    </p>
                </article>
                <article
                    class="rounded-[18px] border border-primary/15 bg-white px-5 py-7 text-center shadow-soft transition duration-300 hover:-translate-y-[7px] hover:shadow-lift sm:col-span-2 sm:px-[25px] sm:py-8 md:col-span-1">
                    <div
                        class="mx-auto mb-5 grid size-[65px] place-items-center rounded-full bg-soft-pink text-[1.65rem] text-primary-dark">
                        ✧</div>
                    <h3 class="mb-2.5 font-display text-[1.45rem] leading-[1.15] text-primary-dark">Nail Art</h3>
                    <p class="text-[0.9rem] text-muted">Unique hand-painted designs created to match your personality.
                    </p>
                </article>
            </div>
        </div>
    </section>

    <section class="py-14 sm:py-[70px] md:py-[95px]" id="prices">
        <div class="mx-auto w-[min(1120px,92%)]">
            <div class="mx-auto mb-8 max-w-[650px] text-center sm:mb-12">
                <span
                    class="mb-3 inline-block text-[0.72rem] font-bold uppercase tracking-[0.16em] text-primary sm:text-[0.78rem]">Simple
                    pricing</span>
                <h2
                    class="mb-4 font-display text-[1.85rem] leading-[1.15] text-primary-dark sm:text-[clamp(2rem,4vw,3.2rem)]">
                    Choose your perfect treatment</h2>
                <p class="text-muted">Beautiful results, transparent pricing, and no hidden fees.</p>
            </div>
            <div class="grid gap-5 sm:grid-cols-2 md:grid-cols-3 md:gap-[25px]">
                <article class="rounded-[18px] border border-border bg-white px-5 py-7 sm:px-[30px] sm:py-[34px]">
                    <h3 class="mb-2 font-display text-2xl text-primary-dark sm:text-[1.7rem]">Classic Mani</h3>
                    <p class="mb-6 font-display text-3xl text-primary-dark sm:mb-[25px]">₹799</p>
                    <ul class="price-star mb-7 grid gap-3 text-[0.9rem] text-muted">
                        <li>Nail shaping</li>
                        <li>Cuticle care</li>
                        <li>Hand massage</li>
                        <li>Classic polish</li>
                    </ul>
                    <a href="#contact"
                        class="inline-flex min-h-12 w-full items-center justify-center rounded-full border border-primary px-6 text-[0.92rem] font-bold text-primary-dark transition duration-300 hover:bg-primary hover:text-white sm:min-h-[50px] sm:w-auto">Book
                        service</a>
                </article>
                <article
                    class="rounded-[18px] border border-primary bg-primary px-5 py-7 text-white sm:px-[30px] sm:py-[34px] md:-translate-y-3">
                    <h3 class="mb-2 font-display text-2xl sm:text-[1.7rem]">Gel Manicure</h3>
                    <p class="mb-6 font-display text-3xl sm:mb-[25px]">₹1,299</p>
                    <ul class="price-star-featured mb-7 grid gap-3 text-[0.9rem] text-[#fcebed]">
                        <li>Everything in Classic Mani</li>
                        <li>Long-lasting gel polish</li>
                        <li>Strengthening treatment</li>
                        <li>Glossy salon finish</li>
                    </ul>
                    <a href="#contact"
                        class="inline-flex min-h-12 w-full items-center justify-center rounded-full bg-white px-6 text-[0.92rem] font-bold text-primary-dark transition duration-300 hover:-translate-y-0.5 sm:min-h-[50px] sm:w-auto">Most
                        popular</a>
                </article>
                <article
                    class="rounded-[18px] border border-border bg-white px-5 py-7 sm:col-span-2 sm:px-[30px] sm:py-[34px] md:col-span-1">
                    <h3 class="mb-2 font-display text-2xl text-primary-dark sm:text-[1.7rem]">Luxury Pedi</h3>
                    <p class="mb-6 font-display text-3xl text-primary-dark sm:mb-[25px]">₹1,499</p>
                    <ul class="price-star mb-7 grid gap-3 text-[0.9rem] text-muted">
                        <li>Relaxing foot soak</li>
                        <li>Exfoliating scrub</li>
                        <li>Callus treatment</li>
                        <li>Foot and leg massage</li>
                    </ul>
                    <a href="#contact"
                        class="inline-flex min-h-12 w-full items-center justify-center rounded-full border border-primary px-6 text-[0.92rem] font-bold text-primary-dark transition duration-300 hover:bg-primary hover:text-white sm:min-h-[50px] sm:w-auto">Book
                        service</a>
                </article>
            </div>
        </div>
    </section>

    <section class="pb-14 pt-4 sm:pb-[70px] sm:pt-5 md:pb-[95px]" id="gallery">
        <div class="mx-auto w-[min(1120px,92%)]">
            <div class="mx-auto mb-8 max-w-[650px] text-center sm:mb-12">
                <span
                    class="mb-3 inline-block text-[0.72rem] font-bold uppercase tracking-[0.16em] text-primary sm:text-[0.78rem]">Our
                    work</span>
                <h2
                    class="mb-4 font-display text-[1.85rem] leading-[1.15] text-primary-dark sm:text-[clamp(2rem,4vw,3.2rem)]">
                    Find your next look</h2>
                <p class="text-muted">Save your favorite design and show it to your nail artist.</p>
            </div>
            <div class="grid grid-cols-2 gap-2.5 sm:gap-3.5 md:grid-cols-4">
                <img class="h-[160px] w-full rounded-[14px] object-cover transition duration-300 hover:scale-[1.02] hover:opacity-80 sm:h-[190px] md:h-[270px]"
                    src="https://images.unsplash.com/photo-1610992015732-2449b76344bc?auto=format&fit=crop&w=700&q=85"
                    alt="Pink nail design" loading="lazy">
                <img class="h-[160px] w-full rounded-[14px] object-cover transition duration-300 hover:scale-[1.02] hover:opacity-80 sm:h-[190px] md:h-[270px]"
                    src="https://images.unsplash.com/photo-1604654894610-df63bc536371?auto=format&fit=crop&w=700&q=85"
                    alt="Elegant manicure" loading="lazy">
                <img class="h-[160px] w-full rounded-[14px] object-cover transition duration-300 hover:scale-[1.02] hover:opacity-80 sm:h-[190px] md:h-[270px]"
                    src="https://images.unsplash.com/photo-1632345031435-8727f6897d53?auto=format&fit=crop&w=700&q=85"
                    alt="Colorful nail art" loading="lazy">
                <img class="h-[160px] w-full rounded-[14px] object-cover transition duration-300 hover:scale-[1.02] hover:opacity-80 sm:h-[190px] md:h-[270px]"
                    src="https://images.unsplash.com/photo-1607779097040-26e80aa78e66?auto=format&fit=crop&w=700&q=85"
                    alt="French tip manicure" loading="lazy">
            </div>
        </div>
    </section>

    <section class="bg-soft-pink py-14 sm:py-[70px] md:py-[95px]">
        <div class="mx-auto w-[min(1120px,92%)]">
            <div class="mx-auto mb-8 max-w-[650px] text-center sm:mb-12">
                <span
                    class="mb-3 inline-block text-[0.72rem] font-bold uppercase tracking-[0.16em] text-primary sm:text-[0.78rem]">Client
                    love</span>
                <h2
                    class="mb-4 font-display text-[1.85rem] leading-[1.15] text-primary-dark sm:text-[clamp(2rem,4vw,3.2rem)]">
                    What our clients say</h2>
            </div>
            <div class="grid gap-4 sm:grid-cols-2 md:grid-cols-3 md:gap-[22px]">
                <article class="rounded-[18px] bg-white p-5 sm:p-[30px]">
                    <div class="mb-4 tracking-[3px] text-[#d49345]" aria-label="5 out of 5 stars">★★★★★</div>
                    <p class="mb-5 text-[0.92rem] text-muted">“The studio is beautiful, relaxing, and spotless. My gel
                        manicure looked perfect for almost three weeks.”</p>
                    <p class="font-bold text-primary-dark">— Priya S.</p>
                </article>
                <article class="rounded-[18px] bg-white p-5 sm:p-[30px]">
                    <div class="mb-4 tracking-[3px] text-[#d49345]" aria-label="5 out of 5 stars">★★★★★</div>
                    <p class="mb-5 text-[0.92rem] text-muted">“I showed them a photo of the design I wanted and they
                        recreated it even better than the original.”</p>
                    <p class="font-bold text-primary-dark">— Ananya R.</p>
                </article>
                <article class="rounded-[18px] bg-white p-5 sm:col-span-2 sm:p-[30px] md:col-span-1">
                    <div class="mb-4 tracking-[3px] text-[#d49345]" aria-label="5 out of 5 stars">★★★★★</div>
                    <p class="mb-5 text-[0.92rem] text-muted">“Everyone is so friendly and professional. Shiva Studio
                        is now my regular self-care appointment.”</p>
                    <p class="font-bold text-primary-dark">— Meera K.</p>
                </article>
            </div>
        </div>
    </section>

    <section class="py-12 sm:py-20" id="contact">
        <div class="mx-auto w-[min(1120px,92%)]">
            <div
                class="flex flex-col items-stretch justify-between gap-6 rounded-3xl bg-[linear-gradient(90deg,rgba(120,62,75,0.93),rgba(157,89,102,0.78)),url('https://images.unsplash.com/photo-1610992015732-2449b76344bc?auto=format&fit=crop&w=1500&q=85')] bg-cover bg-center px-5 py-8 text-white sm:gap-[35px] sm:px-[30px] sm:py-[42px] md:flex-row md:items-center md:px-[65px] md:py-[55px]">
                <div>
                    <span
                        class="mb-3 inline-block text-[0.72rem] font-bold uppercase tracking-[0.16em] text-pink sm:text-[0.78rem]">Ready
                        for your next set?</span>
                    <h2 class="mb-2.5 font-display text-[1.85rem] leading-[1.15] sm:text-[clamp(2rem,4vw,3.2rem)]">
                        Let’s make your nails unforgettable.</h2>
                    <p class="text-[#f9e7e8]">Call us or send a message to reserve your appointment.</p>
                </div>
                <div class="flex w-full shrink-0 flex-col gap-3 md:w-[220px]">
                    <a href="tel:+525522194660"
                        class="inline-flex min-h-12 w-full items-center justify-center rounded-full bg-white px-6 text-center text-[0.92rem] font-bold text-primary-dark transition duration-300 hover:-translate-y-0.5 md:min-h-[50px]">Call
                        +52 55 2219 4660</a>
                    <a href="https://wa.me/525522194660?text=Hi%20Shiva%20Studio%2C%20I%27d%20like%20to%20book%20an%20appointment."
                        target="_blank" rel="noopener noreferrer"
                        class="inline-flex min-h-12 w-full items-center justify-center rounded-full bg-[#25D366] px-6 text-center text-[0.92rem] font-bold text-white transition duration-300 hover:-translate-y-0.5 hover:bg-[#1da851] md:min-h-[50px]">WhatsApp
                        us</a>
                    <a href="https://maps.app.goo.gl/amGukPJ6d26LkGbd7" target="_blank" rel="noopener noreferrer"
                        class="inline-flex min-h-12 w-full items-center justify-center rounded-full border border-white/70 px-6 text-center text-[0.92rem] font-bold text-white transition duration-300 hover:-translate-y-0.5 hover:bg-white hover:text-primary-dark md:min-h-[50px]">Get
                        directions</a>
                </div>
            </div>
        </div>
    </section>
</x-layouts.app>
