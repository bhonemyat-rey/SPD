@extends('layouts.admin', [
    'title' => 'My Account',
    'kicker' => 'Account / Security',
    'heading' => 'Administrator Account',
])

@section('content')
    <div class="grid grid-cols-1 gap-8 lg:grid-cols-2">
        <!-- Update Name & Email -->
        <section class="border border-[#333333] bg-[#1A1A1A] p-6 sm:p-8">
            <h2 class="border-b border-[#333333] pb-4 font-mono-meta text-xs tracking-[0.18em] uppercase text-[#C6FF4D]">
                Account Details
            </h2>

            <form method="POST" action="{{ route('admin.account.profile.update') }}" class="mt-6 space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="account-name" class="block font-mono-meta text-[11px] uppercase text-[#A3A3A3]">Name</label>
                    <input
                        id="account-name"
                        type="text"
                        name="name"
                        required
                        value="{{ old('name', $user->name) }}"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="account-email" class="block font-mono-meta text-[11px] uppercase text-[#A3A3A3]">Login Email</label>
                    <input
                        id="account-email"
                        type="email"
                        name="email"
                        required
                        value="{{ old('email', $user->email) }}"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>

                <button type="submit" class="btn-editorial btn-editorial-primary px-6 py-3 font-mono-meta text-xs font-semibold uppercase">
                    Update Account
                </button>
            </form>
        </section>

        <!-- Change Password -->
        <section class="border border-[#333333] bg-[#1A1A1A] p-6 sm:p-8">
            <h2 class="border-b border-[#333333] pb-4 font-mono-meta text-xs tracking-[0.18em] uppercase text-[#C6FF4D]">
                Change Password
            </h2>

            <form method="POST" action="{{ route('admin.account.password.update') }}" class="mt-6 space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="current_password" class="block font-mono-meta text-[11px] uppercase text-[#A3A3A3]">Current Password</label>
                    <input
                        id="current_password"
                        type="password"
                        name="current_password"
                        required
                        autocomplete="current-password"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="new_password" class="block font-mono-meta text-[11px] uppercase text-[#A3A3A3]">New Password (min 10 characters)</label>
                    <input
                        id="new_password"
                        type="password"
                        name="password"
                        required
                        autocomplete="new-password"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>

                <div>
                    <label for="password_confirmation" class="block font-mono-meta text-[11px] uppercase text-[#A3A3A3]">Confirm New Password</label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        class="mt-2 w-full border border-[#333333] bg-[#111111] px-4 py-3 text-sm text-[#F5F5F0] focus:border-[#C6FF4D] focus:outline-none"
                    >
                </div>

                <button type="submit" class="btn-editorial btn-editorial-outline px-6 py-3 font-mono-meta text-xs uppercase">
                    Update Password
                </button>
            </form>
        </section>
    </div>
@endsection
