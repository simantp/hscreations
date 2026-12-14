<x-layouts.app 
    :metaTitle="setting('locations_meta_title', 'Printing & Signage Rockdale, Riverwood & St George Area Sydney | HS Creations')"
    :metaDescription="setting('locations_meta_description', 'Local Sydney print & signage workshops in Rockdale (438 Princes Hwy) and Riverwood (74A Belmore Rd). Servicing Kogarah, Hurstville, Bexley, Peakhurst and Greater Sydney.')">
    
    <x-slot name="schema">
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "FAQPage",
          "mainEntity": [
            {
              "@type": "Question",
              "name": "Where are HS Creations workshops located in Sydney?",
              "acceptedAnswer": {
                "@type": "Answer",
                "text": "HS Creations operates two full-service printing and signage manufacturing workshops in Sydney: 438 Princes Highway, Rockdale NSW 2216 (Ph: 02 8033 7339) and 74A Belmore Road, Riverwood NSW 2210 (Ph: 02 9007 6009)."
              }
            },
            {
              "@type": "Question",
              "name": "Do you provide on-site sign installation across the St George area?",
              "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes. HS Creations has its own licensed sign installation crews servicing Rockdale, Riverwood, Kogarah, Hurstville, Bexley, Peakhurst, Beverly Hills, and all St George suburbs with cherry pickers, scissor lifts, and council-compliant installation."
              }
            },
            {
              "@type": "Question",
              "name": "Can I pick up my business cards or banners for free?",
              "acceptedAnswer": {
                "@type": "Answer",
                "text": "Yes, customers can collect finished orders free of charge from either our Rockdale workshop counter on Princes Highway or our Riverwood facility on Belmore Road during business hours."
              }
            }
          ]
        }
        </script>
    </x-slot>

    <!-- Header -->
    <div class="bg-slate-50 text-slate-900 py-14 px-4 sm:px-6 lg:px-8 border-b border-slate-200">
        <div class="max-w-7xl mx-auto">
            <span class="text-xs font-bold uppercase tracking-wider text-brand-700 bg-brand-50 px-3 py-1 rounded-full border border-brand-200">
                {{ setting('locations_badge', 'Hyperlocal Sydney Print & Signage Service') }}
            </span>
            <h1 class="text-3xl sm:text-5xl font-black tracking-tight text-slate-900 mt-4 mb-3">
                {{ setting('locations_title', 'Our Sydney Workshops & St George Service Areas') }}
            </h1>
            <p class="text-sm sm:text-base text-slate-600 max-w-3xl leading-relaxed">
                {{ setting('locations_subtitle', 'HS Creations manufactures and installs signage locally from two primary facilities in Rockdale and Riverwood. We don’t outsource to interstate factories — we measure, print, build, and install across Southern Sydney ourselves.') }}
            </p>
        </div>
    </div>

    <!-- 2 Main Workshops Detailed Breakdown -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-16">
            
            <!-- Rockdale Hub -->
            <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-sm space-y-6">
                <div class="flex justify-between items-start">
                    <div>
                        <span class="text-xs font-bold text-brand-600 uppercase tracking-wider block">Workshop 01</span>
                        <h2 class="text-2xl font-black text-slate-900 mt-1">{{ setting('rockdale_title', 'Rockdale Workshop & Showroom') }}</h2>
                    </div>
                    <span class="px-3 py-1 text-xs font-bold bg-brand-50 text-brand-700 rounded-full border border-brand-200">
                        Princes Highway
                    </span>
                </div>

                <div class="aspect-[16/9] bg-slate-100 rounded-2xl overflow-hidden border border-slate-200">
                    <img src="https://images.unsplash.com/photo-1541888946425-d0fbb186c5f7?auto=format&fit=crop&w=800&q=80" alt="HS Creations Rockdale Printing Workshop" class="w-full h-full object-cover">
                </div>

                <div class="space-y-2 text-xs sm:text-sm text-slate-700">
                    <div>📍 <strong>Address:</strong> {{ setting('rockdale_address', '438 Princes Highway, Rockdale NSW 2216') }}</div>
                    <div>📞 <strong>Direct Phone:</strong> <a href="tel:{{ preg_replace('/[^0-9]/', '', setting('rockdale_phone', '0280337339')) }}" class="font-bold text-brand-600 hover:underline">{{ setting('rockdale_phone', '(02) 8033 7339') }}</a></div>
                    <div>✉️ <strong>Email:</strong> <a href="mailto:{{ setting('contact_email', 'info@hscreations.com.au') }}" class="text-brand-600 hover:underline">{{ setting('contact_email', 'info@hscreations.com.au') }}</a></div>
                    <div>🕒 <strong>Hours:</strong> {{ setting('rockdale_hours', 'Mon–Fri: 8:30am – 5:30pm | Sat: 9:00am – 1:00pm') }}</div>
                    <div>🚗 <strong>Parking:</strong> {{ setting('rockdale_parking', 'Front & rear customer collection bays available directly off Princes Hwy.') }}</div>
                </div>

                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600">
                    <strong class="text-slate-900 block mb-1">Key Surrounding Suburbs Serviced:</strong>
                    {{ setting('rockdale_suburbs', 'Rockdale (2216), Kogarah (2217), Brighton-Le-Sands (2216), Arncliffe (2205), Banksia (2216), Kyeemagh (2216), Bexley (2207), Monterey (2217), Ramsgate (2217), Sans Souci (2219).') }}
                </div>

                <div class="flex gap-3">
                    <a href="tel:{{ preg_replace('/[^0-9]/', '', setting('rockdale_phone', '0280337339')) }}" class="flex-1 text-center py-3 bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs rounded-xl shadow transition">
                        Call Rockdale Branch
                    </a>
                    <a href="/quote" class="flex-1 text-center py-3 bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs rounded-xl transition">
                        Request Quote
                    </a>
                </div>
            </div>

            <!-- Riverwood Hub -->
            <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-sm space-y-6">
                <div class="flex justify-between items-start">
                    <div>
                        <span class="text-xs font-bold text-amber-600 uppercase tracking-wider block">Workshop 02</span>
                        <h2 class="text-2xl font-black text-slate-900 mt-1">{{ setting('riverwood_title', 'Riverwood Workshop & Vehicle Bay') }}</h2>
                    </div>
                    <span class="px-3 py-1 text-xs font-bold bg-amber-50 text-amber-700 rounded-full border border-amber-200">
                        Belmore Road
                    </span>
                </div>

                <div class="aspect-[16/9] bg-slate-100 rounded-2xl overflow-hidden border border-slate-200">
                    <img src="https://images.unsplash.com/photo-1617814076367-b759c7d7e738?auto=format&fit=crop&w=800&q=80" alt="HS Creations Riverwood Signage and Vehicle Bay" class="w-full h-full object-cover">
                </div>

                <div class="space-y-2 text-xs sm:text-sm text-slate-700">
                    <div>📍 <strong>Address:</strong> {{ setting('riverwood_address', '74A Belmore Road, Riverwood NSW 2210') }}</div>
                    <div>📞 <strong>Direct Phone:</strong> <a href="tel:{{ preg_replace('/[^0-9]/', '', setting('riverwood_phone', '0290076009')) }}" class="font-bold text-brand-600 hover:underline">{{ setting('riverwood_phone', '(02) 9007 6009') }}</a></div>
                    <div>✉️ <strong>Email:</strong> <a href="mailto:{{ setting('contact_email', 'info@hscreations.com.au') }}" class="text-brand-600 hover:underline">{{ setting('contact_email', 'info@hscreations.com.au') }}</a></div>
                    <div>🕒 <strong>Hours:</strong> {{ setting('riverwood_hours', 'Mon–Fri: 8:30am – 5:30pm | Sat: 9:00am – 1:00pm') }}</div>
                    <div>🚛 <strong>Vehicle Fitting:</strong> {{ setting('riverwood_parking', 'Dedicated indoor clean bay for vans, utes, and commercial trucks.') }}</div>
                </div>

                <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-xs text-slate-600">
                    <strong class="text-slate-900 block mb-1">Key Surrounding Suburbs Serviced:</strong>
                    {{ setting('riverwood_suburbs', 'Riverwood (2210), Hurstville (2220), Peakhurst (2210), Beverly Hills (2209), Kingsgrove (2208), Narwee (2209), Padstow (2211), Mortdale (2223), Penshurst (2222), Lugarno (2210).') }}
                </div>

                <div class="flex gap-3">
                    <a href="tel:{{ preg_replace('/[^0-9]/', '', setting('riverwood_phone', '0290076009')) }}" class="flex-1 text-center py-3 bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs rounded-xl shadow transition">
                        Call Riverwood Branch
                    </a>
                    <a href="/quote" class="flex-1 text-center py-3 bg-slate-100 hover:bg-slate-200 text-slate-800 font-bold text-xs rounded-xl transition">
                        Request Quote
                    </a>
                </div>
            </div>

        </div>

        <!-- "We Install in St George Ourselves" Section -->
        <div class="bg-slate-100 text-slate-900 rounded-3xl p-8 sm:p-12 mb-16 border border-slate-200 shadow-sm">
            <div class="max-w-3xl">
                <span class="text-xs font-bold uppercase tracking-wider text-brand-700">Local Installation Team</span>
                <h2 class="text-2xl sm:text-3xl font-black text-slate-900 mt-2 mb-4">
                    "We Install in the St George Area Ourselves"
                </h2>
                <p class="text-sm text-slate-600 leading-relaxed mb-6">
                    Unlike brokers who take your money online and subcontract your installation to unknown third parties, our in-house technicians arrive in HS Creations branded vehicles. We handle your on-site measuring, council planning permits (Bayside and Georges River Councils), elevated work permits, and electrical connections for illuminated signage.
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-xs">
                    <div class="p-3.5 rounded-xl bg-white border border-slate-200 shadow-xs">
                        <span class="font-bold text-slate-900 block mb-1">⚡ Fast On-Site Visits</span>
                        <span class="text-slate-600">Same-day or next-day site measurements across St George.</span>
                    </div>
                    <div class="p-3.5 rounded-xl bg-white border border-slate-200 shadow-xs">
                        <span class="font-bold text-slate-900 block mb-1">🏗️ Working at Heights</span>
                        <span class="text-slate-600">Boom lift & scaffolding certified for multi-storey fascias.</span>
                    </div>
                    <div class="p-3.5 rounded-xl bg-white border border-slate-200 shadow-xs">
                        <span class="font-bold text-slate-900 block mb-1">🛡️ Fully Insured</span>
                        <span class="text-slate-600">$20M Public Liability insurance and trade safety compliance.</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- FAQ Section -->
        @php
            $faqs = setting('locations_faqs', [
                [
                    'question' => 'Can I pick up my order from Rockdale or Riverwood instead of paying for delivery?',
                    'answer' => 'Yes. When ordering online or placing a custom order with our team, simply select either Rockdale (438 Princes Highway) or Riverwood (74A Belmore Road) as your collection location. You will receive an SMS and email notification the moment your job is boxed and ready for collection.',
                ],
                [
                    'question' => 'How quickly can you print business cards or banners in an emergency?',
                    'answer' => 'Because our digital printing presses and wide-format flatbeds are located directly in our Sydney facilities, we offer same-day or 24-hour turnaround for urgent requests. Call our Rockdale workshop on (02) 8033 7339 or Riverwood on (02) 9007 6009 to confirm current queue times.',
                ],
                [
                    'question' => 'Do you assist with shopfront signage council approvals?',
                    'answer' => 'Yes. We frequently prepare architectural elevations and technical drawings for Development Applications (DA) and Complying Development Certificates (CDC) across Bayside Council and Georges River Council.',
                ],
            ]);
        @endphp

        <div class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-10 shadow-sm">
            <h2 class="text-2xl font-black text-slate-900 mb-6">Frequently Asked Questions — Sydney Printing & Signage</h2>
            
            <div class="space-y-6 divide-y divide-slate-100">
                @foreach($faqs as $faq)
                    <div class="pt-4 first:pt-0">
                        <h3 class="text-base font-bold text-slate-900 mb-2">{{ $faq['question'] ?? '' }}</h3>
                        <p class="text-xs sm:text-sm text-slate-600 leading-relaxed">
                            {{ $faq['answer'] ?? '' }}
                        </p>
                    </div>
                @endforeach
            </div>
        </div>

    </div>

</x-layouts.app>
