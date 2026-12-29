<?php

namespace App\Http\Controllers;

use App\Models\Adherent;
use App\Models\Notification;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Afficher la liste
    public function index()
    {
        $notifications = Notification::with('adherent')->orderByDesc('id')->get();
        return view('notifications.index', compact('notifications'));
    }

    // Ouvrir le formulaire vide
    public function create()
    {
        $adherents = Adherent::orderBy('nom')->get();
        return view('notifications.create', compact('adherents'));
    }

    // Envoyer un message à un adhérent
    public function store(Request $request)
    {
        $request->validate([
            'adherent_id' => 'required|exists:adherents,id',
            'message' => 'required|max:255',
        ]);

        Notification::envoyer($request->input('adherent_id'), 'information', $request->input('message'));

        return redirect('/notifications')->with('successMsg', 'Notification envoyée.');
    }

    // Supprimer
    public function destroy($id)
    {
        Notification::findOrFail($id)->delete();
        return redirect('/notifications')->with('successMsg', 'Notification supprimée.');
    }
}
