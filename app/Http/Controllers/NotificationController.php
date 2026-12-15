<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

/** F-ESP-03 : notifications (liste, compteur, marquage comme lue). */
class NotificationController extends Controller
{
    public function index(): View
    {
        $adherent = Auth::guard('adherent')->user();

        return view('espace.notifications', ['notifications' => $adherent->notifications()->latest('created_at')->latest('id')->paginate(20)]);
    }

    /** Appelé en fetch (en-tête X-CSRF-TOKEN) ou par formulaire classique. */
    public function marquerLue(Request $request, Notification $notification): JsonResponse|RedirectResponse
    {
        Gate::authorize('update', $notification);
        $notification->marquerLue();
        $restantes = Auth::guard('adherent')->user()->notifications()->where('lue', false)->count();

        return $request->expectsJson() ? response()->json(['non_lues' => $restantes]) : back();
    }

    public function toutMarquerLu(): RedirectResponse
    {
        Auth::guard('adherent')->user()->notifications()->where('lue', false)->update(['lue' => true]);

        return back()->with('succes', 'Toutes les notifications sont marquées comme lues.');
    }
}
