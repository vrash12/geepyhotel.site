{{-- resources/views/auth/register.blade.php --}}
<x-guest-layout>
    <div class="min-h-screen grid grid-cols-1 lg:grid-cols-2">
        {{-- Left: hotel hero / brand --}}
        <div class="hidden lg:block relative bg-neutral-900">
            <img
                src="https://images.unsplash.com/photo-1551882547-ff40c63fe5fa?q=80&w=1860&auto=format&fit=crop"
                alt="Hotel lobby"
                class="absolute inset-0 h-full w-full object-cover"
            />
            <div class="absolute inset-0 bg-black/40"></div>

            <div class="relative z-10 h-full flex flex-col justify-end p-10 text-white">
                <div class="mb-8">
                    <div class="inline-flex items-center gap-2 text-lg font-semibold">
                        <span class="text-2xl">🏨</span>
                        <span>{{ config('app.name', 'Geepy Hotel') }}</span>
                    </div>
                    <h1 class="mt-4 text-3xl font-semibold tracking-tight">Create your guest account</h1>
                    <p class="mt-2 text-white/80 max-w-xl">
                        Book faster, view reservations, and receive exclusive offers tailored for you.
                    </p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm text-white/90">
                    <div class="flex items-center gap-2"><span>🛏️</span> Premium bedding</div>
                    <div class="flex items-center gap-2"><span>📶</span> Fast Wi-Fi</div>
                    <div class="flex items-center gap-2"><span>🥐</span> Breakfast options</div>
                    <div class="flex items-center gap-2"><span>🕒</span> 24/7 front desk</div>
                    <div class="flex items-center gap-2"><span>🏊</span> Pool & gym</div>
                    <div class="flex items-center gap-2"><span>🅿️</span> Free parking</div>
                </div>

                <div class="mt-8 text-white/80 text-sm">
                    📞 +63 2 1234 5678 · ✉️ reservations@geepyhotel.test
                </div>
            </div>
        </div>

        {{-- Right: registration form --}}
        <div class="flex items-center justify-center py-12 px-6 lg:px-10 bg-gradient-to-b from-white to-slate-50">
            <div class="w-full max-w-xl">
                <div class="text-center mb-8">
                    <a href="{{ url('/') }}" class="inline-flex items-center gap-2 font-semibold text-gray-900">
                        <span class="text-2xl">🏨</span>
                        <span>{{ config('app.name', 'Geepy Hotel') }}</span>
                    </a>
                    <h2 class="mt-4 text-2xl font-semibold tracking-tight">Let’s set up your profile</h2>
                    <p class="text-sm text-gray-500">
                        Already have an account?
                        <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">Log in</a>
                    </p>
                </div>

                <div class="bg-white/80 backdrop-blur border border-slate-200 rounded-2xl shadow p-6">
                    <form method="POST" action="{{ route('register') }}" class="space-y-6">
                        @csrf

                        {{-- Hidden: default to guest role --}}
                        <input type="hidden" name="role" value="guest">

                        {{-- Section: Personal Information --}}
                        <div>
                            <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500">Personal information</h3>
                            <div class="mt-3 grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="md:col-span-2">
                                    <x-input-label for="name" :value="__('Full name')" />
                                    <x-text-input id="name" class="mt-1 block w-full" type="text" name="name"
                                                  :value="old('name')" required autofocus autocomplete="name" />
                                    <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="dob" :value="__('Date of birth')" />
                                    <x-text-input id="dob" class="mt-1 block w-full" type="date" name="dob"
                                                  :value="old('dob')"
                                                  max="{{ now()->subYears(18)->toDateString() }}" />
                                    <x-input-error :messages="$errors->get('dob')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="nationality" :value="__('Nationality')" />
                                    <x-text-input id="nationality" class="mt-1 block w-full" type="text" name="nationality"
                                                  :value="old('nationality')" placeholder="e.g., Filipino" />
                                    <x-input-error :messages="$errors->get('nationality')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        {{-- Section: Contact Details --}}
                        <div>
                            <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500">Contact details</h3>
                            <div class="mt-3 grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <x-input-label for="email" :value="__('Email address')" />
                                    <x-text-input id="email" class="mt-1 block w-full" type="email" name="email"
                                                  :value="old('email')" required autocomplete="username" />
                                    <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="phone" :value="__('Mobile number')" />
                                    <x-text-input id="phone" class="mt-1 block w-full" type="tel" name="phone"
                                                  :value="old('phone')" placeholder="+63 9xx xxx xxxx" required />
                                    <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        {{-- Section: Address --}}
                        <div>
                            <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500">Address</h3>
                            <div class="mt-3 grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="md:col-span-2">
                                    <x-input-label for="address_line1" :value="__('Address line 1')" />
                                    <x-text-input id="address_line1" class="mt-1 block w-full" type="text" name="address_line1"
                                                  :value="old('address_line1')" placeholder="Street, building, house no." />
                                    <x-input-error :messages="$errors->get('address_line1')" class="mt-2" />
                                </div>

                                <div class="md:col-span-2">
                                    <x-input-label for="address_line2" :value="__('Address line 2 (optional)')" />
                                    <x-text-input id="address_line2" class="mt-1 block w-full" type="text" name="address_line2"
                                                  :value="old('address_line2')" placeholder="Barangay, suite, unit" />
                                    <x-input-error :messages="$errors->get('address_line2')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="city" :value="__('City')" />
                                    <x-text-input id="city" class="mt-1 block w-full" type="text" name="city"
                                                  :value="old('city')" />
                                    <x-input-error :messages="$errors->get('city')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="state" :value="__('State/Province')" />
                                    <x-text-input id="state" class="mt-1 block w-full" type="text" name="state"
                                                  :value="old('state')" />
                                    <x-input-error :messages="$errors->get('state')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="postal_code" :value="__('Postal code')" />
                                    <x-text-input id="postal_code" class="mt-1 block w-full" type="text" name="postal_code"
                                                  :value="old('postal_code')" />
                                    <x-input-error :messages="$errors->get('postal_code')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="country" :value="__('Country')" />
                                    <select id="country" name="country"
                                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:ring-indigo-500 focus:border-indigo-500">
                                        @php $c = old('country', 'Philippines'); @endphp
                                        @foreach(['Philippines','Singapore','Malaysia','Japan','Australia','United States','United Kingdom','Canada'] as $opt)
                                            <option value="{{ $opt }}" @selected($c===$opt)>{{ $opt }}</option>
                                        @endforeach
                                    </select>
                                    <x-input-error :messages="$errors->get('country')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        {{-- Section: Security --}}
                        <div>
                            <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-500">Security</h3>
                            <div class="mt-3 grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <x-input-label for="password" :value="__('Password')" />
                                    <x-text-input id="password" class="mt-1 block w-full" type="password" name="password"
                                                  required autocomplete="new-password" />
                                    <p class="mt-1 text-xs text-gray-500">Use at least 8 characters.</p>
                                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                                </div>

                                <div>
                                    <x-input-label for="password_confirmation" :value="__('Confirm password')" />
                                    <x-text-input id="password_confirmation" class="mt-1 block w-full" type="password"
                                                  name="password_confirmation" required autocomplete="new-password" />
                                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                                </div>
                            </div>
                        </div>

                        {{-- Terms --}}
                        <div class="flex items-start gap-3">
                            <input id="terms" type="checkbox"
                                   class="mt-1 rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" required>
                            <label for="terms" class="text-sm text-gray-600">
                                I agree to the <a href="#" class="text-indigo-600 hover:underline">Terms</a> and
                                <a href="#" class="text-indigo-600 hover:underline">Privacy Policy</a>.
                            </label>
                        </div>

                        {{-- Submit --}}
                        <div class="pt-1 flex items-center justify-between">
                            <a class="text-sm text-gray-600 hover:text-gray-900 underline"
                               href="{{ route('login') }}">
                                {{ __('Already registered?') }}
                            </a>

                            <x-primary-button class="ms-4">
                                {{ __('Create account') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>

                <p class="mt-6 text-center text-xs text-gray-500">
                    You can update these details anytime in your profile.
                </p>
            </div>
        </div>
    </div>
</x-guest-layout>
