<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewPackageNotification extends Notification
{
    use Queueable;

    protected $package;

    public function __construct($package)
    {
        $this->package = $package;
    }

    public function via($notifiable)
    {
        return ['database']; // On stocke en base de données
    }

    public function toArray($notifiable)
    {
        return [
            'package_id' => $this->package->id_colis,
            'code' => $this->package->code_suivi,
            'expediteur' => $this->package->nom_expediteur,
            'message' => "Un nouveau colis (#{$this->package->code_suivi}) a été enregistré.",
        ];
    }
}