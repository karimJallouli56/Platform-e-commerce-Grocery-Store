<!-- resources/views/profile/edit.blade.php -->
<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        {{ __('Profile') }}
    </h2>
</x-slot>


<h2 class="text-2xl font-semibold text-gray-800 mb-6">Account</h2>

<form method="POST" action="{{ route('profile.update') }}">
    @csrf
    @method('PATCH')

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <!-- User Name -->
        <div>
            <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
            <input id="username" name="username" type="text"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
                value="{{ old('username', $user->username) }}" required autofocus>
        </div>
        <!-- First Name -->
        <div>
            <label for="firstName" class="block text-sm font-medium text-gray-700">First Name</label>
            <input id="firstName" name="firstName" type="text"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
                value="{{ old('firstName', $user->firstName) }}" required autofocus>
        </div>

        <!-- Last Name -->
        <div>
            <label for="lastName" class="block text-sm font-medium text-gray-700">Last Name</label>
            <input id="lastName" name="lastName" type="text"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
                value="{{ old('lastName', $user->lastName) }}" required>
        </div>

        <!-- Email -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <div class="flex items-center justify-center">
                <input id="email" name="email" type="email"
                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
                    value="{{ old('email', $user->email) }}" required> @if ($user->email_verified_at)
                        <span
                            class="ml-2 inline-block bg-green-100 text-green-800 text-xs font-medium px-2 py-0.5 rounded-full">
                            Verified
                        </span>
                    @else
                    <a href="{{ route('verification.notice') }}">
                        <span class="ml-2 inline-block bg-freshGreen text-white text-xs font-medium px-2 py-2.5 rounded-md">
                            Verify
                        </span>
                    </a>
                @endif
            </div>
        </div>

        <!-- Phone -->
        <div>
            <label for="phone" class="block text-sm font-medium text-gray-700">Phone</label>
            <input id="phone" name="phone" type="text"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
                value="{{ old('phone', $user->accountInformation->phone ?? '') }}">
        </div>

        <!-- Gender -->
        <div>
            <label for="gender" class="block text-sm font-medium text-gray-700">Gender</label>
            <select id="gender" name="gender"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm">
                <option value="">-- Select --</option>
                <option value="male" {{ old('gender', $user->accountInformation->gender ?? '') == 'male' ? 'selected' : '' }}>Male</option>
                <option value="female" {{ old('gender', $user->accountInformation->gender ?? '') == 'female' ? 'selected' : '' }}>Female</option>
                <option value="other" {{ old('gender', $user->accountInformation->gender ?? '') == 'other' ? 'selected' : '' }}>Other</option>
            </select>
        </div>

        <!-- Date of Birth -->
        <div>
            <label for="dob" class="block text-sm font-medium text-gray-700">Date of Birth</label>
            <input id="dob" name="dob" type="date"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
                value="{{ old('dob', $user->accountInformation->dob ?? '') }}">
        </div>

        <!-- Address -->
        <div>
            <label for="address" class="block text-sm font-medium text-gray-700">Address</label>
            <input id="address" name="address" type="text"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
                value="{{ old('address', $user->accountInformation->address ?? '') }}">
        </div>

        <!-- Country -->
        <div>
            <label for="country" class="block text-sm font-medium text-gray-700">Country</label>
            <input id="country" name="country" type="text"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
                value="{{ old('country', $user->accountInformation->country ?? '') }}">
        </div>

        <!-- State -->
        <div>
            <label for="state" class="block text-sm font-medium text-gray-700">State</label>
            <input id="state" name="state" type="text"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
                value="{{ old('state', $user->accountInformation->state ?? '') }}">
        </div>

        <!-- City -->
        <div>
            <label for="city" class="block text-sm font-medium text-gray-700">City</label>
            <input id="city" name="city" type="text"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
                value="{{ old('city', $user->accountInformation->city ?? '') }}">
        </div>

        <!-- Postal Code -->
        <div>
            <label for="postal_code" class="block text-sm font-medium text-gray-700">Postal Code</label>
            <input id="postal_code" name="postal_code" type="text"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm"
                value="{{ old('postal_code', $user->accountInformation->postal_code ?? '') }}">
        </div>
    </div>

    <!-- Save Button -->
    <div class="pt-6">
        <button type="submit"
            class="w-full sm:w-40 px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition duration-200">
            Save
        </button>
    </div>
</form>