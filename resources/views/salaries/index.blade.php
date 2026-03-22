<x-layout>
    <x-slot:heading>Salaries</x-slot:heading>

    <div class="space-y-12">

        <section>
            <h2 class="text-xl font-bold mb-4">Jobs up to $50,000</h2>
            <div class="space-y-6">
            @forelse($low as $job)
                <x-job-card-wide :job="$job" />
            @empty
                <p class="text-gray-400">No jobs in this category.</p>
            @endforelse
            </div>
            <div class="mt-4">
                {{ $low->links() }}
            </div>
        </section>

        <section>
            <h2 class="text-xl font-bold mb-4">Jobs $50,001 - $100,000</h2>
            <div class="space-y-6">
            @forelse($medium as $job)
                <x-job-card-wide :job="$job" />
            @empty
                <p class="text-gray-400">No jobs in this category.</p>
            @endforelse
            </div>
            <div class="mt-4">
                {{ $medium->links() }}
            </div>
        </section>

        <section>
            <h2 class="text-xl font-bold mb-4">Jobs over $100,000</h2>
            <div class="space-y-6">
            @forelse($high as $job)
                <x-job-card-wide :job="$job" />
            @empty
                <p class="text-gray-400">No jobs in this category.</p>
            @endforelse
            </div>
            <div class="mt-4">
                {{ $high->links() }}
            </div>
        </section>

    </div>
</x-layout>
