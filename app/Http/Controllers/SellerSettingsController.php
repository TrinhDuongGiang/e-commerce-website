<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SellerSettingsController extends Controller
{
    public function updatePersonalInformation(Request $request)
    {
        $user = $request->user();

        abort_unless($user->role === 'seller', 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'phno' => ['required', 'string', 'max:20'],
            'address' => ['required', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($user, $validated) {
            $user->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
            ]);

            $user->info()->updateOrCreate([], [
                'phno' => $validated['phno'],
                'address' => $validated['address'],
            ]);
        });

        return redirect()
            ->route('seller.settings')
            ->with('success', 'Personal information updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        $validated = $request->validateWithBag('security', [
            'current_password' => ['required', 'current_password:seller'],
            'new_password' => [
                'required',
                'string',
                'min:8',
                'different:current_password',
            ],
        ], [
            'current_password.current_password' => 'Your current password is incorrect.',
            'new_password.min' => 'The new password must contain at least 8 characters.',
            'new_password.different' => 'The new password must be different from your current password.',
        ]);

        $request->user('seller')->update([
            'password' => Hash::make($validated['new_password']),
        ]);

        return redirect()
            ->route('seller.settings')
            ->with('success', 'Password updated successfully.');
    }
}
