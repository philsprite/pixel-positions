<x-layout>
    <x-slot:heading>Career Overview</x-slot:heading>

    <div class="space-y-16">
        @foreach($categories as $category)
            <section>
                <h2 class="text-2xl font-bold mb-4">{{ $category }}</h2>

                @if(isset($tagsByCategory[$category]) && $tagsByCategory[$category]->count() > 0)
                    <div class="mb-4">
                        <span class="font-semibold text-gray-300">Popular Skills:</span>
                        @foreach($tagsByCategory[$category] as $tag => $count)
                            <span class="inline-block bg-indigo-600 text-white text-xs px-2 py-1 rounded mr-2 mb-2">
                                {{ $tag }} ({{ $count }})
                            </span>
                        @endforeach
                    </div>
                @endif

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($jobsByCategory[$category] ?? [] as $job)
                        <x-job-card-wide :job="$job" />
                    @empty
                        <p class="text-gray-400">No jobs available in this category.</p>
                    @endforelse
                </div>
            </section>
        @endforeach
    </div>
</x-layout>
