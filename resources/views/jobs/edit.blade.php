<x-layout>
    <x-slot:heading>
        Edit Job: {{ $job->title }}
    </x-slot:heading>

    <form method="POST" action="{{ route('jobs.update', $job) }}">
        @csrf
        @method('PATCH')

        <div class="space-y-16">
            <div class="pb-12">
                <div class="mt-10 grid grid-cols-1 gap-x-6 gap-y-12 sm:grid-cols-6">

                    <div class="sm:col-span-4">
                        <label for="title" class="block text-sm font-medium text-white">Title</label>
                        <div class="mt-2">
                            <input id="title" name="title" type="text" placeholder="Job Title"
                                   value="{{ old('title', $job->title) }}"
                                   class="block w-full rounded-md bg-white/5 py-1.5 px-3 text-base text-white placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 sm:text-sm"
                                   required />
                            @error('title')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="sm:col-span-4">
                        <label for="salary" class="block text-sm font-medium text-white">Salary</label>
                        <div class="mt-2">
                            <input id="salary" name="salary" type="text" placeholder="45000"
                                   value="{{ old('salary', $job->salary) }}"
                                   class="block w-full rounded-md bg-white/5 py-1.5 px-3 text-base text-white placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 sm:text-sm"
                                   required />
                            @error('salary')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="sm:col-span-6">
                        <label for="description" class="block text-sm font-medium text-white">Description</label>
                        <div class="mt-2">
                            <textarea id="description" name="description" rows="4"
                                      placeholder="Job description..."
                                      class="block w-full rounded-md bg-white/5 py-1.5 px-3 text-base text-white placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 sm:text-sm">{{ old('description', $job->description) }}</textarea>
                            @error('description')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="sm:col-span-3">
                        <label for="location" class="block text-sm font-medium text-white">Location</label>
                        <div class="mt-2">
                            <input id="location" name="location" type="text" placeholder="Remote"
                                   value="{{ old('location', $job->location) }}"
                                   class="block w-full rounded-md bg-white/5 py-1.5 px-3 text-base text-white placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 sm:text-sm"
                                   required />
                            @error('location')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="sm:col-span-3">
                        <label for="schedule" class="block text-sm font-medium text-white">Schedule</label>
                        <div class="mt-2">
                            <select id="schedule" name="schedule"
                                    class="block w-full rounded-md bg-white/5 py-1.5 px-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 sm:text-sm">
                                <option value="Full-time" @selected(old('schedule', $job->schedule) === 'Full-time')>Full-time</option>
                                <option value="Part-time" @selected(old('schedule', $job->schedule) === 'Part-time')>Part-time</option>
                            </select>
                            @error('schedule')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="sm:col-span-6">
                        <label for="url" class="block text-sm font-medium text-white">URL</label>
                        <div class="mt-2">
                            <input id="url" name="url" type="text" placeholder="https://example.com/apply"
                                   value="{{ old('url', $job->url) }}"
                                   class="block w-full rounded-md bg-white/5 py-1.5 px-3 text-base text-white placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 sm:text-sm" />
                            @error('url')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="sm:col-span-6">
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="featured" value="1" @checked(old('featured', $job->featured))>
                            <span class="text-white text-sm font-medium">Featured</span>
                        </label>
                    </div>

                    <div class="sm:col-span-6">
                        <label for="category" class="block text-sm font-medium text-white">Category</label>
                        <div class="mt-2">
                            <select id="category" name="category"
                                    class="block w-full rounded-md bg-white/5 py-1.5 px-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 sm:text-sm">
                                <option value="Web Development" @selected(old('category', $job->category) === 'Web Development')>Web Development</option>
                                <option value="Graphic Development" @selected(old('category', $job->category) === 'Graphic Development')>Graphic Development</option>
                                <option value="Embedded" @selected(old('category', $job->category) === 'Embedded')>Embedded</option>
                                <option value="Management" @selected(old('category', $job->category) === 'Management')>Management</option>
                                <option value="AI/ML" @selected(old('category', $job->category) === 'AI/ML')>AI/ML</option>
                                <option value="DevOps" @selected(old('category', $job->category) === 'DevOps')>DevOps</option>
                                <option value="Other" @selected(old('category', $job->category) === 'Other')>Other</option>
                            </select>
                            @error('category')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="sm:col-span-6">
                        <label for="tags" class="block text-sm font-medium text-white">Tags</label>
                        <div class="mt-2">
                            <input id="tags" name="tags" type="text" placeholder="Laravel, PHP, JavaScript"
                                   value="{{ old('tags', $job->tags->pluck('name')->implode(', ')) }}"
                                   class="block w-full rounded-md bg-white/5 py-1.5 px-3 text-base text-white placeholder:text-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500 sm:text-sm" />
                            @error('tags')
                                <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="mt-6 flex items-center justify-between gap-x-6 border-t border-white/10 pt-6 pr-6">
            <div class="flex items-center">
            </div>

            <div class="flex items-center gap-x-6">
                <a href="{{ route('jobs.show', $job) }}" type="button" class="text-sm font-semibold text-white">Cancel</a>
                <button type="submit" class="rounded-md bg-indigo-500 px-3 py-2 text-sm font-semibold text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-500">
                    Update
                </button>
            </div>
        </div>
    </form>

    <div class="mt-6">
        <form method="POST" action="{{ route('jobs.destroy', $job) }}" onsubmit="return confirm('Are you sure you want to delete this job?');">
            @csrf
            @method('DELETE')

            <button type="submit" class="text-red-500 text-sm font-bold">
                Delete
            </button>
        </form>
    </div>
</x-layout>
