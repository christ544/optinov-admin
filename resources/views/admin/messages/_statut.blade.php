@php $cls = ['nouveau' => 'new', 'en_cours' => 'info', 'traite' => 'ok', 'archive' => 'grey'][$s] ?? 'grey';
     $lib = \App\Http\Controllers\Admin\MessageController::STATUTS[$s] ?? $s; @endphp
<span class="pill {{ $cls }}">{{ $lib }}</span>
