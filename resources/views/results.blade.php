<x-layout>
    <x-page-heading>Results</x-page-heading>

    <div class="space-y-6">
        @forelse ($jobs ?? collect() as $job)
            <x-job-card-wide :job="$job" />
        @empty
            <div class="text-center py-8">Keine Jobs gefunden.</div>
        @endforelse
    </div>
</x-layout>
