<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    /**
     * Marque une notification spécifique comme lue.
     */
    public function markAsRead(Request $request, string $id): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'redirect' => ['nullable', 'boolean'],
        ]);

        $notification = $request->user()->notifications()->where('id', $id)->firstOrFail();
        $notification->markAsRead();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Notification marquée comme lue.',
                'unread_count' => $request->user()->unreadNotifications()->count(),
            ]);
        }

        // Si la notification contient un lien d'action et qu'un paramètre 'redirect' est demandé
        if (!empty($validated['redirect']) && !empty($notification->data['action_url'])) {
            return redirect($notification->data['action_url']);
        }

        return redirect()->back()->with('success', 'Notification marquée comme lue.');
    }

    /**
     * Marque toutes les notifications non lues de l'utilisateur comme lues.
     */
    public function markAllAsRead(Request $request): JsonResponse|RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Toutes les notifications ont été marquées comme lues.',
                'unread_count' => 0,
            ]);
        }

        return redirect()->back()->with('success', 'Toutes les notifications ont été marquées comme lues.');
    }
}
