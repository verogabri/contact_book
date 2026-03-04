<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Business') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">

                    <div class=" flex justify-end mb-4">
                        <a href="{{ route('business.create') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            New Business
                        </a>
                    </div>

                    <table class="table-auto w-full border-separate border-spacing-0">
                        <thead>
                            <tr>
                                <th class="px-4 py-2">Name</th>
                                <th class="px-4 py-2">Contact</th>
                                <th class="px-4 py-2">Categories</th>
                                <th class="px-4 py-2">People Count</th>
                                <th class="px-4 py-2">Tags</th>

                                <th class="px-4 py-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($businesses as $business)
                                <tr>
                                    <td class="border px-4 py-2">
                                        <a href="{{ route('business.view', $business->id) }}" class="text-blue-500 hover:text-blue-700">
                                        {{ $business->business_name }}</a>
                                    </td>
                                    <td class="border px-4 py-2">{{ $business->contact_email }}</td>
                                    <td class="border px-4 py-2">
                                        @foreach ($business->categories as $category)
                                            <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-gray-700 mr-2 mb-2">{{ $category->category_name }}</span>
                                        @endforeach
                                    <td class="border px-4 py-2 text-right">
                                        {{ ($business->people_count > 0) ? $business->people_count : '' }}
                                    </td>
                                    <td class="border px-4 py-2 ">
                                        @foreach ($business->tags as $tag)
                                            <span class="inline-block bg-gray-200 rounded-full px-3 py-1 text-sm font-semibold text-gray-700 mr-2 mb-2">{{ $tag->tag_name }}</span>
                                        @endforeach  
                                    </td>
                                    <td class="border px-4 py-2">
                                         
                                        <div class="flex space-x-2">
                                            <a href="{{ route('business.edit', $business->id) }}" class="text-blue-500 hover:text-blue-700">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-6">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0 1 15.75 21H5.25A2.25 2.25 0 0 1 3 18.75V8.25A2.25 2.25 0 0 1 5.25 6H10" />
                                                </svg>

                                            </a>

                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                    <div class="mt-4">
                        {{ $businesses->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
