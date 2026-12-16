{{--
    Bagisto's shop Tailwind build only scans `packages/Webkul/Shop/src`, so any utility this
    module's storefront views use that the Shop package does not itself use is never compiled.
    The module ships prebuilt assets, so a module-side rebuild would not help anyone installing
    without running it.

    These are the Tailwind 4 declarations for exactly the utilities the checkout slot picker and
    the product availability widget need. They sit in the `utilities` cascade layer the shop bundle
    declares, and this file renders after that bundle, so they rank with the theme's own utilities
    rather than above them. `navyBlue` (#060C3B) matches the shop theme.
--}}
<style>
    @layer utilities {
        .min-w-\[76px\]  { min-width: 76px; }
        .min-w-\[140px\] { min-width: 140px; }
        .pb-1            { padding-bottom: 0.25rem; }
        .text-\[10px\]   { font-size: 10px; }
        .text-\[11px\]   { font-size: 11px; }

        /*
           The shop theme sets `--breakpoint-sm` to 525px, so these match the
           `@media not all and (min-width:525px)` the theme itself compiles for `max-sm:` — using
           Tailwind's default 640px would apply them in a band where the theme's own rules do not.
        */
        @media not all and (min-width: 525px) {
            .max-sm\:min-w-\[120px\] { min-width: 120px; }
            .max-sm\:min-w-\[64px\]  { min-width: 64px; }
            .max-sm\:grid-cols-2      { grid-template-columns: repeat(2, minmax(0, 1fr)); }
            .max-sm\:mb-4             { margin-bottom: 1rem; }
            .max-sm\:text-\[11px\]  { font-size: 11px; }

            /*
               Core's checkout column (Shop/…/checkout/onepage/index.blade.php) is a `1fr` grid item
               with no `min-width: 0`, so it cannot shrink below its content. A horizontally scrolling
               row inside it therefore widens the whole column instead of scrolling. On phones the date
               pills wrap rather than scroll, which cannot overflow regardless of the ancestor chain.
            */
            .max-sm\:overflow-x-visible { overflow-x: visible; }
            .max-sm\:min-w-0            { min-width: 0; }
            .max-sm\:flex-1             { flex: 1; }
            .max-sm\:basis-\[calc\(20\%-0\.3rem\)\] { flex-basis: calc(20% - 0.3rem); }
        }

        .overscroll-x-contain { overscroll-behavior-x: contain; }

        /* the date row scrolls left-to-right; snapping keeps a pill aligned to the edge after a swipe */
        .snap-x     { scroll-snap-type: x var(--tw-scroll-snap-strictness, proximity); }
        .snap-start { scroll-snap-align: start; }

        .text-green-700 { color: oklch(52.7% 0.154 150.069); }
        .bg-green-100   { background-color: oklch(96.2% 0.044 156.743); }

        .border-t-navyBlue    { border-top-color: #060C3B; }
        .border-t-transparent { border-top-color: transparent; }

        .hover\:bg-blue-700:hover { background-color: oklch(48.8% 0.243 264.376); }

        .opacity-60 { opacity: 0.6; }

        /*
           Shadows and rings compose through the same custom properties Tailwind 4 uses, so a
           selected pill keeps its ring while it is hovered.
        */
        .hover\:shadow-xs:hover,
        .ring-1,
        .focus\:ring-2:focus {
            box-shadow:
                var(--tw-inset-shadow, 0 0 #0000),
                var(--tw-inset-ring-shadow, 0 0 #0000),
                var(--tw-ring-offset-shadow, 0 0 #0000),
                var(--tw-ring-shadow, 0 0 #0000),
                var(--tw-shadow, 0 0 #0000);
        }

        .hover\:shadow-xs:hover { --tw-shadow: 0 1px 2px 0 var(--tw-shadow-color, rgb(0 0 0 / 0.05)); }
        .ring-1                 { --tw-ring-shadow: 0 0 0 1px var(--tw-ring-color, currentcolor); }
        .focus\:ring-2:focus    { --tw-ring-shadow: 0 0 0 2px var(--tw-ring-color, currentcolor); }
        .ring-navyBlue          { --tw-ring-color: #060C3B; }

        /* disabled states on the availability button */
        .disabled\:cursor-not-allowed:disabled { cursor: not-allowed; }
        .disabled\:opacity-50:disabled         { opacity: 0.5; }
    }
</style>
