<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('profile.complete', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $this->validated($request, $user);
        $data['profile_completed_at'] = now();

        $user->update($data);

        return redirect()->route('home')->with('status', 'Thanks — you\'re all set.');
    }

    public function show(Request $request): View
    {
        return view('profile.show', ['user' => $request->user()]);
    }

    public function save(Request $request): RedirectResponse
    {
        $user = $request->user();
        $data = $this->validated($request, $user);

        $user->update($data);

        return redirect()->route('profile.show')->with('status', 'Profile updated.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, $user): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'email' => ['required', 'email', 'max:255', Rule::unique('quote_customers', 'email')->ignore($user->id)],
            'address' => ['nullable', 'string', 'max:500'],
        ]);
    }
}
