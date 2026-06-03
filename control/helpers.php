<?php

function url(string $mod = 'dashboard', string $op = ''): string {
    $u = BASE_URL . 'index.php?mod=' . urlencode($mod);
    if ($op !== '') {
        $u .= '&op=' . urlencode($op);
    }
    return $u;
}

function jsonOk(string $msg = 'Guardado correctamente', array $extra = []): never {
    header('Content-Type: application/json');
    echo json_encode(array_merge(['ok' => true, 'success' => true, 'msg' => $msg, 'message' => $msg], $extra));
    exit;
}

function jsonFail(string $msg = 'Error al guardar', int $code = 400): never {
    header('Content-Type: application/json');
    http_response_code($code);
    echo json_encode(['ok' => false, 'success' => false, 'msg' => $msg, 'message' => $msg]);
    exit;
}

function verificarCsrfPost(): void {
    $token = $_POST['_csrf'] ?? $_POST['csrf_token'] ?? '';
    if (!Session::verificarCsrf($token)) {
        jsonFail('Token de seguridad inválido', 403);
    }
}

function renderPaginacion(int $page, int $totalPages, string $urlBase): string {
    if ($totalPages <= 1) {
        return '';
    }
    
    $html = '<div class="pagination">';
    $html .= '<span class="page-info">Página ' . $page . ' de ' . $totalPages . '</span>';
    
    $prevUrl = $page > 1 ? $urlBase . ($page - 1) : '#';
    $prevDisabled = $page <= 1 ? 'disabled' : '';
    $html .= '<a href="' . $prevUrl . '" class="page-btn ' . $prevDisabled . '" title="Página anterior"><i class="fas fa-chevron-left"></i></a>';
    
    $range = 1; // Rango corto para diseño en móviles
    for ($i = 1; $i <= $totalPages; $i++) {
        if ($i == 1 || $i == $totalPages || ($i >= $page - $range && $i <= $page + $range)) {
            $activeClass = $i === $page ? 'active' : '';
            $html .= '<a href="' . $urlBase . $i . '" class="page-btn ' . $activeClass . '">' . $i . '</a>';
        } elseif ($i == 2 && $page - $range > 2) {
            $html .= '<span class="page-dots" style="padding: 0 4px; color: var(--text-3)">...</span>';
        } elseif ($i == $totalPages - 1 && $page + $range < $totalPages - 1) {
            $html .= '<span class="page-dots" style="padding: 0 4px; color: var(--text-3)">...</span>';
        }
    }
    
    $nextUrl = $page < $totalPages ? $urlBase . ($page + 1) : '#';
    $nextDisabled = $page >= $totalPages ? 'disabled' : '';
    $html .= '<a href="' . $nextUrl . '" class="page-btn ' . $nextDisabled . '" title="Página siguiente"><i class="fas fa-chevron-right"></i></a>';
    
    $html .= '</div>';
    
    return $html;
}
