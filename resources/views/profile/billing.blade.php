<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Billing Information') }}
        </h2>
    </x-slot>

    <div>
        <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8">
            <x-form-section submit="updateBilling">
                <x-slot name="title">
                    {{ __('Billing Address') }}
                </x-slot>

                <x-slot name="description">
                    {{ __('Update your account\'s billing information and address.') }}
                </x-slot>

                <x-slot name="form">
                    <form method="POST" action="{{ route('profile.billing.update') }}" class="w-full col-span-6 space-y-6">
                        @csrf
                        
                        @if (session('success'))
                            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                                <span class="block sm:inline">{{ session('success') }}</span>
                            </div>
                        @endif

                        <!-- Address -->
                        <div class="col-span-6 sm:col-span-4">
                            <x-label for="address" value="{{ __('Address') }}" />
                            <x-input id="address" type="text" class="mt-1 block w-full" name="address" value="{{ old('address', $billing->address ?? '') }}" required />
                            <x-input-error for="address" class="mt-2" />
                        </div>

                        <!-- Apartment -->
                        <div class="col-span-6 sm:col-span-4">
                            <x-label for="apartment" value="{{ __('Apartment, suite, etc. (optional)') }}" />
                            <x-input id="apartment" type="text" class="mt-1 block w-full" name="apartment" value="{{ old('apartment', $billing->apartment ?? '') }}" />
                            <x-input-error for="apartment" class="mt-2" />
                        </div>

                        <!-- City -->
                        <div class="col-span-6 sm:col-span-4">
                            <x-label for="city" value="{{ __('City') }}" />
                            <x-input id="city" type="text" class="mt-1 block w-full" name="city" value="{{ old('city', $billing->city ?? '') }}" required />
                            <x-input-error for="city" class="mt-2" />
                        </div>

                        <!-- Country -->
                        <div class="col-span-6 sm:col-span-4">
                            <x-label for="country" value="{{ __('Country') }}" />
                            <x-input id="country" type="text" class="mt-1 block w-full" name="country" value="{{ old('country', $billing->country ?? '') }}" required />
                            <x-input-error for="country" class="mt-2" />
                        </div>

                        <!-- Zip Code -->
                        <div class="col-span-6 sm:col-span-4">
                            <x-label for="zipcode" value="{{ __('Zip Code') }}" />
                            <x-input id="zipcode" type="text" class="mt-1 block w-full" name="zipcode" value="{{ old('zipcode', $billing->zipcode ?? '') }}" required />
                            <x-input-error for="zipcode" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-button>
                                {{ __('Save') }}
                            </x-button>
                        </div>
                    </form>
                </x-slot>
            </x-form-section>
        </div>
    </div>
</x-app-layout>
