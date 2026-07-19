@extends('layouts.app')

@section('title', 'Complete your profile')

@section('content')
    <div class="mx-auto max-w-lg">
        <h1 class="q-headline text-2xl font-semibold sm:text-3xl" style="color:var(--moss);">One last step</h1>
        <p class="mt-2 text-sm" style="color:var(--ink-soft);">
            Tell us how a nursery can reach you before you start browsing — this is sent along with any inquiry you send to a seller.
        </p>

        @if ($errors->any())
            <div class="mt-6 rounded-xl p-4 text-sm" style="background:#FBEAE7; color:#B4483A;">
                <ul class="list-inside list-disc">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('profile.complete.store') }}" class="q-card mt-6 flex flex-col gap-4 p-6 sm:p-8">
            @csrf

            <div>
                <label for="name" class="mb-1.5 block text-sm font-medium" style="color:var(--ink);">Full name</label>
                <input type="text" name="name" id="name" required value="{{ old('name', $user->name) }}"
                       class="w-full rounded-lg border-0 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2"
                       style="background:var(--paper); color:var(--ink); --tw-ring-color:var(--moss);">
            </div>

            <div>
                <label for="phone" class="mb-1.5 block text-sm font-medium" style="color:var(--ink);">Phone number</label>
                <input type="tel" name="phone" id="phone" required value="{{ old('phone', $user->phone) }}"
                       class="w-full rounded-lg border-0 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2"
                       style="background:var(--paper); color:var(--ink); --tw-ring-color:var(--moss);">
            </div>

            <div>
                <label for="email" class="mb-1.5 block text-sm font-medium" style="color:var(--ink);">Email</label>
                <input type="email" name="email" id="email" required value="{{ old('email', $user->email) }}"
                       class="w-full rounded-lg border-0 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2"
                       style="background:var(--paper); color:var(--ink); --tw-ring-color:var(--moss);">
            </div>

            <div>
                <label for="address" class="mb-1.5 block text-sm font-medium" style="color:var(--ink);">
                    Address <span class="font-normal" style="color:var(--ink-soft);">(optional)</span>
                </label>
                <input type="text" name="address" id="address" value="{{ old('address', $user->address) }}"
                       class="w-full rounded-lg border-0 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2"
                       style="background:var(--paper); color:var(--ink); --tw-ring-color:var(--moss);">
            </div>

            <button type="submit" class="q-btn-primary mt-2 rounded-full px-6 py-2.5 text-sm font-semibold">
                Continue
            </button>
        </form>
    </div>
@endsection
