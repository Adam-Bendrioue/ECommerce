@php
    $manifestPath = public_path('images/products/sources.json');
    $manifest = is_file($manifestPath) ? (json_decode(file_get_contents($manifestPath), true) ?: []) : [];
    $entry = $manifest[$filename ?? ''] ?? null;
    $urls = [];
    if ($entry) {
        if (!empty($entry['local_file']) && is_file(public_path('images/products/'.$entry['local_file']))) $urls[] = asset('images/products/'.$entry['local_file']);
        if (is_file(public_path('images/products/'.$filename))) $urls[] = asset('images/products/'.$filename);
        if (!empty($entry['original'])) $urls[] = $entry['original'];
        if (!empty($entry['url'])) $urls[] = $entry['url'];
    }
    $urls[] = asset('images/techshop/'.($entry['fallback'] ?? 'box').'.svg');
    $src = array_shift($urls);
@endphp
<img class="product-art" src="{{ $src }}" data-fallbacks="{{ json_encode($urls, JSON_UNESCAPED_SLASHES) }}" onerror="window.nextStoreImage(this)" alt="{{ $entry['model'] ?? ($label ?? 'Illustration du produit') }}" loading="lazy" decoding="async">
