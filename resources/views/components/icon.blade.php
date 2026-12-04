@props([
    'name',
    'class' => 'w-5 h-5',
])

@php
// Nettoyage et normalisation du nom d'icône
$cleanName = str_replace('_', '-', strtolower(trim((string) $name)));

// Table de correspondance exhaustive Material Symbols -> Lucide Icons
$aliasMap = [
    // Éducation & Matières scolaires
    'school' => 'graduation-cap',
    'menu-book' => 'book-open',
    'auto-stories' => 'book-open',
    'book' => 'book',
    'calculate' => 'calculator',
    'science' => 'flask-conical',
    'biotech' => 'dna',
    'psychology' => 'brain',
    'translate' => 'languages',
    'workspace-premium' => 'award',
    'military-tech' => 'award',
    'history-edu' => 'graduation-cap',
    'person-book' => 'book-user',

    // Statuts, Confiance & Sécurité
    'verified' => 'badge-check',
    'verified-user' => 'shield-check',
    'check' => 'check',
    'check-circle' => 'circle-check',
    'task-alt' => 'circle-check-big',
    'pending' => 'clock',
    'pending-actions' => 'clock',
    'hourglass-top' => 'hourglass',
    'shield' => 'shield',
    'shield-with-heart' => 'shield',
    'security' => 'shield-check',
    'lock' => 'lock',
    'lock-open' => 'lock-open',
    'lock-clock' => 'lock-keyhole',

    // Finances & Paiement
    'payments' => 'wallet',
    'paid' => 'banknote',
    'account-balance-wallet' => 'wallet',
    'price-change' => 'receipt',
    'receipt-long' => 'receipt-text',
    'receipt' => 'receipt',
    'payment' => 'credit-card',
    'percent' => 'percent',
    'credit-card' => 'credit-card',

    // Utilisateurs & Rôles
    'person' => 'user',
    'person-search' => 'user-search',
    'person-add' => 'user-plus',
    'groups' => 'users',
    'how-to-reg' => 'user-check',
    'family-restroom' => 'users',
    'account-circle' => 'circle-user',
    'manage-accounts' => 'user-cog',
    'diversity-3' => 'users',
    'face' => 'smile',
    'child-care' => 'baby',

    // Navigation & Contrôles UI
    'menu' => 'menu',
    'close' => 'x',
    'clear' => 'x',
    'cancel' => 'x-circle',
    'search' => 'search',
    'search-off' => 'search-x',
    'filter-list' => 'filter',
    'tune' => 'sliders-horizontal',
    'sort' => 'arrow-up-down',
    'arrow-forward' => 'arrow-right',
    'arrow-back' => 'arrow-left',
    'arrow-upward' => 'arrow-up',
    'arrow-downward' => 'arrow-down',
    'trending-up' => 'trending-up',
    'chevron-right' => 'chevron-right',
    'chevron-left' => 'chevron-left',
    'expand-more' => 'chevron-down',
    'expand-less' => 'chevron-up',
    'unfold-more' => 'chevrons-up-down',
    'navigate-next' => 'chevron-right',
    'navigate-before' => 'chevron-left',
    'restart-alt' => 'rotate-ccw',
    'sync' => 'refresh-cw',
    'public' => 'globe',
    'logout' => 'log-out',
    'login' => 'log-in',
    'dashboard' => 'layout-dashboard',
    'settings' => 'settings',
    'terminal' => 'terminal',
    'open-in-new' => 'external-link',

    // Contact, Localisation & Alertes
    'location-on' => 'map-pin',
    'location-off' => 'map-pin-off',
    'location-city' => 'building-2',
    'my-location' => 'locate-fixed',
    'near-me' => 'navigation',
    'home' => 'home',
    'home-pin' => 'home',
    'home-work' => 'house',
    'mail' => 'mail',
    'inbox' => 'inbox',
    'chat' => 'message-square',
    'mark-email-unread' => 'mail-question',
    'call' => 'phone',
    'help' => 'help-circle',
    'info' => 'info',
    'warning' => 'alert-triangle',
    'error' => 'alert-circle',

    // Calendrier & Temps
    'schedule' => 'clock',
    'calendar-today' => 'calendar',
    'calendar-month' => 'calendar',
    'calendar-clock' => 'calendar-clock',
    'edit-calendar' => 'calendar-days',
    'today' => 'calendar',
    'event-note' => 'calendar-days',
    'event-available' => 'calendar-check',

    // Fichiers, Justificatifs & Journal
    'upload-file' => 'file-up',
    'upload' => 'upload',
    'description' => 'file-text',
    'article' => 'file-text',
    'badge' => 'contact-2',
    'contact-2' => 'contact-2',
    'edit-note' => 'file-pen',
    'inventory' => 'package',
    'inventory-2' => 'archive',
    'assignment' => 'clipboard-list',
    'assignment-turned-in' => 'clipboard-check',
    'fact-check' => 'clipboard-check',
    'work-history' => 'briefcase',
    'folder-open' => 'folder-open',
    'gavel' => 'gavel',
    'block' => 'ban',
    'ban' => 'ban',
    'do-not-disturb-on' => 'minus-circle',
    'minus-circle' => 'minus-circle',
    'support-agent' => 'headset',
    'headset' => 'headset',
    'notifications-active' => 'bell-ring',
    'notifications' => 'bell',
    'bell-ring' => 'bell-ring',
    'save' => 'save',
    'savings' => 'piggy-bank',
    'piggy-bank' => 'piggy-bank',
    'history' => 'history',
    'history-toggle-off' => 'history',
    'list-alt' => 'list',
    'clear-all' => 'filter-x',
    'smart-toy' => 'bot',
    'add-circle' => 'circle-plus',

    // Évaluations & Décorations
    'star' => 'star',
    'star-half' => 'star-half',
    'bolt' => 'zap',
    'electric-bolt' => 'zap',
    'travel-explore' => 'compass',
    'lightbulb' => 'lightbulb',
    'favorite' => 'heart',
    'favorite-border' => 'heart',
    'delete' => 'trash-2',
    'edit' => 'edit-3',
    'more-vert' => 'more-vertical',
    'more-horiz' => 'more-horizontal',
    'flag' => 'flag',
    'handshake' => 'handshake',
    'code' => 'code',

    // Modes & Apparence
    'light-mode' => 'sun',
    'dark-mode' => 'moon',
    'visibility' => 'eye',
    'visibility-off' => 'eye-off',
];

$lucideName = $aliasMap[$cleanName] ?? $cleanName;
@endphp

@if(file_exists(base_path('vendor/mallardduck/blade-lucide-icons/resources/svg/icons/' . $lucideName . '.svg')))
    <x-dynamic-component :component="'lucide-' . $lucideName" :class="$class" {{ $attributes }} />
@else
    <x-dynamic-component component="lucide-help-circle" :class="$class" {{ $attributes }} />
@endif
