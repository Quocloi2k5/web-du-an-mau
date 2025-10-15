<?php
// helpers.php

function sort_link($label, $field, $order, $dir) {
    $new_dir = ($order === $field && $dir === 'asc') ? 'desc' : 'asc';
    $arrow = '';
    if ($order === $field) {
        $arrow = $dir === 'asc' ? ' ▲' : ' ▼';
    }
    return '<a href="?page=admin-products&order=' . $field . '&dir=' . $new_dir . '">' . $label . $arrow . '</a>';
}
?>