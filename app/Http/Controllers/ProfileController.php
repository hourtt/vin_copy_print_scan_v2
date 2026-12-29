<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use App\Support\CambodianPhoneNumber;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $user = $request->user()->load('connectedAccounts');

        $recentInquiryCount = $user->inquiries()->count();

        return view('profile.edit', [
            'user' => $user,
            'recentInquiryCount' => $recentInquiryCount,
        ]);
    }

    public function update(ProfileUpdateRequest $request)
    {
        $user = $request->user();

        $user->fill($request->validated());

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully!',
                'user' => [
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email,
                    'phone_number' => $user->phone_number,
                ],
            ]);
        }

        // Flash which inline field (if any) was just saved.
        // The Blade template reads session('inline_field') to decide
        // whether to show the in-page toast vs. the modal success message.
        $inlineField = $request->input('inline_field'); // 'name' | 'email' | null

        return Redirect::route('profile.edit')
            ->with('status', 'profile-updated')
            ->with('inline_field', $inlineField);
    }

    public function updateField(Request $request, string $field)
    {
        $user = $request->user();

        // Determine validation rules based on which field group is being saved
        $rules = match ($field) {
            // Put several inputs (<input name="first_name">, <input name="last_name">) in one section when they're edited and saved together, with one Save button
            'name' => [
                'first_name' => ['required', 'string', 'max:255'],
                'last_name' => ['required', 'string', 'max:255'],
            ],
            // Put one input in a section when it's saved on its own 
            'email' => [
                'email' => [
                    'required',
                    'string',
                    'lowercase',
                    'email',
                    'max:255',
                    Rule::unique('users')->ignore($user->id),
                ],
            ],
            // Put one input in a section when it's saved on its own 
            'phone_number' => [
                'phone_number' => [
                    'required',
                    'string',
                    'regex:/^\+855[1-9]\d{7,8}$/',
                ],
            ],
            default => abort(422, 'Unknown field group.'),
        };

        if ($field === 'phone_number' && $request->has('phone_number')) {
            $request->merge([
                'phone_number' => CambodianPhoneNumber::normalize($request->input('phone_number')),
            ]);
        }

        $validated = $request->validate($rules, [
            'phone_number.regex' => 'Please enter a valid Cambodian phone number (for example, 012 345 678).',
        ]);

        $user->fill($validated);

        // Reset email verification if the address changed
        if ($field === 'email' && $user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Profile updated successfully!',
                'user' => [
                    'first_name' => $user->first_name,
                    'last_name' => $user->last_name,
                    'email' => $user->email,
                    'phone_number' => $user->phone_number,
                ],
            ]);
        }

        return Redirect::route('profile.edit')
            ->with('status', 'profile-updated')
            ->with('inline_field', $field);
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasPassword()) {
            $request->validateWithBag('userDeletion', [
                'password' => ['required', 'current_password'],
            ]);
        } else {
            $request->validateWithBag('userDeletion', [
                'confirm_email' => ['required', 'email', Rule::in([$user->email])],
            ], [
                'confirm_email.in' => 'Please enter your exact account email address to confirm deletion.',
            ]);
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
