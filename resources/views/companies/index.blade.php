<x-layout>
    <x-slot:heading>Companies</x-slot:heading>

    <div class="space-y-6">
        <p class="text-sm text-gray-400">Companies that posted jobs</p>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($companies as $company)
                <a href="{{ route('companies.show', $company) }}" class="block p-4 rounded-lg bg-white/5 hover:bg-white/6 transition">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 flex-shrink-0 overflow-hidden rounded-md bg-white/10">
                            <x-employer-logo :employer="$company" class="w-full h-full object-contain" />
                        </div>

                        <div class="flex-1 min-w-0">
                            <h3 class="text-lg font-semibold text-white truncate">{{ $company->name }}</h3>
                            @if(!empty($company->location))
                                <p class="text-sm text-gray-400 truncate">{{ $company->location }}</p>
                            @endif
                        </div>

                        <div class="text-right">
                            <div class="text-sm font-medium text-white">{{ $company->jobs_count ?? 0 }}</div>
                            <div class="text-xs text-gray-400">jobs</div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="pt-6">
            {{ $companies->links() }}
        </div>
    </div>
</x-layout>
