<x-layout>
    <x-page-heading>New Job</x-page-heading>

    <x-forms.form method="POST" action="/jobs">
        <x-forms.input name="title" label="Title" placeholder="CEO" required />
        <x-forms.input name="salary" label="Salary" placeholder="100000" required />
        <x-forms.input name="description" label="Description" placeholder="Job description..." type="textarea" />
        <x-forms.input name="location" label="Location" placeholder="Remote" required />

        <x-forms.select label="Schedule" name="schedule">
            <option>Part-time</option>
            <option>Full-time</option>
        </x-forms.select>

        <x-forms.input name="url" label="URL" placeholder="https://example.com/apply" />
        <x-forms.checkbox name="featured" label="Feature this job?" />
        <x-forms.select label="Category" name="category">
            <option>Web Development</option>
            <option>Graphic Development</option>
            <option>Embedded</option>
            <option>Management</option>
            <option>AI/ML</option>
            <option>DevOps</option>
            <option>Other</option>
        </x-forms.select>

        <x-forms.divider />

        <x-forms.input name="tags" label="Tags" placeholder="Laravel, PHP, JavaScript" required />

        <x-forms.button>Post Job</x-forms.button>
    </x-forms.form>
</x-layout>