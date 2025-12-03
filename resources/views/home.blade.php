<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Repository TI Universitas Kuningan</title>
    <!-- Styles / Scripts -->
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
    <style>
        /* ! tailwindcss v3.4.1 | MIT License | https://tailwindcss.com */
        *,
        ::after,
        ::before {
            box-sizing: border-box;
            border-width: 0;
            border-style: solid;
            border-color: #e5e7eb
        }

        ::after,
        ::before {
            --tw-content: ''
        }

        :host,
        html {
            line-height: 1.5;
            -webkit-text-size-adjust: 100%;
            -moz-tab-size: 4;
            tab-size: 4;
            font-family: Figtree, ui-sans-serif, system-ui, sans-serif, Apple Color Emoji, Segoe UI Emoji, Segoe UI Symbol, Noto Color Emoji;
            font-feature-settings: normal;
            font-variation-settings: normal;
            -webkit-tap-highlight-color: transparent
        }

        body {
            margin: 0;
            line-height: inherit
        }

        hr {
            height: 0;
            color: inherit;
            border-top-width: 1px
        }

        abbr:where([title]) {
            -webkit-text-decoration: underline dotted;
            text-decoration: underline dotted
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-size: inherit;
            font-weight: inherit
        }

        a {
            color: inherit;
            text-decoration: inherit
        }

        b,
        strong {
            font-weight: bolder
        }

        code,
        kbd,
        pre,
        samp {
            font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
            font-feature-settings: normal;
            font-variation-settings: normal;
            font-size: 1em
        }

        small {
            font-size: 80%
        }

        sub,
        sup {
            font-size: 75%;
            line-height: 0;
            position: relative;
            vertical-align: baseline
        }

        sub {
            bottom: -.25em
        }

        sup {
            top: -.5em
        }

        table {
            text-indent: 0;
            border-color: inherit;
            border-collapse: collapse
        }

        button,
        input,
        optgroup,
        select,
        textarea {
            font-family: inherit;
            font-feature-settings: inherit;
            font-variation-settings: inherit;
            font-size: 100%;
            font-weight: inherit;
            line-height: inherit;
            color: inherit;
            margin: 0;
            padding: 0
        }

        button,
        select {
            text-transform: none
        }

        [type=button],
        [type=reset],
        [type=submit],
        button {
            -webkit-appearance: button;
            background-color: transparent;
            background-image: none
        }

        :-moz-focusring {
            outline: auto
        }

        :-moz-ui-invalid {
            box-shadow: none
        }

        progress {
            vertical-align: baseline
        }

        ::-webkit-inner-spin-button,
        ::-webkit-outer-spin-button {
            height: auto
        }

        [type=search] {
            -webkit-appearance: textfield;
            outline-offset: -2px
        }

        ::-webkit-search-decoration {
            -webkit-appearance: none
        }

        ::-webkit-file-upload-button {
            -webkit-appearance: button;
            font: inherit
        }

        summary {
            display: list-item
        }

        blockquote,
        dd,
        dl,
        figure,
        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        hr,
        p,
        pre {
            margin: 0
        }

        fieldset {
            margin: 0;
            padding: 0
        }

        legend {
            padding: 0
        }

        menu,
        ol,
        ul {
            list-style: none;
            margin: 0;
            padding: 0
        }

        dialog {
            padding: 0
        }

        textarea {
            resize: vertical
        }

        input::placeholder,
        textarea::placeholder {
            opacity: 1;
            color: #9ca3af
        }

        [role=button],
        button {
            cursor: pointer
        }

        :disabled {
            cursor: default
        }

        audio,
        canvas,
        embed,
        iframe,
        img,
        object,
        svg,
        video {
            display: block;
            vertical-align: middle
        }

        img,
        video {
            max-width: 100%;
            height: auto
        }

        [hidden] {
            display: none
        }

        *,
        ::before,
        ::after {
            --tw-border-spacing-x: 0;
            --tw-border-spacing-y: 0;
            --tw-translate-x: 0;
            --tw-translate-y: 0;
            --tw-rotate: 0;
            --tw-skew-x: 0;
            --tw-skew-y: 0;
            --tw-scale-x: 1;
            --tw-scale-y: 1;
            --tw-pan-x: ;
            --tw-pan-y: ;
            --tw-pinch-zoom: ;
            --tw-scroll-snap-strictness: proximity;
            --tw-gradient-from-position: ;
            --tw-gradient-via-position: ;
            --tw-gradient-to-position: ;
            --tw-ordinal: ;
            --tw-slashed-zero: ;
            --tw-numeric-figure: ;
            --tw-numeric-spacing: ;
            --tw-numeric-fraction: ;
            --tw-ring-inset: ;
            --tw-ring-offset-width: 0px;
            --tw-ring-offset-color: #fff;
            --tw-ring-color: rgb(59 130 246 / 0.5);
            --tw-ring-offset-shadow: 0 0 #0000;
            --tw-ring-shadow: 0 0 #0000;
            --tw-shadow: 0 0 #0000;
            --tw-shadow-colored: 0 0 #0000;
            --tw-blur: ;
            --tw-brightness: ;
            --tw-contrast: ;
            --tw-grayscale: ;
            --tw-hue-rotate: ;
            --tw-invert: ;
            --tw-saturate: ;
            --tw-sepia: ;
            --tw-drop-shadow: ;
            --tw-backdrop-blur: ;
            --tw-backdrop-brightness: ;
            --tw-backdrop-contrast: ;
            --tw-backdrop-grayscale: ;
            --tw-backdrop-hue-rotate: ;
            --tw-backdrop-invert: ;
            --tw-backdrop-opacity: ;
            --tw-backdrop-saturate: ;
            --tw-backdrop-sepia:
        }

        ::backdrop {
            --tw-border-spacing-x: 0;
            --tw-border-spacing-y: 0;
            --tw-translate-x: 0;
            --tw-translate-y: 0;
            --tw-rotate: 0;
            --tw-skew-x: 0;
            --tw-skew-y: 0;
            --tw-scale-x: 1;
            --tw-scale-y: 1;
            --tw-pan-x: ;
            --tw-pan-y: ;
            --tw-pinch-zoom: ;
            --tw-scroll-snap-strictness: proximity;
            --tw-gradient-from-position: ;
            --tw-gradient-via-position: ;
            --tw-gradient-to-position: ;
            --tw-ordinal: ;
            --tw-slashed-zero: ;
            --tw-numeric-figure: ;
            --tw-numeric-spacing: ;
            --tw-numeric-fraction: ;
            --tw-ring-inset: ;
            --tw-ring-offset-width: 0px;
            --tw-ring-offset-color: #fff;
            --tw-ring-color: rgb(59 130 246 / 0.5);
            --tw-ring-offset-shadow: 0 0 #0000;
            --tw-ring-shadow: 0 0 #0000;
            --tw-shadow: 0 0 #0000;
            --tw-shadow-colored: 0 0 #0000;
            --tw-blur: ;
            --tw-brightness: ;
            --tw-contrast: ;
            --tw-grayscale: ;
            --tw-hue-rotate: ;
            --tw-invert: ;
            --tw-saturate: ;
            --tw-sepia: ;
            --tw-drop-shadow: ;
            --tw-backdrop-blur: ;
            --tw-backdrop-brightness: ;
            --tw-backdrop-contrast: ;
            --tw-backdrop-grayscale: ;
            --tw-backdrop-hue-rotate: ;
            --tw-backdrop-invert: ;
            --tw-backdrop-opacity: ;
            --tw-backdrop-saturate: ;
            --tw-backdrop-sepia:
        }

        .absolute {
            position: absolute
        }

        .relative {
            position: relative
        }

        .-left-20 {
            left: -5rem
        }

        .top-0 {
            top: 0px
        }

        .-bottom-16 {
            bottom: -4rem
        }

        .-left-16 {
            left: -4rem
        }

        .-mx-3 {
            margin-left: -0.75rem;
            margin-right: -0.75rem
        }

        .mt-4 {
            margin-top: 1rem
        }

        .mt-6 {
            margin-top: 1.5rem
        }

        .flex {
            display: flex
        }

        .grid {
            display: grid
        }

        .hidden {
            display: none
        }

        .aspect-video {
            aspect-ratio: 16 / 9
        }

        .size-12 {
            width: 3rem;
            height: 3rem
        }

        .size-5 {
            width: 1.25rem;
            height: 1.25rem
        }

        .size-6 {
            width: 1.5rem;
            height: 1.5rem
        }

        .h-12 {
            height: 3rem
        }

        .h-40 {
            height: 10rem
        }

        .h-full {
            height: 100%
        }

        .min-h-screen {
            min-height: 100vh
        }

        .w-full {
            width: 100%
        }

        .w-\[calc\(100\%\+8rem\)\] {
            width: calc(100% + 8rem)
        }

        .w-auto {
            width: auto
        }

        .max-w-\[877px\] {
            max-width: 877px
        }

        .max-w-2xl {
            max-width: 42rem
        }

        .flex-1 {
            flex: 1 1 0%
        }

        .shrink-0 {
            flex-shrink: 0
        }

        .grid-cols-2 {
            grid-template-columns: repeat(2, minmax(0, 1fr))
        }

        .flex-col {
            flex-direction: column
        }

        .items-start {
            align-items: flex-start
        }

        .items-center {
            align-items: center
        }

        .items-stretch {
            align-items: stretch
        }

        .justify-end {
            justify-content: flex-end
        }

        .justify-center {
            justify-content: center
        }

        .gap-2 {
            gap: 0.5rem
        }

        .gap-4 {
            gap: 1rem
        }

        .gap-6 {
            gap: 1.5rem
        }

        .self-center {
            align-self: center
        }

        .overflow-hidden {
            overflow: hidden
        }

        .rounded-\[10px\] {
            border-radius: 10px
        }

        .rounded-full {
            border-radius: 9999px
        }

        .rounded-lg {
            border-radius: 0.5rem
        }

        .rounded-md {
            border-radius: 0.375rem
        }

        .rounded-sm {
            border-radius: 0.125rem
        }

        .bg-\[\#FF2D20\]\/10 {
            background-color: rgb(255 45 32 / 0.1)
        }

        .bg-white {
            --tw-bg-opacity: 1;
            background-color: rgb(255 255 255 / var(--tw-bg-opacity))
        }

        .bg-gradient-to-b {
            background-image: linear-gradient(to bottom, var(--tw-gradient-stops))
        }

        .from-transparent {
            --tw-gradient-from: transparent var(--tw-gradient-from-position);
            --tw-gradient-to: rgb(0 0 0 / 0) var(--tw-gradient-to-position);
            --tw-gradient-stops: var(--tw-gradient-from), var(--tw-gradient-to)
        }

        .via-white {
            --tw-gradient-to: rgb(255 255 255 / 0) var(--tw-gradient-to-position);
            --tw-gradient-stops: var(--tw-gradient-from), #fff var(--tw-gradient-via-position), var(--tw-gradient-to)
        }

        .to-white {
            --tw-gradient-to: #fff var(--tw-gradient-to-position)
        }

        .stroke-\[\#FF2D20\] {
            stroke: #FF2D20
        }

        .object-cover {
            object-fit: cover
        }

        .object-top {
            object-position: top
        }

        .p-6 {
            padding: 1.5rem
        }

        .px-6 {
            padding-left: 1.5rem;
            padding-right: 1.5rem
        }

        .py-10 {
            padding-top: 2.5rem;
            padding-bottom: 2.5rem
        }

        .px-3 {
            padding-left: 0.75rem;
            padding-right: 0.75rem
        }

        .py-16 {
            padding-top: 4rem;
            padding-bottom: 4rem
        }

        .py-2 {
            padding-top: 0.5rem;
            padding-bottom: 0.5rem
        }

        .pt-3 {
            padding-top: 0.75rem
        }

        .text-center {
            text-align: center
        }

        .font-sans {
            font-family: Figtree, ui-sans-serif, system-ui, sans-serif, Apple Color Emoji, Segoe UI Emoji, Segoe UI Symbol, Noto Color Emoji
        }

        .text-sm {
            font-size: 0.875rem;
            line-height: 1.25rem
        }

        .text-sm\/relaxed {
            font-size: 0.875rem;
            line-height: 1.625
        }

        .text-xl {
            font-size: 1.25rem;
            line-height: 1.75rem
        }

        .font-semibold {
            font-weight: 600
        }

        .text-black {
            --tw-text-opacity: 1;
            color: rgb(0 0 0 / var(--tw-text-opacity))
        }

        .text-white {
            --tw-text-opacity: 1;
            color: rgb(255 255 255 / var(--tw-text-opacity))
        }

        .underline {
            -webkit-text-decoration-line: underline;
            text-decoration-line: underline
        }

        .antialiased {
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale
        }

        .shadow-\[0px_14px_34px_0px_rgba\(0\2c 0\2c 0\2c 0\.08\)\] {
            --tw-shadow: 0px 14px 34px 0px rgba(0, 0, 0, 0.08);
            --tw-shadow-colored: 0px 14px 34px 0px var(--tw-shadow-color);
            box-shadow: var(--tw-ring-offset-shadow, 0 0 #0000), var(--tw-ring-shadow, 0 0 #0000), var(--tw-shadow)
        }

        .ring-1 {
            --tw-ring-offset-shadow: var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);
            --tw-ring-shadow: var(--tw-ring-inset) 0 0 0 calc(1px + var(--tw-ring-offset-width)) var(--tw-ring-color);
            box-shadow: var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000)
        }

        .ring-transparent {
            --tw-ring-color: transparent
        }

        .ring-white\/\[0\.05\] {
            --tw-ring-color: rgb(255 255 255 / 0.05)
        }

        .drop-shadow-\[0px_4px_34px_rgba\(0\2c 0\2c 0\2c 0\.06\)\] {
            --tw-drop-shadow: drop-shadow(0px 4px 34px rgba(0, 0, 0, 0.06));
            filter: var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow)
        }

        .drop-shadow-\[0px_4px_34px_rgba\(0\2c 0\2c 0\2c 0\.25\)\] {
            --tw-drop-shadow: drop-shadow(0px 4px 34px rgba(0, 0, 0, 0.25));
            filter: var(--tw-blur) var(--tw-brightness) var(--tw-contrast) var(--tw-grayscale) var(--tw-hue-rotate) var(--tw-invert) var(--tw-saturate) var(--tw-sepia) var(--tw-drop-shadow)
        }

        .transition {
            transition-property: color, background-color, border-color, fill, stroke, opacity, box-shadow, transform, filter, -webkit-text-decoration-color, -webkit-backdrop-filter;
            transition-property: color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter;
            transition-property: color, background-color, border-color, text-decoration-color, fill, stroke, opacity, box-shadow, transform, filter, backdrop-filter, -webkit-text-decoration-color, -webkit-backdrop-filter;
            transition-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
            transition-duration: 150ms
        }

        .duration-300 {
            transition-duration: 300ms
        }

        .selection\:bg-\[\#FF2D20\] *::selection {
            --tw-bg-opacity: 1;
            background-color: rgb(255 45 32 / var(--tw-bg-opacity))
        }

        .selection\:text-white *::selection {
            --tw-text-opacity: 1;
            color: rgb(255 255 255 / var(--tw-text-opacity))
        }

        .selection\:bg-\[\#FF2D20\]::selection {
            --tw-bg-opacity: 1;
            background-color: rgb(255 45 32 / var(--tw-bg-opacity))
        }

        .selection\:text-white::selection {
            --tw-text-opacity: 1;
            color: rgb(255 255 255 / var(--tw-text-opacity))
        }

        .hover\:text-black:hover {
            --tw-text-opacity: 1;
            color: rgb(0 0 0 / var(--tw-text-opacity))
        }

        .hover\:text-black\/70:hover {
            color: rgb(0 0 0 / 0.7)
        }

        .hover\:ring-black\/20:hover {
            --tw-ring-color: rgb(0 0 0 / 0.2)
        }

        .focus\:outline-none:focus {
            outline: 2px solid transparent;
            outline-offset: 2px
        }

        .focus-visible\:ring-1:focus-visible {
            --tw-ring-offset-shadow: var(--tw-ring-inset) 0 0 0 var(--tw-ring-offset-width) var(--tw-ring-offset-color);
            --tw-ring-shadow: var(--tw-ring-inset) 0 0 0 calc(1px + var(--tw-ring-offset-width)) var(--tw-ring-color);
            box-shadow: var(--tw-ring-offset-shadow), var(--tw-ring-shadow), var(--tw-shadow, 0 0 #0000)
        }

        .focus-visible\:ring-\[\#FF2D20\]:focus-visible {
            --tw-ring-opacity: 1;
            --tw-ring-color: rgb(255 45 32 / var(--tw-ring-opacity))
        }

        @media (min-width: 640px) {
            .sm\:size-16 {
                width: 4rem;
                height: 4rem
            }

            .sm\:size-6 {
                width: 1.5rem;
                height: 1.5rem
            }

            .sm\:pt-5 {
                padding-top: 1.25rem
            }
        }

        @media (min-width: 768px) {
            .md\:row-span-3 {
                grid-row: span 3 / span 3
            }
        }

        @media (min-width: 1024px) {
            .lg\:col-start-2 {
                grid-column-start: 2
            }

            .lg\:h-16 {
                height: 4rem
            }

            .lg\:max-w-7xl {
                max-width: 80rem
            }

            .lg\:grid-cols-3 {
                grid-template-columns: repeat(3, minmax(0, 1fr))
            }

            .lg\:grid-cols-2 {
                grid-template-columns: repeat(2, minmax(0, 1fr))
            }

            .lg\:flex-col {
                flex-direction: column
            }

            .lg\:items-end {
                align-items: flex-end
            }

            .lg\:justify-center {
                justify-content: center
            }

            .lg\:gap-8 {
                gap: 2rem
            }

            .lg\:p-10 {
                padding: 2.5rem
            }

            .lg\:pb-10 {
                padding-bottom: 2.5rem
            }

            .lg\:pt-0 {
                padding-top: 0px
            }

            .lg\:text-\[\#FF2D20\] {
                --tw-text-opacity: 1;
                color: rgb(255 45 32 / var(--tw-text-opacity))
            }
        }

        @media (prefers-color-scheme: dark) {
            .dark\:block {
                display: block
            }

            .dark\:hidden {
                display: none
            }

            .dark\:bg-black {
                --tw-bg-opacity: 1;
                background-color: rgb(0 0 0 / var(--tw-bg-opacity))
            }

            .dark\:bg-zinc-900 {
                --tw-bg-opacity: 1;
                background-color: rgb(24 24 27 / var(--tw-bg-opacity))
            }

            .dark\:via-zinc-900 {
                --tw-gradient-to: rgb(24 24 27 / 0) var(--tw-gradient-to-position);
                --tw-gradient-stops: var(--tw-gradient-from), #18181b var(--tw-gradient-via-position), var(--tw-gradient-to)
            }

            .dark\:to-zinc-900 {
                --tw-gradient-to: #18181b var(--tw-gradient-to-position)
            }

            .dark\:text-white\/50 {
                color: rgb(255 255 255 / 0.5)
            }

            .dark\:text-white {
                --tw-text-opacity: 1;
                color: rgb(255 255 255 / var(--tw-text-opacity))
            }

            .dark\:text-white\/70 {
                color: rgb(255 255 255 / 0.7)
            }

            .dark\:ring-zinc-800 {
                --tw-ring-opacity: 1;
                --tw-ring-color: rgb(39 39 42 / var(--tw-ring-opacity))
            }

            .dark\:hover\:text-white:hover {
                --tw-text-opacity: 1;
                color: rgb(255 255 255 / var(--tw-text-opacity))
            }

            .dark\:hover\:text-white\/70:hover {
                color: rgb(255 255 255 / 0.7)
            }

            .dark\:hover\:text-white\/80:hover {
                color: rgb(255 255 255 / 0.8)
            }

            .dark\:hover\:ring-zinc-700:hover {
                --tw-ring-opacity: 1;
                --tw-ring-color: rgb(63 63 70 / var(--tw-ring-opacity))
            }

            .dark\:focus-visible\:ring-\[\#FF2D20\]:focus-visible {
                --tw-ring-opacity: 1;
                --tw-ring-color: rgb(255 45 32 / var(--tw-ring-opacity))
            }

            .dark\:focus-visible\:ring-white:focus-visible {
                --tw-ring-opacity: 1;
                --tw-ring-color: rgb(255 255 255 / var(--tw-ring-opacity))
            }
        }
    </style>
    @endif
</head>

<body>

<div class="w-[1512px] h-[2606px] relative bg-[#edebf0]  overflow-hidden min-h-screen">
        <div
            class="w-[1307px] h-[752px] left-[102px] top-[110px] absolute bg-white rounded-tl-[100px] rounded-tr-[100px] shadow-[3px_21px_25.799999237060547px_1px_rgba(20,19,19,0.25)]">
        </div>
        <div
            class="left-[421px] top-[25px] absolute text-[#a86afc] text-[15px] font-semibold font-['Poppins'] leading-snug">
            Home</div>
        <button
            class="px-5 py-3 left-[1220.14px] top-[15px] absolute bg-[#e68369]/0 rounded-[29px] border border-black justify-center items-center gap-2.5 inline-flex">
            <a href="/admin" class="text-black text-base font-semibold font-['Poppins'] leading-normal">Sign In</a>
        </button>
        <div class="w-[1512px] h-[1008px] left-0 top-[862px] absolute bg-[#d7eff8]"></div>
        <div
            class="h-40 px-12 py-[30px] left-[292px] top-[927px] absolute bg-[#6c90c9] rounded-[20px] flex-col justify-start items-start gap-2.5 inline-flex overflow-hidden">
            <div class="py-[19px] flex-col justify-center items-start flex">
                <div class="w-[391px] text-[#f8f9ff] text-2xl font-semibold font-['Poppins'] leading-[33.60px]">Last
                    Additions</div>
                <div class="w-[646px] text-[#f8f9ff] text-xl font-normal font-['Poppins'] leading-7">View items added to
                    the repository in the past week.</div>
            </div>
        </div>
        <div
            class="h-40 px-12 py-[30px] left-[292px] top-[1111px] absolute bg-[#6c90c9] rounded-[20px] flex-col justify-start items-start gap-2.5 inline-flex overflow-hidden">
            <div class="py-[5px] flex-col justify-center items-start flex">
                <div class="w-[391px] text-[#f8f9ff] text-2xl font-semibold font-['Poppins'] leading-[33.60px]">Search
                    Repository</div>
                <div class="w-[819px] text-[#f8f9ff] text-xl font-normal font-['Poppins'] leading-7">Search the
                    repository using a full range of fields. Use the search fields at the top of the page for a quick
                    search</div>
            </div>
        </div>
        <div
            class="h-40 px-12 py-[30px] left-[292px] top-[1295px] absolute bg-[#6c90c9] rounded-[20px] flex-col justify-start items-start gap-2.5 inline-flex overflow-hidden">
            <div class="py-[19px] flex-col justify-center items-start flex">
                <div class="w-[391px] text-[#f8f9ff] text-2xl font-semibold font-['Poppins'] leading-[33.60px]">Browse
                    Repository</div>
                <div class="w-[646px] text-[#f8f9ff] text-xl font-normal font-['Poppins'] leading-7">Browse the items in
                    the repository</div>
            </div>
        </div>
        <div
            class="h-40 px-12 py-[30px] left-[292px] top-[1479px] absolute bg-[#6c90c9] rounded-[20px] flex-col justify-start items-start gap-2.5 inline-flex overflow-hidden">
            <div class="py-[19px] flex-col justify-center items-start flex">
                <div class="w-[391px] text-[#f8f9ff] text-2xl font-semibold font-['Poppins'] leading-[33.60px]">About
                    Repository</div>
                <div class="w-[646px] text-[#f8f9ff] text-xl font-normal font-['Poppins'] leading-7">More information
                    about this site</div>
            </div>
        </div>
        <div
            class="h-40 px-12 py-[30px] left-[292px] top-[1664px] absolute bg-[#6c90c9] rounded-[20px] flex-col justify-start items-start gap-2.5 inline-flex overflow-hidden">
            <div class="py-[19px] flex-col justify-center items-start flex">
                <div class="w-[391px] text-[#f8f9ff] text-2xl font-semibold font-['Poppins'] leading-[33.60px]">
                    Repository Policies</div>
                <div class="w-[646px] text-[#f8f9ff] text-xl font-normal font-['Poppins'] leading-7">policy for use of
                    material in this repository</div>
            </div>
        </div>
        <div class="w-[878px] h-[483px] left-[318px] top-[2102px] absolute bg-[#f7f7f7] rounded-[20px]"></div>
        <div class="left-[317px] top-[2051px] absolute text-black text-[25px] font-semibold font-['Poppins']">Downloads
        </div>
        <div class="w-[639px] h-[297px] left-[437px] top-[2169px] absolute">
            <div class="w-[596px] h-[297px] left-0 top-0 absolute">
                <div
                    class="left-[151px] top-[255px] absolute text-center text-[#1e2a5e] text-sm font-medium font-['Poppins']">
                    Desember<br />2023</div>
                <div
                    class="left-[284px] top-[255px] absolute text-center text-[#1e2a5e] text-sm font-medium font-['Poppins']">
                    Januari<br />2024</div>
                <div class="left-0 top-0 absolute text-center text-[#1e2a5e] text-sm font-medium font-['Poppins']">
                    10.000</div>
                <div
                    class="left-[2px] top-[66px] absolute text-center text-[#1e2a5e] text-sm font-medium font-['Poppins']">
                    8.000</div>
                <div
                    class="left-[3px] top-[132px] absolute text-center text-[#1e2a5e] text-sm font-medium font-['Poppins']">
                    3.000</div>
                <div
                    class="left-[18px] top-[189px] absolute text-center text-[#1e2a5e] text-sm font-medium font-['Poppins']">
                    0</div>
                <div
                    class="left-[406px] top-[255px] absolute text-center text-[#1e2a5e] text-sm font-medium font-['Poppins']">
                    Februari<br />2024</div>
                <div
                    class="left-[538px] top-[255px] absolute text-center text-[#1e2a5e] text-sm font-medium font-['Poppins']">
                    Maret<br />2024</div>
                <div
                    class="w-[72px] h-[108px] left-[152px] top-[102px] absolute bg-[#34c759] rounded-tl-[13px] rounded-tr-[13px]">
                </div>
                <div
                    class="w-[72px] h-[133px] left-[276px] top-[77px] absolute bg-[#fd521b] rounded-tl-[13px] rounded-tr-[13px]">
                </div>
                <div
                    class="w-[72px] h-[189px] left-[400px] top-[21px] absolute bg-[#4cd7f6] rounded-tl-[13px] rounded-tr-[13px]">
                </div>
                <div
                    class="w-[72px] h-[90px] left-[524px] top-[120px] absolute bg-[#007aff] rounded-tl-[13px] rounded-tr-[13px]">
                </div>
            </div>
            <div class="w-[578px] h-[0px] left-[61px] top-[210px] absolute border-2 border-[#1e2a5e]"></div>
        </div>
        <div class="w-1.5 h-1.5 left-[407px] top-[33px] absolute bg-black rounded-full"></div>
        <div class="left-[502px] top-[25px] absolute">
            <div class="left-[14px] top-0 absolute text-black text-[15px] font-semibold font-['Poppins'] leading-snug">
                About Us</div>
            <div class="w-1.5 h-1.5 left-0 top-[8px] absolute bg-[#ac72fb] rounded-full"></div>
        </div>
        <div class="left-[916px] top-[25px] absolute">
            <div class="left-[14px] top-0 absolute text-black text-[15px] font-semibold font-['Poppins'] leading-snug">
                Statistic</div>
            <div class="w-1.5 h-1.5 left-0 top-[8px] absolute bg-[#ac72fb] rounded-full"></div>
        </div>
        <div class="left-[809px] top-[25px] absolute">
            <div class="left-[14px] top-0 absolute text-black text-[15px] font-semibold font-['Poppins'] leading-snug">
                Policies</div>
            <div class="w-1.5 h-1.5 left-0 top-[8px] absolute bg-[#ac72fb] rounded-full"></div>
        </div>
        <div class="left-[725px] top-[25px] absolute">
            <div class="left-[14px] top-0 absolute text-black text-[15px] font-semibold font-['Poppins'] leading-snug">
                Help</div>
            <div class="w-1.5 h-1.5 left-0 top-[8px] absolute bg-[#ac72fb] rounded-full"></div>
        </div>
        <div class="w-[70px] left-[620px] top-[25px] absolute">
            <div class="left-[14px] top-0 absolute text-black text-[15px] font-semibold font-['Poppins'] leading-snug">
                Browse</div>
            <div class="w-1.5 h-1.5 left-0 top-[8px] absolute bg-[#ac72fb] rounded-full"></div>
        </div>
        <div class="w-[1200px] h-[553px] left-[157px] top-[210px] absolute">
            <div class="w-[1200px] h-[439px] left-0 top-0 absolute">
                <div class="w-[607px] h-[439px] left-0 top-0 absolute">
                    <div class="w-[607px] left-0 top-0 absolute"><span
                            class="text-black text-6xl font-normal font-['Poppins'] leading-[90px]">Selamat
                            Datang<br />di </span><span
                            class="text-[#6c90c9] text-6xl font-bold font-['Poppins'] leading-[90px]">Repository</span><span
                            class="text-[#6c90c9] text-6xl font-normal font-['Poppins'] leading-[90px]">
                            <br /></span><span
                            class="text-[#6c90c9] text-6xl font-bold font-['Poppins'] leading-[90px]">Informatika</span>
                    </div>
                    <div class="w-[521px] left-0 top-[271px] absolute text-black text-sm font-normal font-['Poppins']">
                        Repositori Universitas Kuningan merupakan layanan arsip online yang dikelola oleh perpustakaan
                        Universitas Kuningan. Dengan menggunakan EPrints sebagai repositori, website ini didirikan untuk
                        mengumpulkan, mengelola, menyimpan, melestarikan dan menyebarluaskansalinan digital hasil
                        intelektual Universitas Kuningan. Tujuan utama dari repositori ini adalah untuk menyediakan
                        dokumen jangka panjang, akses terbuka dan dengan mudah mengambil koleksi digital untuk mendukung
                        proses belajar-mengajar.</div>
                </div>
                <img class="w-[600px] h-[362px] left-[600px] top-[41px] absolute"
                    src="{{ asset('images/gambar.png')}}" />
            </div>
            <div
                class="h-[69px] px-5 py-2.5 left-[347px] top-[484px] absolute bg-[#d7eff8] rounded-[20px] flex-col justify-start items-start gap-2.5 inline-flex overflow-hidden">
                <div class="self-stretch justify-start items-center gap-[280px] inline-flex">
                    <div class="text-center text-black text-base font-normal font-['Poppins'] leading-normal">Insert
                        Keyword Here......</div>
                    <div
                        class="px-[27px] py-3 bg-[#6c90c9] rounded-[18px] justify-start items-start gap-2.5 flex overflow-hidden">
                        <div
                            class="w-[25px] h-[25px] pl-[3.12px] pr-[3.13px] pt-[3.12px] pb-[3.13px] justify-center items-center flex overflow-hidden">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>
