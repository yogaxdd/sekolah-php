<?php
/**
 * Pagination Helper Functions
 */

/**
 * Generate pagination
 * @param int $totalItems Total number of items
 * @param int $currentPage Current page number
 * @param int $itemsPerPage Items per page
 * @param string $baseUrl Base URL for pagination links
 * @return array Pagination data
 */
function paginate($totalItems, $currentPage = 1, $itemsPerPage = ITEMS_PER_PAGE, $baseUrl = '') {
    $totalPages = ceil($totalItems / $itemsPerPage);
    $currentPage = max(1, min($currentPage, $totalPages));
    $offset = ($currentPage - 1) * $itemsPerPage;
    
    return [
        'total_items' => $totalItems,
        'total_pages' => $totalPages,
        'current_page' => $currentPage,
        'items_per_page' => $itemsPerPage,
        'offset' => $offset,
        'has_prev' => $currentPage > 1,
        'has_next' => $currentPage < $totalPages,
        'prev_page' => $currentPage - 1,
        'next_page' => $currentPage + 1,
        'base_url' => $baseUrl
    ];
}

/**
 * Render pagination HTML
 * @param array $pagination Pagination data from paginate()
 * @return string HTML
 */
function renderPagination($pagination) {
    if ($pagination['total_pages'] <= 1) {
        return '';
    }
    
    $html = '<nav aria-label="Page navigation"><ul class="pagination justify-content-center">';
    
    // Previous button
    if ($pagination['has_prev']) {
        $url = $pagination['base_url'] . '&page=' . $pagination['prev_page'];
        $html .= '<li class="page-item"><a class="page-link" href="' . e($url) . '">Previous</a></li>';
    } else {
        $html .= '<li class="page-item disabled"><span class="page-link">Previous</span></li>';
    }
    
    // Page numbers
    $start = max(1, $pagination['current_page'] - 2);
    $end = min($pagination['total_pages'], $pagination['current_page'] + 2);
    
    if ($start > 1) {
        $url = $pagination['base_url'] . '&page=1';
        $html .= '<li class="page-item"><a class="page-link" href="' . e($url) . '">1</a></li>';
        if ($start > 2) {
            $html .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
    }
    
    for ($i = $start; $i <= $end; $i++) {
        $url = $pagination['base_url'] . '&page=' . $i;
        $active = $i === $pagination['current_page'] ? ' active' : '';
        $html .= '<li class="page-item' . $active . '"><a class="page-link" href="' . e($url) . '">' . $i . '</a></li>';
    }
    
    if ($end < $pagination['total_pages']) {
        if ($end < $pagination['total_pages'] - 1) {
            $html .= '<li class="page-item disabled"><span class="page-link">...</span></li>';
        }
        $url = $pagination['base_url'] . '&page=' . $pagination['total_pages'];
        $html .= '<li class="page-item"><a class="page-link" href="' . e($url) . '">' . $pagination['total_pages'] . '</a></li>';
    }
    
    // Next button
    if ($pagination['has_next']) {
        $url = $pagination['base_url'] . '&page=' . $pagination['next_page'];
        $html .= '<li class="page-item"><a class="page-link" href="' . e($url) . '">Next</a></li>';
    } else {
        $html .= '<li class="page-item disabled"><span class="page-link">Next</span></li>';
    }
    
    $html .= '</ul></nav>';
    
    return $html;
}

/**
 * Get pagination info text
 * @param array $pagination Pagination data
 * @return string
 */
function getPaginationInfo($pagination) {
    if ($pagination['total_items'] == 0) {
        return 'Tidak ada data';
    }
    
    $start = $pagination['offset'] + 1;
    $end = min($pagination['offset'] + $pagination['items_per_page'], $pagination['total_items']);
    
    return "Menampilkan $start - $end dari {$pagination['total_items']} data";
}
