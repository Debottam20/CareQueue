<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Notifications\PatientAccountDeletedNotification;
use App\Notifications\PatientProfileUpdatedNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile form.
     */
    public function edit(Request $request): View
    {
        $user = $request->user();

        return view('profile.edit', [
            'user' => $user,
            'patient' => $user->isPatient() ? $user->patient : null,
        ]);
    }

    /**
     * Update the user's profile information.
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $user->fill($request->safe()->only(['name', 'email']));

        if ($user->isDirty('email')) {
            $user->email_verified_at = null;
        }

        $user->save();

        if ($user->isPatient() && $user->patient) {
            $user->patient->update([
                'email' => $user->email,
                'phone' => $request->validated('phone'),
            ]);

            try {
                $user->load('patient');
                $user->notify(new PatientProfileUpdatedNotification());
            } catch (\Exception $e) {
                \Log::error('Failed to send profile updated notification: '.$e->getMessage());
            }
        }

        return Redirect::route('profile.edit')->with('status', 'profile-updated');
    }

    /**
     * Delete the user's account.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        if ($user->isPatient()) {
            try {
                $user->notify(new PatientAccountDeletedNotification());
            } catch (\Exception $e) {
                \Log::error('Failed to send account deleted notification: '.$e->getMessage());
            }
        }

        Auth::logout();

        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
