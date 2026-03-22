<x-layout>
    <div class="max-w-4xl mx-auto p-6 space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <x-section-heading>
                    {{ $job->title }}
                </x-section-heading>
                <p class="text-gray-200 mt-1">From ${{ $job->salary }}</p>
                <p class="text-gray-400 mt-4"> {{  $job->location }}</p>
                <p class="text-gray-300 mt-4"> {{  $job->description }}</p>

                <div class="mt-4 flex gap-2">
                    @foreach ($job->tags as $tag)
                        <x-tag :tag="$tag" />
                    @endforeach
                </div>
            </div>
            <div>
                <x-employer-logo :employer="$job->employer" width="150" />
                    <p class="text-sm text-gray-500 mt-2">{{ $job->employer->name }}</p>
            </div>
        </div>
        @can('update', $job)
    <p class="mt-6">
        <a href="{{ route('jobs.edit', $job) }}" class="inline-block rounded bg-indigo-600 px-3 py-1 text-white">Edit Job</a>
    </p>
@endcan

    </div>
</x-layout>