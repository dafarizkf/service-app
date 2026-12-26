@php
    $statusMap = [
        'pending'     => ['label' => 'Menunggu', 'class' => 'badge-soft-warning'],
        'in_progress' => ['label' => 'Diproses', 'class' => 'badge-soft-info'],
        'completed'   => ['label' => 'Selesai',  'class' => 'badge-soft-success'],
        'cancelled'   => ['label' => 'Batal',    'class' => 'badge-soft-danger'],
    ];
    $item = $statusMap[$status ?? 'pending'] ?? ['label' => ucfirst($status ?? 'Unknown'), 'class' => 'badge-soft-secondary'];
@endphp

<span class="badge-soft {{ $item['class'] }}">{{ $item['label'] }}</span>
