<x-layouts.app 
    :metaTitle="$post->meta_title ?? $post->title . ' | HS Creations Sydney'"
    :metaDescription="$post->meta_description ?? $post->excerpt"
    :ogImage="$post->cover_image">

    <x-slot name="schema">
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "Article",
          "headline": "{{ $post->title }}",
          "image": "{{ $post->cover_image }}",
          "author": {
            "@type": "Organization",
            "name": "{{ $post->author }}"
          },
          "publisher": {
            "@type": "Organization",
            "name": "HS Creations",
            "logo": {
              "@type": "ImageObject",
              "url": "https://hscreations.com.au/images/hs-creations-logo.jpg"
            }
          },
          "datePublished": "{{ $post->published_at ? $post->published_at->toIso8601String() : now()->toIso8601String() }}",
          "description": "{{ $post->excerpt }}"
        }
        </script>
        <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "BreadcrumbList",
          "itemListElement": [
            {
              "@type": "ListItem",
              "position": 1,
              "name": "Home",
              "item": "{{ url('/') }}"
            },
            {
              "@type": "ListItem",
              "position": 2,
              "name": "Printing Guides",
              "item": "{{ url('/blog') }}"
            },
            {
              "@type": "ListItem",
              "position": 3,
              "name": "{{ $post->title }}",
              "item": "{{ url()->current() }}"
            }
          ]
        }
        </script>
    </x-slot>

    <!-- Breadcrumb -->
    <div class="bg-white border-b border-slate-200 py-3 px-4 sm:px-6 lg:px-8 text-xs text-slate-500">
        <div class="max-w-4xl mx-auto flex items-center gap-2">
            <a href="/" class="hover:text-brand-600">Home</a>
            <span>/</span>
            <a href="/blog" class="hover:text-brand-600">Guides</a>
            <span>/</span>
            <span class="text-slate-800 font-semibold truncate">{{ $post->title }}</span>
        </div>
    </div>

    <!-- Article Content -->
    <article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        
        <!-- Header -->
        <div class="space-y-4 mb-8">
            <div class="flex items-center gap-3 text-xs text-slate-500 font-semibold">
                <span class="text-brand-600 font-bold uppercase tracking-wide">Sydney Print Guide</span>
                <span>•</span>
                <span>{{ $post->published_at ? $post->published_at->format('d M Y') : 'Recent' }}</span>
                <span>•</span>
                <span>{{ $post->read_time }}</span>
            </div>

            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-black text-slate-900 tracking-tight leading-tight">
                {{ $post->title }}
            </h1>

            <p class="text-base text-slate-600 leading-relaxed font-medium">
                {{ $post->excerpt }}
            </p>
        </div>

        <!-- Cover Image -->
        @if($post->cover_image)
            <div class="aspect-[16/9] rounded-3xl overflow-hidden bg-slate-100 border border-slate-200 shadow-md mb-10">
                <img src="{{ $post->cover_image }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
            </div>
        @endif

        <!-- Article Body -->
        <div class="prose prose-slate max-w-none text-slate-700 leading-relaxed space-y-6">
            {!! $post->body !!}
        </div>

        <!-- Author / Workshop Credibility Box -->
        <div class="mt-12 p-6 rounded-2xl bg-slate-50 border border-slate-200 flex flex-col sm:flex-row items-center gap-6">
            <div class="w-14 h-14 rounded-2xl bg-brand-600 text-white flex items-center justify-center font-black text-xl flex-shrink-0 shadow">
                HSC
            </div>
            <div class="space-y-1 text-xs text-slate-600 text-center sm:text-left">
                <div class="font-bold text-slate-900 text-sm">Authored by {{ $post->author }}</div>
                <p>
                    HS Creations is a commercial print and custom signwriting company operating manufacturing workshops in <strong>Rockdale (438 Princes Highway)</strong> and <strong>Riverwood (74A Belmore Road)</strong>, Sydney NSW.
                </p>
            </div>
        </div>

        <!-- Quote CTA Footer -->
        <div class="mt-12 bg-slate-100 text-slate-900 rounded-3xl p-8 sm:p-10 text-center space-y-4 border border-slate-200 shadow-sm">
            <h2 class="text-2xl font-bold text-slate-900">Need Professional Advice for Your Next Print Job?</h2>
            <p class="text-xs sm:text-sm text-slate-600 max-w-lg mx-auto">
                Speak directly with our Sydney print engineers and signwriters. Free paper sample kits and on-site signage consultations.
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4 pt-2">
                <a href="/quote" class="px-7 py-3 bg-brand-600 hover:bg-brand-700 text-white font-bold text-xs rounded-xl shadow-md transition">
                    Request a Free Quote &rarr;
                </a>
                <a href="tel:0280337339" class="px-7 py-3 bg-white hover:bg-slate-50 text-slate-800 border border-slate-200 font-bold text-xs rounded-xl transition shadow-xs">
                    Call Rockdale: (02) 8033 7339
                </a>
            </div>
        </div>

    </article>

</x-layouts.app>
