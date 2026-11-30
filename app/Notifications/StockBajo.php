<?php

namespace App\Notifications;

use App\Models\MedicamentoCatalogo;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class StockBajo extends Notification
{
    use Queueable;

    public function __construct(
        public MedicamentoCatalogo $medicamento,
        public int $stock
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'titulo' => 'Stock bajo',
            'mensaje' => "{$this->medicamento->nombre_completo}: quedan {$this->stock} {$this->medicamento->unidad} (mínimo {$this->medicamento->stock_minimo}).",
            'icono' => 'heroicon-o-exclamation-triangle',
            'medicamento_id' => $this->medicamento->id,
        ];
    }
}
