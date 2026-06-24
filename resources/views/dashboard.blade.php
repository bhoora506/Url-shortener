<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }} <span class="text-sm font-normal text-gray-500 ml-2">Role: {{ auth()->user()->role }}</span>
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            <!-- Notifications -->
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('success') }}</span>
                </div>
            @endif
            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <span class="block sm:inline">{{ session('error') }}</span>
                </div>
            @endif
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Create Short URL Form -->
                @if(!auth()->user()->isSuperAdmin())
                <div class="p-6 bg-white border-b border-gray-200 shadow-sm sm:rounded-lg">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Create Short URL</h3>
                    <form method="POST" action="{{ route('short_url.store') }}" class="space-y-4">
                        @csrf
                        <div>
                            <x-input-label for="original_url" :value="__('Original URL')" />
                            <x-text-input id="original_url" class="block mt-1 w-full" type="url" name="original_url" placeholder="https://example.com" required />
                        </div>
                        <x-primary-button>
                            {{ __('Shorten URL') }}
                        </x-primary-button>
                    </form>
                </div>
                @endif

                <!-- Invite User Form -->
                @if(auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
                <div class="p-6 bg-white border-b border-gray-200 shadow-sm sm:rounded-lg">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Invite User</h3>
                    <form method="POST" action="{{ route('invite.store') }}" class="space-y-4">
                        @csrf
                        @if(auth()->user()->isSuperAdmin())
                            <div>
                                <x-input-label for="company_name" :value="__('New Company Name')" />
                                <x-text-input id="company_name" class="block mt-1 w-full" type="text" name="company_name" required />
                            </div>
                        @endif
                        
                        <div>
                            <x-input-label for="name" :value="__('Name')" />
                            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" required />
                        </div>
                        
                        <div>
                            <x-input-label for="email" :value="__('Email')" />
                            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" required />
                        </div>
                        
                        <div>
                            <x-input-label for="password" :value="__('Password')" />
                            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required />
                        </div>
                        
                        <div>
                            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
                            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required />
                        </div>
                        
                        @if(auth()->user()->isAdmin())
                        <div>
                            <x-input-label for="role" :value="__('Role')" />
                            <select id="role" name="role" class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" required>
                                <option value="Admin">Admin</option>
                                <option value="Member">Member</option>
                            </select>
                        </div>
                        @endif

                        <x-primary-button>
                            {{ __('Send Invite') }}
                        </x-primary-button>
                    </form>
                </div>
                @endif
            </div>

            <!-- List Short URLs -->
            <div class="p-6 bg-white border-b border-gray-200 shadow-sm sm:rounded-lg">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Generated Short URLs</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Original URL</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Short Link</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Created By</th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Company</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($urls as $url)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    <a href="{{ $url->original_url }}" target="_blank" class="text-indigo-600 hover:text-indigo-900">{{ Str::limit($url->original_url, 50) }}</a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ url($url->short_code) }}" target="_blank" class="text-indigo-600 hover:text-indigo-900">{{ url($url->short_code) }}</a>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $url->user->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $url->company->name ?? 'N/A' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($urls->isEmpty())
                    <p class="mt-4 text-sm text-gray-500 italic text-center">No short URLs found in your view.</p>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
