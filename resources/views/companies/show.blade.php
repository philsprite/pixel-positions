<x-layout>
    <x-slot:heading>{{ $company->name }}</x-slot:heading>

    <div class="space-y-6">

        <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6 bg-white/5 p-6 rounded-lg">
            <div class="w-24 h-24 flex-shrink-0 overflow-hidden rounded-md bg-white/10">
                <x-employer-logo :employer="$company" class="w-full h-full object-contain" />
            </div>

            <div class="flex-1 min-w-0">
                <h2 class="text-2xl font-bold text-white">{{ $company->name }}</h2>

                @if(!empty($company->location))
                    <p class="text-sm text-gray-400 mt-1">{{ $company->location }}</p>
                @endif

                <div class="mt-3 text-sm text-gray-400">{{ $company->jobs_count ?? 0 }} jobs posted</div>
            </div>
        </div>

        <section>
            <x-section-heading>
                Jobs at {{ $company->name }}
            </x-section-heading>

            <div class="mt-6 space-y-6">
                @forelse($jobs as $job)
                    <x-job-card-wide :$job />
                @empty
                    <p class="text-gray-400 text-sm">This company has not posted any jobs yet.</p>
                @endforelse
            </div>

            <div class="pt-6">
                {{ $jobs->links() }}
            </div>
        </section>

    </div>
</x-layout>
