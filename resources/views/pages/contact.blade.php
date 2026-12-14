<x-layouts.app 
    :metaTitle="setting('contact_meta_title', 'Contact HS Creations | Rockdale & Riverwood Print & Signage Workshops Sydney')"
    :metaDescription="setting('contact_meta_description', 'Get in touch with HS Creations: 438 Princes Hwy Rockdale (02 8033 7339) & 74A Belmore Rd Riverwood (02 9007 6009). Email info@hscreations.com.au.')">

    <!-- Header -->
    <div class="bg-slate-50 text-slate-900 py-14 px-4 sm:px-6 lg:px-8 border-b border-slate-200">
        <div class="max-w-7xl mx-auto">
            <span class="text-xs font-bold uppercase tracking-wider text-brand-700 bg-brand-50 px-3 py-1 rounded-full border border-brand-200">
                {{ setting('contact_badge', 'Direct Local Support') }}
            </span>
            <h1 class="text-3xl sm:text-5xl font-black tracking-tight text-slate-900 mt-4 mb-3">
                {{ setting('contact_title', 'Contact HS Creations') }}
            </h1>
            <p class="text-sm sm:text-base text-slate-600 max-w-3xl leading-relaxed">
                {{ setting('contact_subtitle', 'Reach our estimation and production teams directly, visit our Sydney workshops in Rockdale and Riverwood, or request an on-site survey.') }}
            </p>
        </div>
    </div>

    <!-- Contact Body -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
            
            <!-- Left 5 Cols: Workshop NAP & Hours -->
            <div class="lg:col-span-5 space-y-6">
                
                <!-- Rockdale Card -->
                <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-4">
                    <div class="flex justify-between items-start">
                        <div>
                            <span class="text-xs font-bold text-brand-600 uppercase tracking-wider">Workshop 01</span>
                            <h2 class="text-xl font-black text-slate-900 mt-0.5">{{ setting('rockdale_title', 'Rockdale Workshop') }}</h2>
                        </div>
                        <span class="px-2.5 py-1 text-[11px] font-bold bg-brand-50 text-brand-700 rounded-md">Princes Hwy</span>
                    </div>

                    <div class="space-y-2 text-xs text-slate-700">
                        <div>📍 <strong>Address:</strong> {{ setting('rockdale_address', '438 Princes Highway, Rockdale NSW 2216') }}</div>
                        <div>📞 <strong>Phone:</strong> <a href="tel:{{ preg_replace('/[^0-9]/', '', setting('rockdale_phone', '0280337339')) }}" class="font-bold text-brand-600 hover:underline">{{ setting('rockdale_phone', '(02) 8033 7339') }}</a></div>
                        <div>🕒 <strong>Hours:</strong> {{ setting('rockdale_hours', 'Mon–Fri: 8:30am – 5:30pm | Sat: 9:00am – 1:00pm') }}</div>
                        <div>🚗 <strong>Parking:</strong> {{ setting('rockdale_parking', 'Customer parking bays at front and rear entrance.') }}</div>
                    </div>

                    <div class="pt-2">
                        <a href="{{ setting('rockdale_map_url', 'https://maps.google.com/?q=438+Princes+Highway+Rockdale+NSW+2216') }}" target="_blank" rel="noopener" class="text-xs font-bold text-brand-600 hover:underline inline-flex items-center gap-1">
                            Open in Google Maps &rarr;
                        </a>
                    </div>
                </div>

                <!-- Riverwood Card -->
                <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm space-y-4">
                    <div class="flex justify-between items-start">
                        <div>
                            <span class="text-xs font-bold text-amber-600 uppercase tracking-wider">Workshop 02</span>
                            <h2 class="text-xl font-black text-slate-900 mt-0.5">{{ setting('riverwood_title', 'Riverwood Workshop') }}</h2>
                        </div>
                        <span class="px-2.5 py-1 text-[11px] font-bold bg-amber-50 text-amber-700 rounded-md">Belmore Rd</span>
                    </div>

                    <div class="space-y-2 text-xs text-slate-700">
                        <div>📍 <strong>Address:</strong> {{ setting('riverwood_address', '74A Belmore Road, Riverwood NSW 2210') }}</div>
                        <div>📞 <strong>Phone:</strong> <a href="tel:{{ preg_replace('/[^0-9]/', '', setting('riverwood_phone', '0290076009')) }}" class="font-bold text-brand-600 hover:underline">{{ setting('riverwood_phone', '(02) 9007 6009') }}</a></div>
                        <div>🕒 <strong>Hours:</strong> {{ setting('riverwood_hours', 'Mon–Fri: 8:30am – 5:30pm | Sat: 9:00am – 1:00pm') }}</div>
                        <div>🚛 <strong>Vehicle Fitting:</strong> {{ setting('riverwood_parking', 'Indoor wrap and vehicle signage bay.') }}</div>
                    </div>

                    <div class="pt-2">
                        <a href="{{ setting('riverwood_map_url', 'https://maps.google.com/?q=74A+Belmore+Road+Riverwood+NSW+2210') }}" target="_blank" rel="noopener" class="text-xs font-bold text-amber-600 hover:underline inline-flex items-center gap-1">
                            Open in Google Maps &rarr;
                        </a>
                    </div>
                </div>

                <!-- General Enquiries -->
                <div class="bg-slate-50 rounded-2xl border border-slate-200 p-6 text-xs text-slate-600 space-y-2">
                    <h3 class="font-bold text-slate-900 text-sm">General Enquiries & Accounts</h3>
                    <div>✉️ <strong>Email:</strong> <a href="mailto:{{ setting('contact_email', 'info@hscreations.com.au') }}" class="text-brand-600 hover:underline">{{ setting('contact_email', 'info@hscreations.com.au') }}</a></div>
                    <div>🕒 <strong>Response Time:</strong> {{ setting('contact_response_time', 'Fast response within 2 hours during normal business hours.') }}</div>
                    @if(setting('facebook_url', 'https://www.facebook.com/hscreations1'))
                        <div>📱 <strong>Facebook:</strong> <a href="{{ setting('facebook_url', 'https://www.facebook.com/hscreations1') }}" target="_blank" class="text-brand-600 hover:underline">@hscreations1</a></div>
                    @endif
                    @if(setting('instagram_url', 'https://www.instagram.com/hscreations_aus'))
                        <div>📸 <strong>Instagram:</strong> <a href="{{ setting('instagram_url', 'https://www.instagram.com/hscreations_aus') }}" target="_blank" class="text-brand-600 hover:underline">@hscreations_aus</a></div>
                    @endif
                    @if(setting('tiktok_url', 'https://www.tiktok.com/@hscreations_aus'))
                        <div>🎵 <strong>TikTok:</strong> <a href="{{ setting('tiktok_url', 'https://www.tiktok.com/@hscreations_aus') }}" target="_blank" class="text-brand-600 hover:underline">@hscreations_aus</a></div>
                    @endif
                </div>

            </div>

            <!-- Right 7 Cols: Direct Message / General Enquiry Form -->
            <div class="lg:col-span-7">
                <div class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-10 shadow-sm space-y-6">
                    <div>
                        <h2 class="text-2xl font-black text-slate-900 tracking-tight">Send Us a Message</h2>
                        <p class="text-xs text-slate-500 mt-1">Have a general question about file setup, turnaround, or artwork specifications?</p>
                    </div>

                    @if(session('contact_sent'))
                        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-800 text-xs font-semibold">
                            ✓ {{ setting('contact_form_success', 'Thank you for contacting HS Creations. Our team will get back to you shortly!') }}
                        </div>
                    @endif

                    <form action="/quote" method="GET" class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="c-name" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Your Name *</label>
                                <input type="text" id="c-name" name="name" required class="w-full text-sm rounded-xl border-2 border-slate-300 bg-white px-4 py-2.5 text-slate-900 shadow-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20">
                            </div>
                            <div>
                                <label for="c-email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Email Address *</label>
                                <input type="email" id="c-email" name="email" required class="w-full text-sm rounded-xl border-2 border-slate-300 bg-white px-4 py-2.5 text-slate-900 shadow-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="c-phone" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Phone Number *</label>
                                <input type="text" id="c-phone" name="phone" required class="w-full text-sm rounded-xl border-2 border-slate-300 bg-white px-4 py-2.5 text-slate-900 shadow-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20">
                            </div>
                            <div>
                                <label for="c-location" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Preferred Location</label>
                                <select id="c-location" name="location" class="w-full text-sm rounded-xl border-2 border-slate-300 bg-white px-4 py-2.5 text-slate-900 shadow-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20">
                                    <option value="Rockdale">Rockdale (438 Princes Hwy)</option>
                                    <option value="Riverwood">Riverwood (74A Belmore Rd)</option>
                                    <option value="Other">Other Sydney Location</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="c-message" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Your Message or Enquiry *</label>
                            <textarea id="c-message" name="message" rows="4" required placeholder="How can we help your business today?" class="w-full text-sm rounded-xl border-2 border-slate-300 bg-white px-4 py-2.5 text-slate-900 shadow-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20"></textarea>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="px-8 py-3.5 bg-brand-600 hover:bg-brand-700 text-white font-bold text-sm rounded-xl shadow transition">
                                Send Message &rarr;
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

</x-layouts.app>
