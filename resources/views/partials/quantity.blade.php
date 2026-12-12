<div class="quantity-stepper" data-quantity>
    <button type="button" data-step="-1" aria-label="Diminuer la quantité">−</button>
    <input class="quantity" type="number" name="quantity" min="1" max="{{ $max ?? 99 }}" value="{{ $value ?? 1 }}" aria-label="Quantité" required>
    <button type="button" data-step="1" aria-label="Augmenter la quantité">+</button>
</div>
