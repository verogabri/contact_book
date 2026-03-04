<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('People') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    
                    <h3 class="text-lg font-semibold mb-4">Create a new person</h3>

                    <form action="{{ route('person.store') }}" method="POST">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-6 gap-6">
                            <span class="sm:col-span-3">
                                <div class="mb-4">
                                    <label for="firstname" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">First Name:</label>
                                    <input type="text" name="firstname" id="firstname" value="{{ old('firstname') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                </div>
                            </span>
                            <span class="sm:col-span-3">
                                <div class="mb-4">
                                    <label for="lastname" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Last Name:</label>
                                    <input type="text" name="lastname" id="lastname" value="{{ old('lastname') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                </div>
                            </span>
                            <span class="sm:col-span-6">
                                <div class="mb-4">
                                    <label for="email" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Email:</label>
                                    <input type="email" name="email" id="email" value="{{ old('email') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                </div>
                            </span>
                            <span class="sm:col-span-3">
                                <div class="mb-4">
                                    <label for="phone" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Phone:</label>
                                    <input type="text" name="phone" id="phone" value="{{ old('phone') }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                </div>
                            </span>

                            <span class="sm:col-span-3">
                                <div class="mb-4">
                                    <label for="business_id" class="block text-gray-700 dark:text-gray-300 font-bold mb-2">Business:</label>
                                    <select name="business_id" id="business_id" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                                        <option value="">Select a business</option>
                                        @foreach ($businesses as $business)
                                            <option value="{{ $business->id }}" @selected(old('business_id') == $business->id)>{{ $business->business_name }}</option>
                                        @endforeach
                                    </select>   
                                </div>
                            </span>
                            
                        </div>
                        
                        <h4 class="font-semibold pt-5">Tags</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-x-6 gap-y-6">
                            @foreach ($tags as $tag)
                                <span class="sm:col-span-2">
                                    <input type="checkbox" id="tag{{$tag->id}}" name="tags[]" value="{{$tag->id}}">
                                    <label for="tag{{$tag->id}}"> {{$tag->tag_name}}</label>
                                </span>
                            @endforeach
                        </div>
                        
                        <div class="flex items-center justify-between">
                            <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Create</button>
                            <a href="{{ route('person.index') }}" class="inline-block align-baseline font-bold text-sm text-blue-500 hover:text-blue-800">Back to list</a>
                        </div>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
