@bagistoVite(['src/Resources/assets/css/app.css', 'src/Resources/assets/css/admin.css'], 'delivery-time-slot')

{{--
    Bagisto's admin Tailwind build only scans `packages/Webkul/Admin/src`, so any utility this
    module uses that the admin package does not itself use is never compiled. The module also ships
    prebuilt assets, so relying on a module-side Tailwind rebuild would leave styling broken for
    anyone who installs without running the build.

    These are the Tailwind 4 declarations for exactly the utilities this module's admin views need
    and the admin bundle lacks. They sit in the `utilities` cascade layer the admin bundle declares,
    and this file renders after that bundle, so they rank with the panel's own utilities rather
    than above them.
--}}
<style>
    @layer utilities {
        .py-16    { padding-block: 4rem; }
        .pb-0\.5  { padding-bottom: 0.125rem; }
        .py-2\!   { padding-block: 0.5rem !important; }
        .max-w-xl { max-width: 36rem; }
        .w-75     { width: 18.75rem; }

        @media not all and (min-width: 768px) {
            .max-md\:w-47\.5 { width: 11.875rem; }
        }

        .max-w-\[220px\] { max-width: 220px; }
        .min-w-\[120px\] { min-width: 120px; }
        .min-w-\[150px\] { min-width: 150px; }
        .underline-offset-2 { text-underline-offset: 2px; }

        .text-green-700 { color: oklch(52.7% 0.154 150.069); }
        .bg-blue-50\/40 { background-color: oklch(97% 0.014 254.604 / 0.4); }

        .dark\:bg-gray-800\/50:where(.dark, .dark *) { background-color: oklch(27.8% 0.033 256.848 / 0.5); }
        .dark\:bg-gray-800\/40:where(.dark, .dark *) { background-color: oklch(27.8% 0.033 256.848 / 0.4); }
        .dark\:hover\:bg-gray-800\/40:where(.dark, .dark *):hover { background-color: oklch(27.8% 0.033 256.848 / 0.4); }
    }
</style>
