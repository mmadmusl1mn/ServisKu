<?php
/**
 * Dark mode switch: a small car that drives into the night and turns its headlights on.
 *
 * Usage: $this->element('theme_toggle')
 * The click is handled in webroot/js/theme.js, the look is in webroot/css/dark.css.
 *
 * @var \App\View\AppView $this
 */
?>
<button type="button" class="sk-theme-toggle" role="switch" aria-checked="false" aria-label="Dark mode" title="Dark mode">
    <svg viewBox="0 0 64 32" aria-hidden="true" focusable="false">
        <rect class="tt-sky" width="64" height="32"/>
        <g class="tt-stars">
            <circle cx="24" cy="7" r="0.9"/><circle cx="35" cy="11" r="0.7"/>
            <circle cx="44" cy="6" r="0.9"/><circle cx="54" cy="10" r="0.7"/>
        </g>
        <circle class="tt-sun" cx="49" cy="10" r="4.5"/>
        <path class="tt-moon" d="M15 5.5a5 5 0 1 0 5 6.6A4.2 4.2 0 0 1 15 5.5z"/>
        <rect class="tt-road" y="25" width="64" height="7"/>
        <g class="tt-car">
            <path class="tt-beam" d="M28 19.5L52 15.5V26H28z"/>
            <path class="tt-body" d="M7 24v-4.2c0-.9.6-1.6 1.5-1.8l2.8-.5 2.6-3.4c.4-.5 1-.8 1.6-.8h5.3c.6 0 1.2.3 1.6.8l2.6 3.4 2 .4c.9.2 1.5.9 1.5 1.8V24z"/>
            <path class="tt-window" d="M13.4 17.4l1.7-2.3c.2-.2.4-.3.7-.3h1.7v2.6zM18.7 14.8h2c.3 0 .5.1.7.3l1.7 2.3h-4.4z"/>
            <circle class="tt-wheel" cx="12.2" cy="24.2" r="2.5"/><circle class="tt-wheel" cx="23.6" cy="24.2" r="2.5"/>
        </g>
    </svg>
</button>
