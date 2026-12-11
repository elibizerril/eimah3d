<?php
/* Funções e ícones usados pelas páginas (index.php e sacolas.php). */
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function wa($c, $msg = null) {
    return 'https://wa.me/' . preg_replace('/\D/', '', $c['whatsapp_numero'])
        . '?text=' . rawurlencode($msg ?? $c['whatsapp_mensagem']);
}
function foto($arq) {
    $p = dirname(__DIR__) . '/assets/fotos/' . basename($arq);
    return ($arq && is_file($p)) ? 'assets/fotos/' . rawurlencode(basename($arq)) : '';
}
$ico = [
 'cubo' => '<svg viewBox="0 0 48 48" aria-hidden="true"><path d="M24 5 41 14v20L24 43 7 34V14z" fill="#ffd60a" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M7 14l17 9 17-9M24 23v20" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M24 23 41 14v20L24 43z" fill="#ffa21f"/><path d="M7 14l17 9 17-9M24 23v20M24 5 41 14v20L24 43 7 34V14z" fill="none" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/></svg>',
 'grafica' => '<svg viewBox="0 0 48 48" aria-hidden="true"><rect x="12" y="5" width="24" height="12" rx="2" fill="#fff" stroke="currentColor" stroke-width="3"/><rect x="5" y="16" width="38" height="18" rx="5" fill="#2ec5f2" stroke="currentColor" stroke-width="3"/><rect x="12" y="27" width="24" height="16" rx="2" fill="#fff" stroke="currentColor" stroke-width="3"/><path d="M17 33h14M17 38h9" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><circle cx="36" cy="22" r="2" fill="currentColor"/></svg>',
 'lapis' => '<svg viewBox="0 0 48 48" aria-hidden="true"><path d="M9 39l3-10L31 10l7 7-19 19z" fill="#ffd60a" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M31 10l4-4 7 7-4 4z" fill="#ff7eb6" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/><path d="M12 29l7 7" stroke="currentColor" stroke-width="3"/><path d="M9 39l3-10 7 7z" fill="#fff1c4" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/></svg>',
 'presente' => '<svg viewBox="0 0 48 48" aria-hidden="true"><rect x="7" y="18" width="34" height="9" rx="2" fill="#ff7eb6" stroke="currentColor" stroke-width="3"/><rect x="10" y="27" width="28" height="15" rx="2" fill="#ff7eb6" stroke="currentColor" stroke-width="3"/><path d="M24 18v24" stroke="#ffd60a" stroke-width="6"/><path d="M24 18v24M7 18h34" fill="none" stroke="currentColor" stroke-width="3"/><path d="M24 18c-3-8-12-9-12-4s9 4 12 4c3 0 12 1 12-4s-9-4-12 4z" fill="#ffd60a" stroke="currentColor" stroke-width="3" stroke-linejoin="round"/></svg>',
 'wa' => $redesIco['whatsapp'],
 'loja' => $redesIco['loja'],
 'ok' => '<svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10" fill="#ffd60a" stroke="currentColor" stroke-width="2.5"/><path d="M7.5 12.5l3 3 6-6.5" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round"/></svg>',
];
