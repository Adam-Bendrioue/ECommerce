<span class="tag">{{ ['pending'=>'En attente','confirmed'=>'Confirmée','shipped'=>'Expédiée','cancelled'=>'Annulée'][$order->status] ?? $order->status }}</span>
