<?php

namespace App\Events;

use App\Models\Alerte;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AlerteUpdated implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(public Alerte $alerte)
    {
        // Charger relations minimales
        $this->alerte->loadMissing(['produit', 'lot.produit']);
    }

    public function broadcastOn(): Channel|array
    {
        // Canal public général des alertes (peut être changé en PrivateChannel selon besoins ACL)
        return new Channel('alertes');
    }

    public function broadcastAs(): string
    {
        return 'alerte.updated';
    }

    public function broadcastWith(): array
    {
        $echeance = $this->alerte->getAttribute('date_echeance');
        return [
            'id' => $this->alerte->id,
            'type' => $this->alerte->type_alerte,
            'titre' => $this->alerte->titre,
            'message' => $this->alerte->message,
            'niveau' => $this->alerte->niveau_urgence,
            'statut' => $this->alerte->statut,
            'produit' => $this->alerte->produit?->nom ?? $this->alerte->lot?->produit?->nom,
            'lot' => $this->alerte->lot?->numero_lot,
            'jours_restants' => $this->alerte->jours_restants,
            'date_echeance' => $echeance ? $echeance->format('Y-m-d') : null,
            'updated_at' => $this->alerte->updated_at?->toISOString(),
        ];
    }
}
