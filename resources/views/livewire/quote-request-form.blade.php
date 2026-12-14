<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <!-- Header -->
    <div class="text-center max-w-2xl mx-auto mb-10">
        <span class="text-xs font-bold uppercase tracking-wider text-amber-600 bg-amber-50 px-3 py-1 rounded-full border border-amber-200">
            Fast 2–4 Hour Turnaround On Quotes
        </span>
        <h1 class="text-3xl sm:text-4xl font-black text-slate-900 tracking-tight mt-3 mb-2">
            Request a Custom Signage Quote
        </h1>
        <p class="text-sm text-slate-600">
            Need 3D illuminated letters, a shopfront refit, vehicle wraps, or large quantity corflute? Fill out this quick form or call our workshops directly.
        </p>
    </div>

    @if($submitted)
        <!-- Success State -->
        <div class="bg-white rounded-3xl border border-slate-200 p-8 sm:p-12 shadow-sm text-center">
            <div class="w-16 h-16 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mx-auto mb-5">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>
            <h2 class="text-2xl font-bold text-slate-900 mb-2">Quote Request Received!</h2>
            <div class="inline-block px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-mono font-bold mb-4">
                Reference: <span class="text-brand-700">{{ $quoteReference }}</span>
            </div>
            <p class="text-sm text-slate-600 max-w-md mx-auto mb-6 leading-relaxed">
                Thank you, <strong>{{ $customerName }}</strong>. Our Sydney estimation team is reviewing your project details. We typically respond with a preliminary price or mockup within 2–4 business hours.
            </p>
            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 max-w-lg mx-auto text-xs text-slate-600 text-left space-y-2 mb-8">
                <div><strong>Service:</strong> {{ $serviceType }}</div>
                <div><strong>Workshop Selected:</strong> {{ $preferredLocation }}</div>
                <div><strong>Email:</strong> {{ $email }} | <strong>Phone:</strong> {{ $phone }}</div>
            </div>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="/products" class="px-6 py-3 rounded-xl font-bold text-sm text-white bg-brand-600 hover:bg-brand-700 shadow transition">
                    Browse Standard Products
                </a>
                <a href="/" class="px-6 py-3 rounded-xl font-bold text-sm text-slate-700 bg-slate-100 hover:bg-slate-200 transition">
                    Return to Homepage
                </a>
            </div>
        </div>
    @else
        <!-- Multi-step Form Wizard -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
            
            <!-- Progress Bar -->
            <div class="bg-slate-50 border-b border-slate-200 p-4 sm:p-6">
                <div class="flex items-center justify-between max-w-xl mx-auto text-xs font-bold text-slate-500">
                    <div class="flex items-center gap-2 {{ $currentStep >= 1 ? 'text-brand-600' : '' }}">
                        <span class="w-7 h-7 rounded-full flex items-center justify-center border-2 {{ $currentStep >= 1 ? 'border-brand-600 bg-brand-600 text-white' : 'border-slate-300' }}">1</span>
                        <span>Service</span>
                    </div>
                    <div class="h-0.5 flex-1 bg-slate-200 mx-3 {{ $currentStep >= 2 ? 'bg-brand-600' : '' }}"></div>
                    <div class="flex items-center gap-2 {{ $currentStep >= 2 ? 'text-brand-600' : '' }}">
                        <span class="w-7 h-7 rounded-full flex items-center justify-center border-2 {{ $currentStep >= 2 ? 'border-brand-600 bg-brand-600 text-white' : 'border-slate-300' }}">2</span>
                        <span>Specs & Files</span>
                    </div>
                    <div class="h-0.5 flex-1 bg-slate-200 mx-3 {{ $currentStep >= 3 ? 'bg-brand-600' : '' }}"></div>
                    <div class="flex items-center gap-2 {{ $currentStep >= 3 ? 'text-brand-600' : '' }}">
                        <span class="w-7 h-7 rounded-full flex items-center justify-center border-2 {{ $currentStep >= 3 ? 'border-brand-600 bg-brand-600 text-white' : 'border-slate-300' }}">3</span>
                        <span>Contact</span>
                    </div>
                </div>
            </div>

            <div class="p-6 sm:p-10">
                
                <!-- STEP 1: SERVICE SELECTION -->
                @if($currentStep === 1)
                    <div wire:key="step-1" class="step-entrance space-y-6">
                        <div>
                            <h2 class="text-xl font-bold text-slate-900">Step 1: Select Your Signage or Print Type</h2>
                            <p class="text-xs text-slate-500 mt-1">Choose the service category that best fits your requirements.</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            @php
                                $services = [
                                    ['title' => 'Shopfront Signage & 3D Letters', 'desc' => 'Illuminated letters, lightboxes, ACM fascias, under-awning signs'],
                                    ['title' => 'Commercial Vehicle Branding', 'desc' => 'Car, van, ute tray signage, full or partial vinyl wraps'],
                                    ['title' => 'Architectural Window Frosting', 'desc' => 'Etched glass films, office privacy manifestation, one-way vision'],
                                    ['title' => 'Large Format Banners & Posters', 'desc' => 'Mesh banners, fabric media walls, event backdrops'],
                                    ['title' => 'Bulk Corflute Site Signage', 'desc' => '5mm building signs, real estate boards, safety notices'],
                                    ['title' => 'Custom Graphic Design & Branding', 'desc' => 'Logo design, brand guideline packages, print prep'],
                                ];
                            @endphp

                            @foreach($services as $srv)
                                <label class="p-4 rounded-xl border-2 cursor-pointer transition flex flex-col justify-between {{ $serviceType === $srv['title'] ? 'border-brand-600 bg-brand-50/60 ring-2 ring-brand-600/25 shadow-xs' : 'border-slate-300 bg-white hover:border-slate-400 hover:bg-slate-50/50 shadow-2xs' }}">
                                    <div class="flex items-start justify-between">
                                        <div class="font-bold text-sm text-slate-900">{{ $srv['title'] }}</div>
                                        <input type="radio" wire:model.live="serviceType" value="{{ $srv['title'] }}" class="h-4 w-4 border-2 border-slate-300 text-brand-600 focus:ring-brand-500 mt-0.5">
                                    </div>
                                    <div class="text-xs text-slate-500 mt-2">{{ $srv['desc'] }}</div>
                                </label>
                            @endforeach
                        </div>

                        <div class="flex justify-end pt-4">
                            <button type="button" wire:click="nextStep" class="btn-tactile px-6 py-3 rounded-xl font-bold text-sm text-white bg-brand-600 hover:bg-brand-700 transition shadow">
                                Next: Specifications &rarr;
                            </button>
                        </div>
                    </div>
                @endif

                <!-- STEP 2: DETAILS & ARTWORK -->
                @if($currentStep === 2)
                    <div wire:key="step-2" class="step-entrance space-y-6">
                        <div>
                            <h2 class="text-xl font-bold text-slate-900">Step 2: Tell Us About the Dimensions & Design</h2>
                            <p class="text-xs text-slate-500 mt-1">Estimates or rough dimensions help us calculate accurate material costs.</p>
                        </div>

                        <div>
                            <label for="quote-desc" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">
                                Project Description *
                            </label>
                            <textarea 
                                wire:model="description" 
                                id="quote-desc"
                                rows="4" 
                                placeholder="Describe your project, e.g. We have a shop on Belmore Rd Riverwood and need a new 3D illuminated lightbox sign (approx 3m x 0.8m) plus window lettering..." 
                                class="w-full text-sm rounded-xl border-2 border-slate-300 bg-white px-4 py-2.5 text-slate-900 shadow-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20"
                            ></textarea>
                            @error('description') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="quote-dims" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">
                                    Approximate Dimensions (if known)
                                </label>
                                <input 
                                    type="text" 
                                    wire:model="dimensions" 
                                    id="quote-dims"
                                    placeholder="e.g. 2400mm x 1200mm" 
                                    class="w-full text-sm rounded-xl border-2 border-slate-300 bg-white px-4 py-2.5 text-slate-900 shadow-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20"
                                >
                            </div>

                            <div class="flex items-center pt-6">
                                <label class="flex items-center gap-2.5 cursor-pointer text-sm font-medium text-slate-700">
                                    <input type="checkbox" wire:model="needsInstallation" class="h-4 w-4 rounded border-2 border-slate-300 text-brand-600 focus:ring-brand-500">
                                    <span>We require on-site measurement & installation</span>
                                </label>
                            </div>
                        </div>

                        <!-- Artwork / Photo Upload -->
                        <div>
                            <label for="quote-artwork" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">
                                Upload Photo of Shopfront / Vehicle or Artwork File (Optional)
                            </label>
                            <input 
                                type="file" 
                                wire:model="artwork" 
                                id="quote-artwork"
                                class="block w-full text-xs text-slate-600 border-2 border-slate-300 rounded-xl p-2 bg-white file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-brand-50 file:text-brand-700 hover:file:bg-brand-100"
                            >
                            <span class="text-[11px] text-slate-400 mt-1 block">Accepts PDF, JPG, PNG, AI, EPS up to 10MB.</span>
                            <div wire:loading wire:target="artwork" class="text-xs text-brand-600 font-bold mt-1">Uploading file preview...</div>
                            @error('artwork') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                        </div>

                        <div class="flex justify-between pt-4">
                            <button type="button" wire:click="prevStep" class="btn-tactile px-5 py-3 rounded-xl font-semibold text-sm text-slate-600 hover:bg-slate-100 transition">
                                &larr; Back
                            </button>
                            <button type="button" wire:click="nextStep" class="btn-tactile px-6 py-3 rounded-xl font-bold text-sm text-white bg-brand-600 hover:bg-brand-700 transition shadow">
                                Next: Contact Details &rarr;
                            </button>
                        </div>
                    </div>
                @endif

                <!-- STEP 3: CONTACT & LOCATION -->
                @if($currentStep === 3)
                    <div wire:key="step-3" class="step-entrance space-y-6">
                        <div>
                            <h2 class="text-xl font-bold text-slate-900">Step 3: Where Should We Send Your Quote?</h2>
                            <p class="text-xs text-slate-500 mt-1">We will send a formal quote and mockup directly to your email.</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="quote-name" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Your Full Name *</label>
                                <input type="text" wire:model="customerName" id="quote-name" class="w-full text-sm rounded-xl border-2 border-slate-300 bg-white px-4 py-2.5 text-slate-900 shadow-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20">
                                @error('customerName') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label for="quote-email" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Email Address *</label>
                                <input type="email" wire:model="email" id="quote-email" class="w-full text-sm rounded-xl border-2 border-slate-300 bg-white px-4 py-2.5 text-slate-900 shadow-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20">
                                @error('email') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="quote-phone" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Phone Number (Sydney AU) *</label>
                                <input type="text" wire:model="phone" id="quote-phone" placeholder="e.g. 0400 000 000 or (02) 8033 7339" class="w-full text-sm rounded-xl border-2 border-slate-300 bg-white px-4 py-2.5 text-slate-900 shadow-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20">
                                @error('phone') <span class="text-xs text-red-600 mt-1 block">{{ $message }}</span> @enderror
                            </div>
                            <div>
                                <label for="quote-loc" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Preferred Workshop / Branch</label>
                                <select wire:model="preferredLocation" id="quote-loc" class="w-full text-sm rounded-xl border-2 border-slate-300 bg-white px-4 py-2.5 text-slate-900 shadow-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20">
                                    <option value="Rockdale (438 Princes Hwy)">Rockdale — 438 Princes Highway NSW 2216</option>
                                    <option value="Riverwood (74A Belmore Rd)">Riverwood — 74A Belmore Road NSW 2210</option>
                                    <option value="On-site St George / Sydney">On-site Site Visit (St George / Sydney Area)</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="quote-suburb" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-1">Site Suburb / Installation Address (Optional)</label>
                            <input type="text" wire:model="siteSuburb" id="quote-suburb" placeholder="e.g. Hurstville, Kogarah, Rockdale, Sydney CBD" class="w-full text-sm rounded-xl border-2 border-slate-300 bg-white px-4 py-2.5 text-slate-900 shadow-xs focus:border-brand-600 focus:ring-2 focus:ring-brand-600/20">
                        </div>

                        <div class="flex justify-between pt-4">
                            <button type="button" wire:click="prevStep" class="btn-tactile px-5 py-3 rounded-xl font-semibold text-sm text-slate-600 hover:bg-slate-100 transition">
                                &larr; Back
                            </button>
                            <button type="button" wire:click="submitQuote" class="btn-tactile px-8 py-3.5 rounded-xl font-bold text-sm text-white bg-amber-500 hover:bg-amber-600 transition shadow-md hover:shadow-lg">
                                Submit Quote Request &rarr;
                            </button>
                        </div>
                    </div>
                @endif

            </div>
        </div>
    @endif
</div>
