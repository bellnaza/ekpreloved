{{--
    Admin readability (Eleana uses this daily). Filament adds `antialiased`, which on
    macOS switches to grayscale smoothing and draws every letter thinner. Render
    text at its normal weight instead, and darken the light-grey secondary text.
--}}
<style>
    .fi-body {
        -webkit-font-smoothing: auto;
        -moz-osx-font-smoothing: auto;
        text-rendering: optimizeLegibility;
        font-feature-settings: "cv11", "ss01"; /* Inter: single-storey a, open digits; easier to tell 1 / l / I apart */
    }
    .fi-body .text-gray-500,
    .fi-body .fi-sidebar-group-label,
    .fi-body .fi-ta-header-cell-label,
    .fi-body .fi-fo-field-label-content { color: var(--gray-600); }
    .fi-body .fi-sidebar-item-label { font-weight: 500; color: var(--gray-800); }
</style>
