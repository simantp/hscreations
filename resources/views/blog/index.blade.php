<x-layouts.app 
    :metaTitle="'Sydney Printing Guides, Signage Costs & Material Advice | HS Creations'"
    :metaDescription="'Commercial printing guides, sign material comparisons, business card size benchmarks, and Sydney shopfront cost guides from HS Creations.'">

    <!-- Header -->
    <div class="bg-slate-50 text-slate-900 py-14 px-4 sm:px-6 lg:px-8 border-b border-slate-200">
        <div class="max-w-7xl mx-auto">
            <span class="text-xs font-bold uppercase tracking-wider text-brand-700 bg-brand-50 px-3 py-1 rounded-full border border-brand-200">
                {{ setting('blog_badge', 'Industry Knowledge & Guides') }}
            </span>
            <h1 class="text-3xl sm:text-5xl font-black tracking-tight text-slate-900 mt-4 mb-3">
                {{ setting('blog_title', 'Sydney Printing & Signage Guides') }}
            </h1>
            <p class="text-sm sm:text-base text-slate-600 max-w-3xl leading-relaxed">
                {{ setting('blog_subtitle', 'Practical, authoritative advice on Australian paper sizes, outdoor durability in Sydney’s climate, shopfront cost breakdowns, and file setup guidelines.') }}
            </p>
        </div>
    </div>

    <!-- Posts Grid -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($posts as $post)
                <article class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-md transition flex flex-col group">
                    <a href="/blog/{{ $post->slug }}" class="aspect-[16/9] bg-slate-100 overflow-hidden block">
                        <img src="{{ $post->cover_image }}" alt="{{ $post->title }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                    </a>
                    <div class="p-6 flex-1 flex flex-col justify-between space-y-4">
                        <div>
                            <div class="flex items-center gap-2 text-[11px] text-slate-400 mb-2">
                                <span>{{ $post->published_at ? $post->published_at->format('d M Y') : 'Recent' }}</span>
                                <span>•</span>
                                <span>{{ $post->read_time }}</span>
                            </div>
                            <h2 class="text-lg font-bold text-slate-900 group-hover:text-brand-600 transition mb-2">
                                <a href="/blog/{{ $post->slug }}">{{ $post->title }}</a>
                            </h2>
                            <p class="text-xs text-slate-600 leading-relaxed line-clamp-3">
                                {{ $post->excerpt }}
                            </p>
                        </div>
                        <div class="pt-4 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-[11px] font-semibold text-slate-500">{{ $post->author }}</span>
                            <a href="/blog/{{ $post->slug }}" class="text-xs font-bold text-brand-600 hover:underline">
                                Read Guide &rarr;
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>

</x-layouts.app>
