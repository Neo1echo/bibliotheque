<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Adherent;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    // Afficher la liste
    public function index()
    {
        $notifications = Notification::all();

        return view('notifications.index', compact('notifications'));
    }

    // Ouvrir le formulaire vide
    public function create()
    {
        $adherents = Adherent::all();

        return view('notifications.create', compact('adherents'));
    }

    // Enregistrer
    public function store(Request $request)
    {
        $request->validate([
            'adherent_id' => 'required|exists:adherents,id',
            'message' => 'required|max:255',
        ]);

        $notification = new Notification();
        $notification->adherent_id = $request->adherent_id;
        $notification->message = $request->message;
        $notification->save();

        return redirect('/notifications')
            ->with('successMsg', 'Notification ajoutée.');
    }

    // Ouvrir le formulaire rempli
    public function edit($id)
    {
        $notification = Notification::findOrFail($id);
        $adherents = Adherent::all();

        return view('notifications.edit', compact('notification', 'adherents'));
    }

    // Enregistrer la modification
    public function update(Request $request, $id)
    {
        $request->validate([
            'adherent_id' => 'required|exists:adherents,id',
            'message' => 'required|max:255',
        ]);

        $notification = Notification::findOrFail($id);
        $notification->adherent_id = $request->adherent_id;
        $notification->message = $request->message;
        $notification->save();

        return redirect('/notifications')
            ->with('successMsg', 'Notification modifiée.');
    }

    // Supprimer
    public function destroy($id)
    {
        $notification = Notification::findOrFail($id);
        $notification->delete();

        return redirect('/notifications')
            ->with('successMsg', 'Notification supprimée.');
    }
}
