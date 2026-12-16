<?php

/**
 * Small display helpers used inside the views.
 */

/** Adds the red border to an input that failed validation. */
function invalid_class(string $field): string
{
    return isset(validation_errors()[$field]) ? ' is-invalid' : '';
}

/** Shows the error message under an input. */
function field_error(string $field): string
{
    $errors = validation_errors();

    return isset($errors[$field]) ? '<div class="invalid-feedback">' . esc($errors[$field]) . '</div>' : '';
}

/** Coloured label for a booking or payment status. */
function status_badge(string $status): string
{
    $colours = [
        'Paid'      => 'success',
        'Confirmed' => 'success',
        'Completed' => 'primary',
        'Pending'   => 'warning',
        'Unpaid'    => 'warning',
        'Cancelled' => 'secondary',
    ];

    return '<span class="badge text-bg-' . ($colours[$status] ?? 'secondary') . '">' . esc($status) . '</span>';
}

/** 14:00:00 becomes "2:00 PM - 4:00 PM" because every session is 2 hours. */
function slot_label(string $startTime): string
{
    $start = strtotime($startTime);

    return date('g:i A', $start) . ' - ' . date('g:i A', $start + 2 * 3600);
}
