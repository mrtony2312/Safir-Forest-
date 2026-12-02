<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" prefix="og: https://ogp.me/ns#">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <meta name="google-site-verification" content="bQXA8IV-eN7zC6-lMGmKttDppB7YVHmEL4pVx57G5G0" />


    <!-- SEO -->
    <title>@yield('title', 'Safir Forest')</title>
    <meta name="description" content="@yield('meta_description', 'Safir Forest – pellet di legno, legna da ardere, bricchetti di legno e stufe a pellet.')" />
    <meta name="robots" content="index, follow, max-snippet:-1, max-video-preview:-1, max-image-preview:large" />
    <link rel="canonical" href="{{ url()->current() }}" />
    <meta property="og:locale" content="{{ app()->getLocale() }}_{{ strtoupper(app()->getLocale()) }}" />
    <meta property="og:type" content="website" />
    <meta property="og:title" content="@yield('title', 'Safir Forest')" />
    <meta property="og:description" content="@yield('meta_description', 'Safir Forest')" />
    <meta property="og:url" content="{{ url()->current() }}" />
    <meta property="og:site_name" content="Safir Forest" />
    <meta property="og:updated_time" content="2026-08-22T12:46:41+02:00" />
    <meta property="article:published_time" content="2022-04-14T09:29:30+02:00" />
    <meta property="article:modified_time" content="2026-08-22T12:46:41+02:00" />
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="@yield('title', 'Safir Forest')" />
    <meta name="twitter:description" content="@yield('meta_description', 'Safir Forest')" />
    <meta name="twitter:label1" content="Scritto da" />
    <meta name="twitter:data1" content="Safir Forest" />
    <meta name="twitter:label2" content="Tempo di lettura" />
    <meta name="twitter:data2" content="3 minuti" />
    <script type="application/ld+json">
        {
            "@@context": "https://schema.org",
            "@@graph": [
                {
                    "@@type": "Organization",
                    "@@id": "{{ url('/#organization') }}",
                    "name": "Safir Forest",
                    "legalName": "SAFIR FOREST TRANS SRL",
                    "url": "{{ url('/') }}",
                    "vatID": "RO35873873",
                    "taxID": "35873873",
                    "logo": "{{ asset('images/logo-safir.png') }}",
                    "address": {
                    "@@type": "PostalAddress",
                        "streetAddress": "Șoseaua Centurii",
                        "postalCode": "077120",
                        "addressLocality": "Jilava",
                        "addressRegion": "Ilfov",
                        "addressCountry": "RO"
                    }
                },
                {
                    "@@type": "WebSite",
                    "@@id": "{{ url('/#website') }}",
                    "url": "{{ url('/') }}",
                    "name": "Safir Forest",
                    "inLanguage": "{{ app()->getLocale() }}",
                    "publisher": { "@@id": "{{ url('/#organization') }}" }
                }
            ]
        }
    </script>
    <!-- /SEO -->

    <style id="wp-img-auto-sizes-contain-inline-css">
        img:is([sizes=auto i],[sizes^="auto," i]) {
            contain-intrinsic-size: 3000px 1500px
        }

        /*# sourceURL=wp-img-auto-sizes-contain-inline-css */
    </style>
    <style id="wp-emoji-styles-inline-css">
        img.wp-smiley,
        img.emoji {
            display: inline !important;
            border: none !important;
            box-shadow: none !important;
            height: 1em !important;
            width: 1em !important;
            margin: 0 0.07em !important;
            vertical-align: -0.1em !important;
            background: none !important;
            padding: 0 !important;
        }

        /*# sourceURL=wp-emoji-styles-inline-css */
    </style>
    <style id="classic-theme-styles-inline-css">
        /*! This file is auto-generated */
        .wp-block-button__link {
            color: #fff;
            background-color: #32373c;
            border-radius: 9999px;
            box-shadow: none;
            text-decoration: none;
            padding: calc(.667em + 2px) calc(1.333em + 2px);
            font-size: 1.125em
        }

        .wp-block-file__button {
            background: #32373c;
            color: #fff;
            text-decoration: none
        }

        /*# sourceURL=/wp-includes/css/classic-themes.min.css */
    </style>
    <style id="global-styles-inline-css">
        :root {
            --wp--preset--aspect-ratio--square: 1;
            --wp--preset--aspect-ratio--4-3: 4/3;
            --wp--preset--aspect-ratio--3-4: 3/4;
            --wp--preset--aspect-ratio--3-2: 3/2;
            --wp--preset--aspect-ratio--2-3: 2/3;
            --wp--preset--aspect-ratio--16-9: 16/9;
            --wp--preset--aspect-ratio--9-16: 9/16;
            --wp--preset--color--black: #000000;
            --wp--preset--color--cyan-bluish-gray: #abb8c3;
            --wp--preset--color--white: #ffffff;
            --wp--preset--color--pale-pink: #f78da7;
            --wp--preset--color--vivid-red: #cf2e2e;
            --wp--preset--color--luminous-vivid-orange: #ff6900;
            --wp--preset--color--luminous-vivid-amber: #fcb900;
            --wp--preset--color--light-green-cyan: #7bdcb5;
            --wp--preset--color--vivid-green-cyan: #00d084;
            --wp--preset--color--pale-cyan-blue: #8ed1fc;
            --wp--preset--color--vivid-cyan-blue: #0693e3;
            --wp--preset--color--vivid-purple: #9b51e0;
            --wp--preset--gradient--vivid-cyan-blue-to-vivid-purple: linear-gradient(135deg, rgb(6, 147, 227) 0%, rgb(155, 81, 224) 100%);
            --wp--preset--gradient--light-green-cyan-to-vivid-green-cyan: linear-gradient(135deg, rgb(122, 220, 180) 0%, rgb(0, 208, 130) 100%);
            --wp--preset--gradient--luminous-vivid-amber-to-luminous-vivid-orange: linear-gradient(135deg, rgb(252, 185, 0) 0%, rgb(255, 105, 0) 100%);
            --wp--preset--gradient--luminous-vivid-orange-to-vivid-red: linear-gradient(135deg, rgb(255, 105, 0) 0%, rgb(207, 46, 46) 100%);
            --wp--preset--gradient--very-light-gray-to-cyan-bluish-gray: linear-gradient(135deg, rgb(238, 238, 238) 0%, rgb(169, 184, 195) 100%);
            --wp--preset--gradient--cool-to-warm-spectrum: linear-gradient(135deg, rgb(74, 234, 220) 0%, rgb(151, 120, 209) 20%, rgb(207, 42, 186) 40%, rgb(238, 44, 130) 60%, rgb(251, 105, 98) 80%, rgb(254, 248, 76) 100%);
            --wp--preset--gradient--blush-light-purple: linear-gradient(135deg, rgb(255, 206, 236) 0%, rgb(152, 150, 240) 100%);
            --wp--preset--gradient--blush-bordeaux: linear-gradient(135deg, rgb(254, 205, 165) 0%, rgb(254, 45, 45) 50%, rgb(107, 0, 62) 100%);
            --wp--preset--gradient--luminous-dusk: linear-gradient(135deg, rgb(255, 203, 112) 0%, rgb(199, 81, 192) 50%, rgb(65, 88, 208) 100%);
            --wp--preset--gradient--pale-ocean: linear-gradient(135deg, rgb(255, 245, 203) 0%, rgb(182, 227, 212) 50%, rgb(51, 167, 181) 100%);
            --wp--preset--gradient--electric-grass: linear-gradient(135deg, rgb(202, 248, 128) 0%, rgb(113, 206, 126) 100%);
            --wp--preset--gradient--midnight: linear-gradient(135deg, rgb(2, 3, 129) 0%, rgb(40, 116, 252) 100%);
            --wp--preset--font-size--small: 13px;
            --wp--preset--font-size--medium: 20px;
            --wp--preset--font-size--large: 36px;
            --wp--preset--font-size--x-large: 42px;
            --wp--preset--spacing--20: 0.44rem;
            --wp--preset--spacing--30: 0.67rem;
            --wp--preset--spacing--40: 1rem;
            --wp--preset--spacing--50: 1.5rem;
            --wp--preset--spacing--60: 2.25rem;
            --wp--preset--spacing--70: 3.38rem;
            --wp--preset--spacing--80: 5.06rem;
            --wp--preset--shadow--natural: 6px 6px 9px rgba(0, 0, 0, 0.2);
            --wp--preset--shadow--deep: 12px 12px 50px rgba(0, 0, 0, 0.4);
            --wp--preset--shadow--sharp: 6px 6px 0px rgba(0, 0, 0, 0.2);
            --wp--preset--shadow--outlined: 6px 6px 0px -3px rgb(255, 255, 255), 6px 6px rgb(0, 0, 0);
            --wp--preset--shadow--crisp: 6px 6px 0px rgb(0, 0, 0);
        }

        .wp-block-button {
            --wp--preset--dimension--25: 25%;
            --wp--preset--dimension--50: 50%;
            --wp--preset--dimension--75: 75%;
            --wp--preset--dimension--100: 100%;
        }

        :where(body) {
            margin: 0;
        }

        :where(.is-layout-flex) {
            gap: 0.5em;
        }

        :where(.is-layout-grid) {
            gap: 0.5em;
        }

        body .is-layout-flex {
            display: flex;
        }

        .is-layout-flex {
            flex-wrap: wrap;
            align-items: center;
        }

        .is-layout-flex> :is(*, div) {
            margin: 0;
        }

        body .is-layout-grid {
            display: grid;
        }

        .is-layout-grid> :is(*, div) {
            margin: 0;
        }

        body {
            padding-top: 0px;
            padding-right: 0px;
            padding-bottom: 0px;
            padding-left: 0px;
        }

        :root :where(.wp-element-button, .wp-block-button__link) {
            background-color: #32373c;
            border-width: 0;
            color: #fff;
            font-family: inherit;
            font-size: inherit;
            font-style: inherit;
            font-weight: inherit;
            letter-spacing: inherit;
            line-height: inherit;
            padding-top: calc(0.667em + 2px);
            padding-right: calc(1.333em + 2px);
            padding-bottom: calc(0.667em + 2px);
            padding-left: calc(1.333em + 2px);
            text-decoration: none;
            text-transform: inherit;
        }

        .has-black-color {
            color: var(--wp--preset--color--black) !important;
        }

        .has-cyan-bluish-gray-color {
            color: var(--wp--preset--color--cyan-bluish-gray) !important;
        }

        .has-white-color {
            color: var(--wp--preset--color--white) !important;
        }

        .has-pale-pink-color {
            color: var(--wp--preset--color--pale-pink) !important;
        }

        .has-vivid-red-color {
            color: var(--wp--preset--color--vivid-red) !important;
        }

        .has-luminous-vivid-orange-color {
            color: var(--wp--preset--color--luminous-vivid-orange) !important;
        }

        .has-luminous-vivid-amber-color {
            color: var(--wp--preset--color--luminous-vivid-amber) !important;
        }

        .has-light-green-cyan-color {
            color: var(--wp--preset--color--light-green-cyan) !important;
        }

        .has-vivid-green-cyan-color {
            color: var(--wp--preset--color--vivid-green-cyan) !important;
        }

        .has-pale-cyan-blue-color {
            color: var(--wp--preset--color--pale-cyan-blue) !important;
        }

        .has-vivid-cyan-blue-color {
            color: var(--wp--preset--color--vivid-cyan-blue) !important;
        }

        .has-vivid-purple-color {
            color: var(--wp--preset--color--vivid-purple) !important;
        }

        .has-black-background-color {
            background-color: var(--wp--preset--color--black) !important;
        }

        .has-cyan-bluish-gray-background-color {
            background-color: var(--wp--preset--color--cyan-bluish-gray) !important;
        }

        .has-white-background-color {
            background-color: var(--wp--preset--color--white) !important;
        }

        .has-pale-pink-background-color {
            background-color: var(--wp--preset--color--pale-pink) !important;
        }

        .has-vivid-red-background-color {
            background-color: var(--wp--preset--color--vivid-red) !important;
        }

        .has-luminous-vivid-orange-background-color {
            background-color: var(--wp--preset--color--luminous-vivid-orange) !important;
        }

        .has-luminous-vivid-amber-background-color {
            background-color: var(--wp--preset--color--luminous-vivid-amber) !important;
        }

        .has-light-green-cyan-background-color {
            background-color: var(--wp--preset--color--light-green-cyan) !important;
        }

        .has-vivid-green-cyan-background-color {
            background-color: var(--wp--preset--color--vivid-green-cyan) !important;
        }

        .has-pale-cyan-blue-background-color {
            background-color: var(--wp--preset--color--pale-cyan-blue) !important;
        }

        .has-vivid-cyan-blue-background-color {
            background-color: var(--wp--preset--color--vivid-cyan-blue) !important;
        }

        .has-vivid-purple-background-color {
            background-color: var(--wp--preset--color--vivid-purple) !important;
        }

        .has-black-border-color {
            border-color: var(--wp--preset--color--black) !important;
        }

        .has-cyan-bluish-gray-border-color {
            border-color: var(--wp--preset--color--cyan-bluish-gray) !important;
        }

        .has-white-border-color {
            border-color: var(--wp--preset--color--white) !important;
        }

        .has-pale-pink-border-color {
            border-color: var(--wp--preset--color--pale-pink) !important;
        }

        .has-vivid-red-border-color {
            border-color: var(--wp--preset--color--vivid-red) !important;
        }

        .has-luminous-vivid-orange-border-color {
            border-color: var(--wp--preset--color--luminous-vivid-orange) !important;
        }

        .has-luminous-vivid-amber-border-color {
            border-color: var(--wp--preset--color--luminous-vivid-amber) !important;
        }

        .has-light-green-cyan-border-color {
            border-color: var(--wp--preset--color--light-green-cyan) !important;
        }

        .has-vivid-green-cyan-border-color {
            border-color: var(--wp--preset--color--vivid-green-cyan) !important;
        }

        .has-pale-cyan-blue-border-color {
            border-color: var(--wp--preset--color--pale-cyan-blue) !important;
        }

        .has-vivid-cyan-blue-border-color {
            border-color: var(--wp--preset--color--vivid-cyan-blue) !important;
        }

        .has-vivid-purple-border-color {
            border-color: var(--wp--preset--color--vivid-purple) !important;
        }

        .has-vivid-cyan-blue-to-vivid-purple-gradient-background {
            background: var(--wp--preset--gradient--vivid-cyan-blue-to-vivid-purple) !important;
        }

        .has-light-green-cyan-to-vivid-green-cyan-gradient-background {
            background: var(--wp--preset--gradient--light-green-cyan-to-vivid-green-cyan) !important;
        }

        .has-luminous-vivid-amber-to-luminous-vivid-orange-gradient-background {
            background: var(--wp--preset--gradient--luminous-vivid-amber-to-luminous-vivid-orange) !important;
        }

        .has-luminous-vivid-orange-to-vivid-red-gradient-background {
            background: var(--wp--preset--gradient--luminous-vivid-orange-to-vivid-red) !important;
        }

        .has-very-light-gray-to-cyan-bluish-gray-gradient-background {
            background: var(--wp--preset--gradient--very-light-gray-to-cyan-bluish-gray) !important;
        }

        .has-cool-to-warm-spectrum-gradient-background {
            background: var(--wp--preset--gradient--cool-to-warm-spectrum) !important;
        }

        .has-blush-light-purple-gradient-background {
            background: var(--wp--preset--gradient--blush-light-purple) !important;
        }

        .has-blush-bordeaux-gradient-background {
            background: var(--wp--preset--gradient--blush-bordeaux) !important;
        }

        .has-luminous-dusk-gradient-background {
            background: var(--wp--preset--gradient--luminous-dusk) !important;
        }

        .has-pale-ocean-gradient-background {
            background: var(--wp--preset--gradient--pale-ocean) !important;
        }

        .has-electric-grass-gradient-background {
            background: var(--wp--preset--gradient--electric-grass) !important;
        }

        .has-midnight-gradient-background {
            background: var(--wp--preset--gradient--midnight) !important;
        }

        .has-small-font-size {
            font-size: var(--wp--preset--font-size--small) !important;
        }

        .has-medium-font-size {
            font-size: var(--wp--preset--font-size--medium) !important;
        }

        .has-large-font-size {
            font-size: var(--wp--preset--font-size--large) !important;
        }

        .has-x-large-font-size {
            font-size: var(--wp--preset--font-size--x-large) !important;
        }

        :root :where(.wp-block-icon svg) {
            width: 24px;
        }

        :where(.wp-block-gallery.is-layout-flex) {
            gap: var(--wp--style--gallery-gap-default, var(--gallery-block--gutter-size, var(--wp--style--block-gap, 0.5em)));
        }

        :where(.wp-block-gallery.is-layout-grid) {
            gap: var(--wp--style--gallery-gap-default, var(--gallery-block--gutter-size, var(--wp--style--block-gap, 0.5em)));
        }

        :where(.wp-block-latest-posts.is-layout-flex) {
            gap: 1.25em;
        }

        :where(.wp-block-latest-posts.is-layout-grid) {
            gap: 1.25em;
        }

        :where(.wp-block-post-template.is-layout-flex) {
            gap: 1.25em;
        }

        :where(.wp-block-post-template.is-layout-grid) {
            gap: 1.25em;
        }

        :where(.wp-block-term-template.is-layout-flex) {
            gap: 1.25em;
        }

        :where(.wp-block-term-template.is-layout-grid) {
            gap: 1.25em;
        }

        :where(.wp-block-columns.is-layout-flex) {
            gap: 2em;
        }

        :where(.wp-block-columns.is-layout-grid) {
            gap: 2em;
        }

        :root :where(.wp-block-pullquote) {
            font-size: 1.5em;
            line-height: 1.6;
        }

        /*# sourceURL=global-styles-inline-css */
    </style>
    <link rel='stylesheet' id='contact-form-7-css'
        href='/wp-content/plugins/contact-form-7/includes/css/styles.css?ver=6.1.6' media='all' />
    <style id="woocommerce-inline-inline-css">
        .woocommerce form .form-row .required {
            visibility: visible;
        }

        /*# sourceURL=woocommerce-inline-inline-css */
    </style>
    <link rel='stylesheet' id='wcboost-products-compare-css'
        href='/wp-content/plugins/wcboost-products-compare/assets/css/compare.css?ver=1.1.0' media='all' />
    <link rel='stylesheet' id='wcboost-variation-swatches-css'
        href='/wp-content/plugins/wcboost-variation-swatches/assets/css/frontend.css?ver=1.1.3' media='all' />
    <style id="wcboost-variation-swatches-inline-css">
        :root {
            --wcboost-swatches-item-width: 30px;
            --wcboost-swatches-item-height: 30px;
        }

        /*# sourceURL=wcboost-variation-swatches-inline-css */
    </style>
    <link rel='stylesheet' id='wcboost-wishlist-css'
        href='/wp-content/plugins/wcboost-wishlist/assets/css/wishlist.css?ver=1.3.0' media='all' />
    <link rel='stylesheet' id='select2-css' href='/wp-content/plugins/woocommerce/assets/css/select2.css?ver=10.8.1'
        media='all' />
    <link rel='stylesheet' id='motta-deals-css'
        href='/wp-content/plugins/motta-addons/modules/product-deals/assets/deals.css?ver=1.0.0' media='all' />
    <link rel='stylesheet' id='motta-size-guide-content-css'
        href='/wp-content/plugins/motta-addons/modules/size-guide/assets/css/size-guide.css?ver=1.0' media='all' />
    <link rel='stylesheet' id='swiper-css'
        href='/wp-content/plugins/elementor/assets/lib/swiper/v8/css/swiper.min.css?ver=8.4.5' media='all' />
    <link rel='stylesheet' id='motta-css' href='/wp-content/themes/motta/style.css?ver=20250115' media='all' />
    <link rel='stylesheet' id='cart-panel-css' href="{{ asset('css/cart-panel.css') }}?ver=3" media='all' />
    <link rel='stylesheet' id='catalog-css' href="{{ asset('css/catalog.css') }}?ver=7" media='all' />
    <link rel='stylesheet' id='checkout-css' href="{{ asset('css/checkout.css') }}?ver=4" media='all' />
    <link rel='stylesheet' id='pages-css' href="{{ asset('css/pages.css') }}?ver=7" media='all' />
    <style id="motta-inline-css">
        body {}

        body,
        .block-editor .editor-styles-wrapper {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Oxygen-Sans, Ubuntu, Cantarell, "Helvetica Neue", sans-serif;
        }

        #site-header .header-main .site-header__container,
        #site-header .header-sticky .site-header__container,
        #site-header .header-mobile-main .site-header__container,
        #site-header .header-mobile-sticky .site-header__container {
            position: relative;
            align-items: center;
        }

        #site-header .header-main,
        #site-header .header-sticky {
            height: auto !important;
            overflow: visible;
        }

        #site-header .header-main .site-header__container,
        #site-header .header-sticky .site-header__container {
            min-height: 112px;
        }

        #site-header .header-left-items {
            position: static !important;
        }

        #site-header .header-logo {
            position: absolute;
            left: 50%;
            top: 50%;
            transform: translate(-50%, -50%);
            z-index: 4;
            margin: 0 !important;
            line-height: 0;
            pointer-events: none;
        }

        .header-logo>a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            line-height: 0;
            pointer-events: auto;
        }

        .header-logo>a img,
        .header-logo>a svg {
            display: block;
            width: auto;
            height: 96px;
            max-width: 240px;
            object-fit: contain;
            background: transparent;
        }

        .header-logo .site-title {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        #site-header .site-header__desktop .header-center-items {
            flex: 1 1 auto;
            justify-content: flex-start;
            min-width: 0;
            max-width: calc(50% - 150px);
            margin-right: auto;
        }

        #site-header .site-header__desktop .header-search {
            width: 100%;
            max-width: 100% !important;
        }

        .site-header__mobile .header-logo>a img,
        .site-header__mobile .header-logo>a svg {
            width: auto;
            height: 72px;
            max-width: min(200px, 50vw);
        }

        .site-header__mobile .header-mobile-main,
        .site-header__mobile .header-mobile-sticky {
            height: auto !important;
            max-height: none !important;
            overflow: visible !important;
        }

        .site-header__mobile .header-mobile-main .site-header__container,
        .site-header__mobile .header-mobile-sticky .site-header__container {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-height: 100px;
        }

        .site-header__mobile .header-mobile-main .header-left-items,
        .site-header__mobile .header-mobile-sticky .header-left-items {
            flex: 0 0 auto;
            z-index: 2;
        }

        .site-header__mobile .header-mobile-main .header-right-items,
        .site-header__mobile .header-mobile-sticky .header-right-items {
            flex: 0 0 auto;
            margin-left: auto;
            z-index: 2;
        }

        .site-header__mobile .header-mobile-main .header-logo,
        .site-header__mobile .header-mobile-sticky .header-logo {
            left: 50%;
            z-index: 4;
        }

        .site-header__mobile .header-mobile-main .header-logo>a,
        .site-header__mobile .header-mobile-sticky .header-logo>a {
            pointer-events: auto;
        }

        .header-empty-space {
            min-width: 266px;
        }

        #site-header .header-v11 .header-main {
            display: none;
        }

        .site-header__section.header-v3 .header-search--form.motta-skin--base,
        .site-header__section.header-v3 .header-search--form.motta-skin--text {
            --mt-input__border-width: 2px
        }

        .site-header__section.header-v3 .header-search--simple .motta-type--input-text {
            border-width: var(--mt-input__border-width);
            border-style: solid;
            border-color: #dadfe3;
        }

        .site-header__section.header-v3 {
            --mt-header-bc: #fff;
            --mt-header-color: #1d2128;
            --mt-header-border-color: #ecf0f4;
            --mt-header-sub-text-color: #7c818b;
        }

        .site-header__section.header-v9 .header-sticky:not(.header-bottom) {
            --mt-header-bc: #fff;
            --mt-header-color: #1d2128
        }

        .site-header__section.header-v3 .header-main {
            --mt-header-main-background-color: #fff;
            --mt-header-main-text-color: #1d2128
        }

        .site-header__section.header-v9 .header-mobile-bottom {
            --mt-header-mobile-bottom-bc: #fff;
            --mt-header-mobile-bottom-tc: #1d2128
        }

        @media (max-width: 1024px) {
            .site-header__mobile {
                display: block;
            }
        }

        @media (max-width: 1024px) {
            .site-header__desktop {
                display: none;
            }
        }

        .site-content-custom-top-spacing #site-content {
            padding-top: 63px;
        }

        .site-content-custom-bottom-spacing #site-content {
            padding-bottom: 63px;
        }

        @media (max-width: 767px) {
            .footer-mobile {
                display: block;
            }
        }

        @media (max-width: 767px) {
            .footer-main:not(.show-on-mobile) {
                display: none;
            }
        }

        .topbar {
            background-color: #ecf0f4;
        }

        .topbar:before {
            display: none;
        }

        .topbar,
        .topbar-navigation .nav-menu>li>a,
        .topbar .motta-location,
        .topbar .socials-navigation .nav-menu a,
        .topbar .header-preferences {
            color: #1d2128;
        }

        /*# sourceURL=motta-inline-css */
    </style>
    <link rel='stylesheet' id='elementor-frontend-css'
        href='/wp-content/plugins/elementor/assets/css/frontend.min.css?ver=4.1.1' media='all' />
    <style id="elementor-frontend-inline-css">
        .e-heading-base a,
        .e-paragraph-base a {
            all: unset;
            cursor: pointer;

            }form[data-element_type="e-form"].form-state-success [data-element_type="e-form-success-message"],
            form[data-element_type="e-form"].form-state-error [data-element_type="e-form-error-message"] {
                display: block;
            }

            /*# sourceURL=elementor-frontend-inline-css */
    </style>
    <link rel='stylesheet' id='elementor-post-3518-css'
        href='/wp-content/uploads/elementor/css/post-3518.css?ver=1790243122' media='all' />
    <link rel='stylesheet' id='elementor-post-4128-css'
        href='/wp-content/uploads/elementor/css/post-4128.css?ver=1790243122' media='all' />
    <link rel='stylesheet' id='motta-child-css' href='/wp-content/themes/motta-child/style.css?ver=7.1.2'
        media='all' />
    <link rel='stylesheet' id='motta-woocommerce-style-css'
        href='/wp-content/themes/motta/woocommerce.css?ver=20250115' media='all' />
    <style id="motta-woocommerce-style-inline-css">
        ul.products li.product .woocommerce-loop-product__title {
            height: 2.25rem;
            overflow: hidden
        }

        .woocommerce-badges .onsale {
            background-color: #ff311c
        }

        .woocommerce-badges .onsale {
            color: #ffffff
        }

        .woocommerce-badges .new {
            background-color: #3fb981
        }

        .woocommerce-badges .new {
            color: #ffffff
        }

        .woocommerce-badges .featured {
            background-color: #ff7316
        }

        .woocommerce-badges .featured {
            color: #ffffff
        }

        .woocommerce-badges .sold-out {
            background-color: #e0e0e0
        }

        .woocommerce-badges .sold-out {
            color: #ffffff
        }

        .motta-single-product-sale {
            background-image: url(/wp-content/themes/motta/images/bg-deal.jpg);
        }

        :root {
            --wcboost-swatches-item-gap: 0;
        }

        .wcboost-variation-swatches--catalog {
            --wcboost-swatches-item-gap: 8px;
            --wcboost-swatches-button-font-size: 14px;
            --wcboost-swatches-label-font-size: 14px;
        }

        .single-product div.product .wcboost-variation-swatches__item {
            display: inline-flex;
        }

        /*# sourceURL=motta-woocommerce-style-inline-css */
    </style>
    <link rel='stylesheet' id='elementor-post-8-css'
        href='/wp-content/uploads/elementor/css/post-8.css?ver=1790243122' media='all' />
    <link rel='stylesheet' id='widget-icon-box-css'
        href='/wp-content/plugins/elementor/assets/css/widget-icon-box.min.css?ver=4.1.1' media='all' />
    <link rel='stylesheet' id='elementor-post-4442-css'
        href='/wp-content/uploads/elementor/css/post-4442.css?ver=1790243200' media='all' />
    <link rel='stylesheet' id='base-desktop-css'
        href='/wp-content/uploads/elementor/css/base-desktop.css?ver=6ab4f156be7bd' media='all' />
    <link rel='stylesheet' id='local-4442-frontend-desktop-css'
        href='/wp-content/uploads/elementor/css/local-4442-frontend-desktop.css?ver=6ab4f156c1449' media='all' />
    <link rel='stylesheet' id='elementor-gf-fonts-css' href='{{ asset('fonts/fonts.css') }}' media='all' />
    <script type="text/template" id="tmpl-variation-template">
    @verbatim
        <div class="woocommerce-variation-description">{{{ data.variation.variation_description }}}</div>
        <div class="woocommerce-variation-price">{{{ data.variation.price_html }}}</div>
        <div class="woocommerce-variation-availability">{{{ data.variation.availability_html }}}</div>
    @endverbatim
    </script>
    <script type="text/template" id="tmpl-unavailable-variation-template">
	<p role="alert">Questo prodotto non è al momento disponibile. Seleziona un’altra combinazione.</p>
    </script>
    <script id="jquery-core-js" src="/wp-includes/js/jquery/jquery.min.js?ver=3.7.1"></script>
    <script id="jquery-migrate-js" src="/wp-includes/js/jquery/jquery-migrate.min.js?ver=3.4.1"></script>
    <script id="underscore-js" src="/wp-includes/js/underscore.min.js?ver=1.13.8"></script>
    <script id="motta-size-guide-content-js"
        src="/wp-content/plugins/motta-addons/modules/size-guide/assets/js/size-guide-tab.js?ver=7.1.2"></script>
    <link rel="https://api.w.org/" href="/wp-json/" />
    <link rel="alternate" title="JSON" type="application/json" href="/wp-json/wp/v2/pages/4442" />
    <link rel="EditURI" type="application/rsd+xml" title="RSD" href="/xmlrpc.php?rsd" />
    <meta name="generator" content="WordPress 7.1.2" />
    <link rel='shortlink' href='/' />
    <!-- HFCM by 99 Robots - Snippet # 1: Button buy now -->
    <script>
        function translateBuyNow() {
            document.querySelectorAll('.motta-buy-now-button').forEach(button => {
                if (button.textContent.trim() === 'Buy Now') {
                    button.textContent = 'Acquista ora';
                }
            });
        }

        document.addEventListener("DOMContentLoaded", function() {
            translateBuyNow();
            // Observe les changements DOM (AJAX)
            const observer = new MutationObserver(translateBuyNow);
            observer.observe(document.body, {
                childList: true,
                subtree: true
            });
        });
    </script>
    <!-- /end HFCM by 99 Robots -->
    <meta name="og:url" content="/" /> <noscript>
        <style>
            .woocommerce-product-gallery {
                opacity: 1 !important;
            }
        </style>
    </noscript>
    <meta name="generator"
        content="Elementor 4.1.1; features: e_font_icon_svg, additional_custom_breakpoints; settings: css_print_method-external, google_font-enabled, font_display-swap">
    <style>
        .e-con.e-parent:nth-of-type(n+4):not(.e-lazyloaded):not(.e-no-lazyload),
        .e-con.e-parent:nth-of-type(n+4):not(.e-lazyloaded):not(.e-no-lazyload) * {
            background-image: none !important;
        }

        @media screen e (max-height: 1024px) {

            .e-con.e-parent:nth-of-type(n+3):not(.e-lazyloaded):not(.e-no-lazyload),
            .e-con.e-parent:nth-of-type(n+3):not(.e-lazyloaded):not(.e-no-lazyload) * {
                background-image: none !important;
            }
        }

        @media screen e (max-height: 640px) {

            .e-con.e-parent:nth-of-type(n+2):not(.e-lazyloaded):not(.e-no-lazyload),
            .e-con.e-parent:nth-of-type(n+2):not(.e-lazyloaded):not(.e-no-lazyload) * {
                background-image: none !important;
            }
        }
    </style>
    <link rel="icon" href="{{ asset('images/logo-safir.png') }}" type="image/png" />
    <link rel="apple-touch-icon" href="{{ asset('images/logo-safir.png') }}" />
    <style id="wp-custom-css">
        .single-product div.product .product_meta .posted_in {
            display: none
        }

        .single-product div.product .motta-dropdown__content .wp-block-column {
            width: 100%;
        }

        .single-product div.product .motta-dropdown__content .wp-block-column.left,
        .single-product div.product.motta-dropdown__content .wp-block-column.right {
            display: none;
        }

        .single-product div.product .motta-dropdown__content .wp-block-column h3 {
            font-size: 18px !important;
            margin-top: 20px;
        }

        .header-search__button {
            background:
                #3449ca
        }

        .single-product-extra-content {
            display: none !important;
        }
    </style>
    <style id="kirki-inline-styles">
        .site-header .header-logo {
            font-size: 30px;
            font-weight: 700;
            text-transform: uppercase;
        }

        /* latin-ext */
        @font-face {
            font-family: 'Outfit';
            font-style: normal;
            font-weight: 500;
            font-display: swap;
            src: url(/wp-content/fonts/outfit/QGYvz_MVcBeNP4NJuktqQ4E.woff2) format('woff2');
            unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF;
        }

        /* latin */
        @font-face {
            font-family: 'Outfit';
            font-style: normal;
            font-weight: 500;
            font-display: swap;
            src: url(/wp-content/fonts/outfit/QGYvz_MVcBeNP4NJtEtq.woff2) format('woff2');
            unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
        }

        /* latin-ext */
        @font-face {
            font-family: 'Outfit';
            font-style: normal;
            font-weight: 700;
            font-display: swap;
            src: url(/wp-content/fonts/outfit/QGYvz_MVcBeNP4NJuktqQ4E.woff2) format('woff2');
            unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF;
        }

        /* latin */
        @font-face {
            font-family: 'Outfit';
            font-style: normal;
            font-weight: 700;
            font-display: swap;
            src: url(/wp-content/fonts/outfit/QGYvz_MVcBeNP4NJtEtq.woff2) format('woff2');
            unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
        }

        /* latin-ext */
        @font-face {
            font-family: 'Outfit';
            font-style: normal;
            font-weight: 500;
            font-display: swap;
            src: url(/wp-content/fonts/outfit/QGYvz_MVcBeNP4NJuktqQ4E.woff2) format('woff2');
            unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF;
        }

        /* latin */
        @font-face {
            font-family: 'Outfit';
            font-style: normal;
            font-weight: 500;
            font-display: swap;
            src: url(/wp-content/fonts/outfit/QGYvz_MVcBeNP4NJtEtq.woff2) format('woff2');
            unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
        }

        /* latin-ext */
        @font-face {
            font-family: 'Outfit';
            font-style: normal;
            font-weight: 700;
            font-display: swap;
            src: url(/wp-content/fonts/outfit/QGYvz_MVcBeNP4NJuktqQ4E.woff2) format('woff2');
            unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF;
        }

        /* latin */
        @font-face {
            font-family: 'Outfit';
            font-style: normal;
            font-weight: 700;
            font-display: swap;
            src: url(/wp-content/fonts/outfit/QGYvz_MVcBeNP4NJtEtq.woff2) format('woff2');
            unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
        }

        /* latin-ext */
        @font-face {
            font-family: 'Outfit';
            font-style: normal;
            font-weight: 500;
            font-display: swap;
            src: url(/wp-content/fonts/outfit/QGYvz_MVcBeNP4NJuktqQ4E.woff2) format('woff2');
            unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF;
        }

        /* latin */
        @font-face {
            font-family: 'Outfit';
            font-style: normal;
            font-weight: 500;
            font-display: swap;
            src: url(/wp-content/fonts/outfit/QGYvz_MVcBeNP4NJtEtq.woff2) format('woff2');
            unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
        }

        /* latin-ext */
        @font-face {
            font-family: 'Outfit';
            font-style: normal;
            font-weight: 700;
            font-display: swap;
            src: url(/wp-content/fonts/outfit/QGYvz_MVcBeNP4NJuktqQ4E.woff2) format('woff2');
            unicode-range: U+0100-02BA, U+02BD-02C5, U+02C7-02CC, U+02CE-02D7, U+02DD-02FF, U+0304, U+0308, U+0329, U+1D00-1DBF, U+1E00-1E9F, U+1EF2-1EFF, U+2020, U+20A0-20AB, U+20AD-20C0, U+2113, U+2C60-2C7F, U+A720-A7FF;
        }

        /* latin */
        @font-face {
            font-family: 'Outfit';
            font-style: normal;
            font-weight: 700;
            font-display: swap;
            src: url(/wp-content/fonts/outfit/QGYvz_MVcBeNP4NJtEtq.woff2) format('woff2');
            unicode-range: U+0000-00FF, U+0131, U+0152-0153, U+02BB-02BC, U+02C6, U+02DA, U+02DC, U+0304, U+0308, U+0329, U+2000-206F, U+20AC, U+2122, U+2191, U+2193, U+2212, U+2215, U+FEFF, U+FFFD;
        }
    </style>@stack('styles')
</head>

<body class="@yield('body_class', 'page-template-default page theme-motta woocommerce-no-js product-card-layout-4 product-card-mobile-show-atc no-sidebar motta-shape--round elementor-default elementor-kit-8')">
    <div id="page" class="site">
        
<header id="site-header" class="site-header">
            <div
                class="site-header__desktop site-header__section  motta-header-sticky header-sticky--normal header-v3">
                <div class="header-main header-contents has-center has-search-item">
                    <div class="site-header__container motta-container">

                        <div class="header-left-items header-items ">

                            <div class="header-hamburger hamburger-menu" data-toggle="off-canvas"
                                data-target="hamburger-panel">
                                <span class="motta-svg-icon motta-svg-icon--hamburger hamburger__icon"><svg
                                        width="24" height="24" aria-hidden="true" role="img"
                                        focusable="false" viewBox="0 0 27 32">
                                        <path d="M0 6.667h26.667v2.667h-26.667v-2.667z"></path>
                                        <path d="M0 14.667h26.667v2.667h-26.667v-2.667z"></path>
                                        <path d="M0 22.667h26.667v2.667h-26.667v-2.667z"></path>
                                    </svg></span>
                            </div>
                            <div class="header-logo">
                                <a href="{{ route('home') }}">
                                    <img src="{{ asset('images/logo-safir.png') }}" class="logo-dark"
                                        alt="Safir Forest">
                                </a>
                                <h1 class="site-title"><a href="/" rel="home">Safir Forest</a></h1>
                            </div>
                        </div>


                        <div class="header-center-items header-items has-menu has-search">
                            <div class="header-category-menu header-category--text">
                                <div class="header-category__title motta-button--text">
                                    <span
                                        class="motta-svg-icon motta-svg-icon--select-arrow header-category__arrow"><svg
                                            width="24" height="24" aria-hidden="true" role="img"
                                            focusable="false" viewBox="0 0 32 32">
                                            <path
                                                d="M16 30.112l-15.072-15.040 4.544-4.544 10.528 10.56 10.528-10.56 4.544 4.544z">
                                            </path>
                                        </svg></span><span class="header-category__name">{{ __('Categorie') }}</span>
                                </div>
                                <div class="header-category__content">
                                    <nav class="header-category__menu">
                                        <ul id="menu-category-menu-home-3" class="menu">
                                            <li id="menu-item-21111"
                                                class="menu-item menu-item-type-taxonomy menu-item-object-product_cat menu-item-21111">
                                                <a href="{{ route('category', 'peleti-din-lemn') }}"
                                                    data-title="{{ __('Pellet di legno') }}">{{ __('Pellet di legno') }}</a>
                                            </li>
                                            <li id="menu-item-21112"
                                                class="menu-item menu-item-type-taxonomy menu-item-object-product_cat menu-item-21112">
                                                <a href="{{ route('category', 'lemn-de-foc') }}"
                                                    data-title="{{ __('Legna da ardere') }}">{{ __('Legna da ardere') }}</a>
                                            </li>
                                            <li id="menu-item-21113"
                                                class="menu-item menu-item-type-taxonomy menu-item-object-product_cat menu-item-21113">
                                                <a href="{{ route('category', 'sobe-pe-peleti') }}"
                                                    data-title="{{ __('Stufe a pellet') }}">{{ __('Stufe a pellet') }}</a>
                                            </li>
                                            <li id="menu-item-21468"
                                                class="menu-item menu-item-type-taxonomy menu-item-object-product_cat menu-item-21468">
                                                <a href="{{ route('category', 'brichete-din-lemn') }}"
                                                    data-title="{{ __('Bricchetti di legno') }}">{{ __('Bricchetti di legno') }}</a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>


                            <div class="header-search header-search--form header-search--large motta-skin--base header-search--outside"
                                data-width="817" style="max-width:817px">
                                @php
                                $searchCat = collect((array) request('product_cat'))->first() ?: '0';
                                if ($searchCat === '0' || $searchCat === '') {
                                $searchCat = '0';
                                }
                                $searchCatLabels = [
                                'lemn-de-foc' => __('Legna da ardere'),
                                'brichete-din-lemn' => __('Bricchetti di legno'),
                                'peleti-din-lemn' => __('Pellet di legno'),
                                'sobe-pe-peleti' => __('Stufe a pellet'),
                                '0' => __('Tutte'),
                                ];
                                @endphp
                                <form class="header-search__form" method="get" action="{{ route('shop') }}">
                                    <div class="header-search__container motta-type--input-text">
                                        <div class="header-search__categories-label" role="button" tabindex="0"
                                            aria-haspopup="listbox">
                                            <span
                                                class="header-search__categories-text">{{ $searchCatLabels[$searchCat] ?? __('Tutte') }}</span>
                                            <span class="motta-svg-icon motta-svg-icon--select-arrow"><svg
                                                    width="24" height="24" aria-hidden="true" role="img"
                                                    focusable="false" viewBox="0 0 32 32">
                                                    <path
                                                        d="M16 30.112l-15.072-15.040 4.544-4.544 10.528 10.56 10.528-10.56 4.544 4.544z">
                                                    </path>
                                                </svg></span>
                                        </div>
                                        <input class="category-name" type="hidden" name="product_cat"
                                            value="{{ $searchCat }}">
                                        <div class="header-search__divider"></div>
                                        <input type="search" name="s" class="header-search__field"
                                            value="{{ request('s', request('search')) }}"
                                            placeholder="{{ __('Cerca prodotti') }}" autocomplete="off">
                                        <div class="header-search__categories">
                                            <div class="header-search__categories-title">
                                                <span>{{ __('Select Categories') }}</span>
                                                <span
                                                    class="motta-svg-icon motta-svg-icon--close header-search__categories-close"
                                                    role="button" tabindex="0" aria-label="{{ __('Chiudi') }}"><svg
                                                        width="24" height="24" aria-hidden="true"
                                                        role="img" focusable="false" viewBox="0 0 32 32">
                                                        <path
                                                            d="M28.336 5.936l-2.272-2.272-10.064 10.080-10.064-10.080-2.272 2.272 10.080 10.064-10.080 10.064 2.272 2.272 10.064-10.080 10.064 10.080 2.272-2.272-10.080-10.064z">
                                                        </path>
                                                    </svg></span>
                                            </div>
                                            <ul class="header-search__categories-container"
                                                style="--mt-header-search-cats-rows: 3">
                                                <li><a href="{{ route('category', 'lemn-de-foc') }}"
                                                        data-slug="lemn-de-foc"
                                                        class="{{ $searchCat === 'lemn-de-foc' ? 'active' : '' }}">{{ __('Legna da ardere') }}</a></li>
                                                <li><a href="{{ route('category', 'brichete-din-lemn') }}"
                                                        data-slug="brichete-din-lemn"
                                                        class="{{ $searchCat === 'brichete-din-lemn' ? 'active' : '' }}">{{ __('Bricchetti di legno') }}</a></li>
                                                <li><a href="{{ route('category', 'peleti-din-lemn') }}"
                                                        data-slug="peleti-din-lemn"
                                                        class="{{ $searchCat === 'peleti-din-lemn' ? 'active' : '' }}">{{ __('Pellet di legno') }}</a></li>
                                                <li><a href="{{ route('category', 'sobe-pe-peleti') }}"
                                                        data-slug="sobe-pe-peleti"
                                                        class="{{ $searchCat === 'sobe-pe-peleti' ? 'active' : '' }}">{{ __('Stufe a pellet') }}</a></li>
                                                <li><a href="#" data-slug="0"
                                                        class="{{ $searchCat === '0' ? 'active' : '' }}">{{ __('Tutte') }}</a>
                                                </li>
                                            </ul>
                                        </div>
                                        <span class="motta-svg-icon motta-svg-icon--close close-search-results"><svg
                                                width="24" height="24" aria-hidden="true" role="img"
                                                focusable="false" viewBox="0 0 32 32">
                                                <path
                                                    d="M28.336 5.936l-2.272-2.272-10.064 10.080-10.064-10.080-2.272 2.272 10.080 10.064-10.080 10.064 2.272 2.272 10.064-10.080 10.064 10.080 2.272-2.272-10.080-10.064z">
                                                </path>
                                            </svg></span>
                                        <div class="header-search__results search-results woocommerce"></div>
                                    </div>
                                    <button
                                        class="header-search__button motta-button motta-button--icon motta-button--base"
                                        type="submit" aria-label="{{ __('Cerca') }}">
                                        <span class="motta-button__icon"><span
                                                class="motta-svg-icon motta-svg-icon--search"><svg width="24"
                                                    height="24" aria-hidden="true" role="img"
                                                    focusable="false" viewBox="0 0 32 32">
                                                    <path
                                                        d="M28.8 26.544l-5.44-5.44c1.392-1.872 2.24-4.192 2.24-6.704 0-6.176-5.024-11.2-11.2-11.2s-11.2 5.024-11.2 11.2 5.024 11.2 11.2 11.2c2.512 0 4.832-0.848 6.688-2.24l5.44 5.44 2.272-2.256zM6.4 14.4c0-4.416 3.584-8 8-8s8 3.584 8 8-3.584 8-8 8-8-3.584-8-8z">
                                                    </path>
                                                </svg></span></span>
                                    </button>
                                </form>
                            </div>
                        </div>


                        <div class="header-right-items header-items ">
                            <div class="header-account">
                                <a href="{{ route('account') }}" data-toggle=off-canvas data-target=account-panel
                                    class="motta-button  motta-button--text">
                                    <span class="motta-button__text ">
                                        <span
                                            class="motta-button__text--account">@auth{{ explode(' ', auth()->user()->name)[0] }}
                                            @else
                                            {{ __('Accedi') }} @endauth
                                        </span>
                                    </span>
                                </a>
                            </div>
                            <div class="header-wishlist">
                                <a href="{{ route('wishlist') }}"
                                    class="motta-button motta-button--icon motta-button--text">
                                    <span class="motta-button__icon"><span
                                            class="motta-svg-icon motta-svg-icon--wishlist"><svg width="24"
                                                height="24" aria-hidden="true" role="img" focusable="false"
                                                viewBox="0 0 32 32">
                                                <path
                                                    d="M22.736 6.4v0c1.792 0 3.44 1.12 4.128 2.768 0.8 1.92 0.112 4.144-1.856 6.112l-9.024 8.992-9.024-8.976c-1.984-1.984-2.64-4.144-1.824-6.080 0.688-1.68 2.352-2.8 4.144-2.8 1.504 0 3.040 0.752 4.448 2.16l2.256 2.256 2.256-2.256c1.44-1.424 2.992-2.176 4.496-2.176zM22.736 3.2c-2.176 0-4.544 0.912-6.752 3.104-2.192-2.176-4.544-3.088-6.704-3.088-6.368 0-11.040 7.904-4.576 14.336l11.28 11.248 11.28-11.248c6.496-6.448 1.856-14.352-4.528-14.352v0z">
                                                </path>
                                            </svg></span></span>
                                    <span class="motta-button__text screen-reader-text">{{ __('Lista desideri') }}</span>
                                </a>
                            </div>
                            <div class="header-cart">
                                <a href="/carrello/" data-toggle="off-canvas" data-target="cart-panel"
                                    class="motta-button motta-button--icon motta-button--text header-button-dropdown">
                                    <span class="motta-button__icon">
                                        <span class="motta-svg-icon motta-svg-icon--cart-bag"><svg width="24"
                                                height="24" aria-hidden="true" role="img" focusable="false"
                                                viewBox="0 0 32 32">
                                                <path
                                                    d="M24 6.4h-1.616c-0.048-1.744-0.8-3.408-2.096-4.592-1.344-1.216-3.136-1.792-4.944-1.616-3.088 0.304-5.504 2.992-5.712 6.208h-1.632c-2.64 0-4.8 2.16-4.8 4.8v11.2c0 4.416 3.584 8 8 8h9.6c4.416 0 8-3.584 8-8v-11.2c0-2.64-2.16-4.8-4.8-4.8zM15.664 3.376c0.928-0.096 1.808 0.192 2.48 0.816 0.624 0.576 0.992 1.376 1.040 2.208h-6.352c0.192-1.584 1.36-2.88 2.832-3.024zM25.6 22.4c0 2.64-2.16 4.8-4.8 4.8h-9.6c-2.64 0-4.8-2.16-4.8-4.8v-11.2c0-0.88 0.72-1.6 1.6-1.6h16c0.88 0 1.6 0.72 1.6 1.6v11.2z">
                                                </path>
                                                <path
                                                    d="M16 15.2c-1.76 0-3.2-1.44-3.2-3.2h-3.2c0 3.536 2.864 6.4 6.4 6.4s6.4-2.864 6.4-6.4h-3.2c0 1.76-1.44 3.2-3.2 3.2z">
                                                </path>
                                            </svg></span> </span>
                                    <span class="motta-button__text screen-reader-text">{{ __('Carrello') }}</span>
                                    <span
                                        class="header-counter header-cart__counter {{ ($cartCount ?? collect(session('cart', []))->sum()) > 0 ? '' : 'hidden' }}"
                                        data-cart-counter>{{ $cartCount ?? collect(session('cart', []))->sum() }}</span>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="header-sticky header-contents has-center has-search-item">
                    <div class="site-header__container motta-container">

                        <div class="header-left-items header-items ">

                            <div class="header-hamburger hamburger-menu" data-toggle="off-canvas"
                                data-target="hamburger-panel">
                                <span class="motta-svg-icon motta-svg-icon--hamburger hamburger__icon"><svg
                                        width="24" height="24" aria-hidden="true" role="img"
                                        focusable="false" viewBox="0 0 27 32">
                                        <path d="M0 6.667h26.667v2.667h-26.667v-2.667z"></path>
                                        <path d="M0 14.667h26.667v2.667h-26.667v-2.667z"></path>
                                        <path d="M0 22.667h26.667v2.667h-26.667v-2.667z"></path>
                                    </svg></span>
                            </div>
                            <div class="header-logo">
                                <a href="{{ route('home') }}">
                                    <img src="{{ asset('images/logo-safir.png') }}" class="logo-dark"
                                        alt="Safir Forest">
                                </a>
                            </div>
                        </div>


                        <div class="header-center-items header-items has-menu has-search">
                            <div class="header-category-menu header-category--text">
                                <div class="header-category__title motta-button--text">
                                    <span
                                        class="motta-svg-icon motta-svg-icon--select-arrow header-category__arrow"><svg
                                            width="24" height="24" aria-hidden="true" role="img"
                                            focusable="false" viewBox="0 0 32 32">
                                            <path
                                                d="M16 30.112l-15.072-15.040 4.544-4.544 10.528 10.56 10.528-10.56 4.544 4.544z">
                                            </path>
                                        </svg></span><span class="header-category__name">{{ __('Categorie') }}</span>
                                </div>
                                <div class="header-category__content">
                                    <nav class="header-category__menu">
                                        <ul id="menu-category-menu-home-4" class="menu">
                                            <li
                                                class="menu-item menu-item-type-taxonomy menu-item-object-product_cat menu-item-21111">
                                                <a href="{{ route('category', 'peleti-din-lemn') }}"
                                                    data-title="{{ __('Pellet di legno') }}">{{ __('Pellet di legno') }}</a>
                                            </li>
                                            <li
                                                class="menu-item menu-item-type-taxonomy menu-item-object-product_cat menu-item-21112">
                                                <a href="{{ route('category', 'lemn-de-foc') }}"
                                                    data-title="{{ __('Legna da ardere') }}">{{ __('Legna da ardere') }}</a>
                                            </li>
                                            <li
                                                class="menu-item menu-item-type-taxonomy menu-item-object-product_cat menu-item-21113">
                                                <a href="{{ route('category', 'sobe-pe-peleti') }}"
                                                    data-title="{{ __('Stufe a pellet') }}">{{ __('Stufe a pellet') }}</a>
                                            </li>
                                            <li
                                                class="menu-item menu-item-type-taxonomy menu-item-object-product_cat menu-item-21468">
                                                <a href="{{ route('category', 'brichete-din-lemn') }}"
                                                    data-title="{{ __('Bricchetti di legno') }}">{{ __('Bricchetti di legno') }}</a>
                                            </li>
                                        </ul>
                                    </nav>
                                </div>
                            </div>


                            <div class="header-search header-search--form header-search--large motta-skin--base header-search--outside"
                                data-width="817" style="max-width:817px">
                                @php
                                $searchCat = collect((array) request('product_cat'))->first() ?: '0';
                                if ($searchCat === '0' || $searchCat === '') {
                                $searchCat = '0';
                                }
                                $searchCatLabels = [
                                'lemn-de-foc' => __('Legna da ardere'),
                                'brichete-din-lemn' => __('Bricchetti di legno'),
                                'peleti-din-lemn' => __('Pellet di legno'),
                                'sobe-pe-peleti' => __('Stufe a pellet'),
                                '0' => __('Tutte'),
                                ];
                                @endphp
                                <form class="header-search__form" method="get" action="{{ route('shop') }}">
                                    <div class="header-search__container motta-type--input-text">
                                        <div class="header-search__categories-label" role="button" tabindex="0"
                                            aria-haspopup="listbox">
                                            <span
                                                class="header-search__categories-text">{{ $searchCatLabels[$searchCat] ?? __('Tutte') }}</span>
                                            <span class="motta-svg-icon motta-svg-icon--select-arrow"><svg
                                                    width="24" height="24" aria-hidden="true" role="img"
                                                    focusable="false" viewBox="0 0 32 32">
                                                    <path
                                                        d="M16 30.112l-15.072-15.040 4.544-4.544 10.528 10.56 10.528-10.56 4.544 4.544z">
                                                    </path>
                                                </svg></span>
                                        </div>
                                        <input class="category-name" type="hidden" name="product_cat"
                                            value="{{ $searchCat }}">
                                        <div class="header-search__divider"></div>
                                        <input type="search" name="s" class="header-search__field"
                                            value="{{ request('s', request('search')) }}"
                                            placeholder="{{ __('Cerca prodotti') }}" autocomplete="off">
                                        <div class="header-search__categories">
                                            <div class="header-search__categories-title">
                                                <span>{{ __('Select Categories') }}</span>
                                                <span
                                                    class="motta-svg-icon motta-svg-icon--close header-search__categories-close"
                                                    role="button" tabindex="0" aria-label="{{ __('Chiudi') }}"><svg
                                                        width="24" height="24" aria-hidden="true"
                                                        role="img" focusable="false" viewBox="0 0 32 32">
                                                        <path
                                                            d="M28.336 5.936l-2.272-2.272-10.064 10.080-10.064-10.080-2.272 2.272 10.080 10.064-10.080 10.064 2.272 2.272 10.064-10.080 10.064 10.080 2.272-2.272-10.080-10.064z">
                                                        </path>
                                                    </svg></span>
                                            </div>
                                            <ul class="header-search__categories-container"
                                                style="--mt-header-search-cats-rows: 3">
                                                <li><a href="{{ route('category', 'lemn-de-foc') }}"
                                                        data-slug="lemn-de-foc"
                                                        class="{{ $searchCat === 'lemn-de-foc' ? 'active' : '' }}">{{ __('Legna da ardere') }}</a></li>
                                                <li><a href="{{ route('category', 'brichete-din-lemn') }}"
                                                        data-slug="brichete-din-lemn"
                                                        class="{{ $searchCat === 'brichete-din-lemn' ? 'active' : '' }}">{{ __('Bricchetti di legno') }}</a></li>
                                                <li><a href="{{ route('category', 'peleti-din-lemn') }}"
                                                        data-slug="peleti-din-lemn"
                                                        class="{{ $searchCat === 'peleti-din-lemn' ? 'active' : '' }}">{{ __('Pellet di legno') }}</a></li>
                                                <li><a href="{{ route('category', 'sobe-pe-peleti') }}"
                                                        data-slug="sobe-pe-peleti"
                                                        class="{{ $searchCat === 'sobe-pe-peleti' ? 'active' : '' }}">{{ __('Stufe a pellet') }}</a></li>
                                                <li><a href="#" data-slug="0"
                                                        class="{{ $searchCat === '0' ? 'active' : '' }}">{{ __('Tutte') }}</a>
                                                </li>
                                            </ul>
                                        </div>
                                        <span class="motta-svg-icon motta-svg-icon--close close-search-results"><svg
                                                width="24" height="24" aria-hidden="true" role="img"
                                                focusable="false" viewBox="0 0 32 32">
                                                <path
                                                    d="M28.336 5.936l-2.272-2.272-10.064 10.080-10.064-10.080-2.272 2.272 10.080 10.064-10.080 10.064 2.272 2.272 10.064-10.080 10.064 10.080 2.272-2.272-10.080-10.064z">
                                                </path>
                                            </svg></span>
                                        <div class="header-search__results search-results woocommerce"></div>
                                    </div>
                                    <button
                                        class="header-search__button motta-button motta-button--icon motta-button--base"
                                        type="submit" aria-label="{{ __('Cerca') }}">
                                        <span class="motta-button__icon"><span
                                                class="motta-svg-icon motta-svg-icon--search"><svg width="24"
                                                    height="24" aria-hidden="true" role="img"
                                                    focusable="false" viewBox="0 0 32 32">
                                                    <path
                                                        d="M28.8 26.544l-5.44-5.44c1.392-1.872 2.24-4.192 2.24-6.704 0-6.176-5.024-11.2-11.2-11.2s-11.2 5.024-11.2 11.2 5.024 11.2 11.2 11.2c2.512 0 4.832-0.848 6.688-2.24l5.44 5.44 2.272-2.256zM6.4 14.4c0-4.416 3.584-8 8-8s8 3.584 8 8-3.584 8-8 8-8-3.584-8-8z">
                                                    </path>
                                                </svg></span></span>
                                    </button>
                                </form>
                            </div>
                        </div>


                        <div class="header-right-items header-items ">
                            <div class="header-account">
                                <a href="{{ route('account') }}" data-toggle=off-canvas data-target=account-panel
                                    class="motta-button  motta-button--text">
                                    <span class="motta-button__text ">
                                        <span
                                            class="motta-button__text--account">@auth{{ explode(' ', auth()->user()->name)[0] }}
                                            @else
                                            {{ __('Accedi') }} @endauth
                                        </span>
                                    </span>
                                </a>
                            </div>
                            <div class="header-wishlist">
                                <a href="{{ route('wishlist') }}"
                                    class="motta-button motta-button--icon motta-button--text">
                                    <span class="motta-button__icon"><span
                                            class="motta-svg-icon motta-svg-icon--wishlist"><svg width="24"
                                                height="24" aria-hidden="true" role="img" focusable="false"
                                                viewBox="0 0 32 32">
                                                <path
                                                    d="M22.736 6.4v0c1.792 0 3.44 1.12 4.128 2.768 0.8 1.92 0.112 4.144-1.856 6.112l-9.024 8.992-9.024-8.976c-1.984-1.984-2.64-4.144-1.824-6.080 0.688-1.68 2.352-2.8 4.144-2.8 1.504 0 3.040 0.752 4.448 2.16l2.256 2.256 2.256-2.256c1.44-1.424 2.992-2.176 4.496-2.176zM22.736 3.2c-2.176 0-4.544 0.912-6.752 3.104-2.192-2.176-4.544-3.088-6.704-3.088-6.368 0-11.040 7.904-4.576 14.336l11.28 11.248 11.28-11.248c6.496-6.448 1.856-14.352-4.528-14.352v0z">
                                                </path>
                                            </svg></span></span>
                                    <span class="motta-button__text screen-reader-text">{{ __('Lista desideri') }}</span>
                                </a>
                            </div>
                            <div class="header-cart">
                                <a href="/carrello/" data-toggle="off-canvas" data-target="cart-panel"
                                    class="motta-button motta-button--icon motta-button--text header-button-dropdown">
                                    <span class="motta-button__icon">
                                        <span class="motta-svg-icon motta-svg-icon--cart-bag"><svg width="24"
                                                height="24" aria-hidden="true" role="img" focusable="false"
                                                viewBox="0 0 32 32">
                                                <path
                                                    d="M24 6.4h-1.616c-0.048-1.744-0.8-3.408-2.096-4.592-1.344-1.216-3.136-1.792-4.944-1.616-3.088 0.304-5.504 2.992-5.712 6.208h-1.632c-2.64 0-4.8 2.16-4.8 4.8v11.2c0 4.416 3.584 8 8 8h9.6c4.416 0 8-3.584 8-8v-11.2c0-2.64-2.16-4.8-4.8-4.8zM15.664 3.376c0.928-0.096 1.808 0.192 2.48 0.816 0.624 0.576 0.992 1.376 1.040 2.208h-6.352c0.192-1.584 1.36-2.88 2.832-3.024zM25.6 22.4c0 2.64-2.16 4.8-4.8 4.8h-9.6c-2.64 0-4.8-2.16-4.8-4.8v-11.2c0-0.88 0.72-1.6 1.6-1.6h16c0.88 0 1.6 0.72 1.6 1.6v11.2z">
                                                </path>
                                                <path
                                                    d="M16 15.2c-1.76 0-3.2-1.44-3.2-3.2h-3.2c0 3.536 2.864 6.4 6.4 6.4s6.4-2.864 6.4-6.4h-3.2c0 1.76-1.44 3.2-3.2 3.2z">
                                                </path>
                                            </svg></span> </span>
                                    <span class="motta-button__text screen-reader-text">{{ __('Carrello') }}</span>
                                    <span
                                        class="header-counter header-cart__counter {{ ($cartCount ?? collect(session('cart', []))->sum()) > 0 ? '' : 'hidden' }}"
                                        data-cart-counter>{{ $cartCount ?? collect(session('cart', []))->sum() }}</span>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <div class="site-header__mobile site-header__section  motta-header-sticky header-sticky--normal header-v3">
                <div class="header-mobile-main header-mobile-contents no-center">
                    <div class="site-header__container container">

                        <div class="header-left-items header-items ">

                            <div class="header-hamburger hamburger-menu" data-toggle="off-canvas"
                                data-target="mobile-menu-panel">
                                <span class="motta-svg-icon motta-svg-icon--hamburger hamburger__icon"><svg
                                        width="24" height="24" aria-hidden="true" role="img"
                                        focusable="false" viewBox="0 0 27 32">
                                        <path d="M0 6.667h26.667v2.667h-26.667v-2.667z"></path>
                                        <path d="M0 14.667h26.667v2.667h-26.667v-2.667z"></path>
                                        <path d="M0 22.667h26.667v2.667h-26.667v-2.667z"></path>
                                    </svg></span>
                            </div>
                            <div class="header-logo">
                                <a href="{{ route('home') }}">
                                    <img src="{{ asset('images/logo-safir.png') }}" class="logo-dark"
                                        alt="Safir Forest">
                                </a>
                            </div>
                        </div>


                        <div class="header-right-items header-items ">
                            <div class="header-wishlist">
                                <a href="{{ route('wishlist') }}"
                                    class="motta-button motta-button--icon motta-button--text">
                                    <span class="motta-button__icon"><span
                                            class="motta-svg-icon motta-svg-icon--wishlist"><svg width="24"
                                                height="24" aria-hidden="true" role="img" focusable="false"
                                                viewBox="0 0 32 32">
                                                <path
                                                    d="M22.736 6.4v0c1.792 0 3.44 1.12 4.128 2.768 0.8 1.92 0.112 4.144-1.856 6.112l-9.024 8.992-9.024-8.976c-1.984-1.984-2.64-4.144-1.824-6.080 0.688-1.68 2.352-2.8 4.144-2.8 1.504 0 3.040 0.752 4.448 2.16l2.256 2.256 2.256-2.256c1.44-1.424 2.992-2.176 4.496-2.176zM22.736 3.2c-2.176 0-4.544 0.912-6.752 3.104-2.192-2.176-4.544-3.088-6.704-3.088-6.368 0-11.040 7.904-4.576 14.336l11.28 11.248 11.28-11.248c6.496-6.448 1.856-14.352-4.528-14.352v0z">
                                                </path>
                                            </svg></span></span>
                                    <span class="motta-button__text  screen-reader-text"></span>
                                </a>
                            </div>
                            <div class="header-cart">
                                <a href="/carrello/" data-toggle="off-canvas" data-target="cart-panel"
                                    class="motta-button motta-button--icon motta-button--text">
                                    <span class="motta-button__icon">
                                        <span class="motta-svg-icon motta-svg-icon--cart-bag"><svg width="24"
                                                height="24" aria-hidden="true" role="img" focusable="false"
                                                viewBox="0 0 32 32">
                                                <path
                                                    d="M24 6.4h-1.616c-0.048-1.744-0.8-3.408-2.096-4.592-1.344-1.216-3.136-1.792-4.944-1.616-3.088 0.304-5.504 2.992-5.712 6.208h-1.632c-2.64 0-4.8 2.16-4.8 4.8v11.2c0 4.416 3.584 8 8 8h9.6c4.416 0 8-3.584 8-8v-11.2c0-2.64-2.16-4.8-4.8-4.8zM15.664 3.376c0.928-0.096 1.808 0.192 2.48 0.816 0.624 0.576 0.992 1.376 1.040 2.208h-6.352c0.192-1.584 1.36-2.88 2.832-3.024zM25.6 22.4c0 2.64-2.16 4.8-4.8 4.8h-9.6c-2.64 0-4.8-2.16-4.8-4.8v-11.2c0-0.88 0.72-1.6 1.6-1.6h16c0.88 0 1.6 0.72 1.6 1.6v11.2z">
                                                </path>
                                                <path
                                                    d="M16 15.2c-1.76 0-3.2-1.44-3.2-3.2h-3.2c0 3.536 2.864 6.4 6.4 6.4s6.4-2.864 6.4-6.4h-3.2c0 1.76-1.44 3.2-3.2 3.2z">
                                                </path>
                                            </svg></span> </span>
                                    <span class="motta-button__text  screen-reader-text">{{ __('Carrello') }}</span>
                                    <span
                                        class="header-counter header-cart__counter {{ ($cartCount ?? collect(session('cart', []))->sum()) > 0 ? '' : 'hidden' }}"
                                        data-cart-counter>{{ $cartCount ?? collect(session('cart', []))->sum() }}</span>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="header-mobile-bottom header-mobile-contents no-center">
                    <div class="site-header__container container">

                        <div class="header-left-items header-items ">

                            <div
                                class="header-search header-search--form motta-skin--base header-search--outside header-search--simple">
                                <form class="header-search__form" method="get" action="{{ route('shop') }}">
                                    <div class="header-search__container motta-type--input-text">
                                        <input type="search" name="s" class="header-search__field"
                                            value="{{ request('s', request('search')) }}"
                                            placeholder="{{ __('Cerca prodotti') }}" autocomplete="off">
                                        <span class="motta-svg-icon motta-svg-icon--close close-search-results"><svg
                                                width="24" height="24" aria-hidden="true" role="img"
                                                focusable="false" viewBox="0 0 32 32">
                                                <path
                                                    d="M28.336 5.936l-2.272-2.272-10.064 10.080-10.064-10.080-2.272 2.272 10.080 10.064-10.080 10.064 2.272 2.272 10.064-10.080 10.064 10.080 2.272-2.272-10.080-10.064z">
                                                </path>
                                            </svg></span>
                                        <div class="header-search__results search-results woocommerce"></div>
                                    </div>
                                    <button
                                        class="header-search__button motta-button motta-button--icon motta-button--base"
                                        type="submit" aria-label="{{ __('Cerca') }}">
                                        <span class="motta-button__icon"><span
                                                class="motta-svg-icon motta-svg-icon--search"><svg width="24"
                                                    height="24" aria-hidden="true" role="img"
                                                    focusable="false" viewBox="0 0 32 32">
                                                    <path
                                                        d="M28.8 26.544l-5.44-5.44c1.392-1.872 2.24-4.192 2.24-6.704 0-6.176-5.024-11.2-11.2-11.2s-11.2 5.024-11.2 11.2 5.024 11.2 11.2 11.2c2.512 0 4.832-0.848 6.688-2.24l5.44 5.44 2.272-2.256zM6.4 14.4c0-4.416 3.584-8 8-8s8 3.584 8 8-3.584 8-8 8-8-3.584-8-8z">
                                                    </path>
                                                </svg></span></span></button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="header-mobile-sticky header-mobile-contents no-center">
                    <div class="site-header__container container">

                        <div class="header-left-items header-items ">

                            <div class="header-hamburger hamburger-menu" data-toggle="off-canvas"
                                data-target="mobile-menu-panel">
                                <span class="motta-svg-icon motta-svg-icon--hamburger hamburger__icon"><svg
                                        width="24" height="24" aria-hidden="true" role="img"
                                        focusable="false" viewBox="0 0 27 32">
                                        <path d="M0 6.667h26.667v2.667h-26.667v-2.667z"></path>
                                        <path d="M0 14.667h26.667v2.667h-26.667v-2.667z"></path>
                                        <path d="M0 22.667h26.667v2.667h-26.667v-2.667z"></path>
                                    </svg></span>
                            </div>
                            <div class="header-logo">
                                <a href="{{ route('home') }}">
                                    <img src="{{ asset('images/logo-safir.png') }}" class="logo-dark"
                                        alt="Safir Forest">
                                </a>
                            </div>
                        </div>


                        <div class="header-right-items header-items ">

                            <div class="header-mobile-search">
                                <a href="/" data-toggle="modal" data-target="search-modal"
                                    class="motta-button--icon motta-button motta-button--text">
                                    <span class="motta-svg-icon motta-svg-icon--search"><svg width="24"
                                            height="24" aria-hidden="true" role="img" focusable="false"
                                            viewBox="0 0 32 32">
                                            <path
                                                d="M28.8 26.544l-5.44-5.44c1.392-1.872 2.24-4.192 2.24-6.704 0-6.176-5.024-11.2-11.2-11.2s-11.2 5.024-11.2 11.2 5.024 11.2 11.2 11.2c2.512 0 4.832-0.848 6.688-2.24l5.44 5.44 2.272-2.256zM6.4 14.4c0-4.416 3.584-8 8-8s8 3.584 8 8-3.584 8-8 8-8-3.584-8-8z">
                                            </path>
                                        </svg></span> </a>
                            </div>
                            <div class="header-wishlist">
                                <a href="{{ route('wishlist') }}"
                                    class="motta-button motta-button--icon motta-button--text">
                                    <span class="motta-button__icon"><span
                                            class="motta-svg-icon motta-svg-icon--wishlist"><svg width="24"
                                                height="24" aria-hidden="true" role="img" focusable="false"
                                                viewBox="0 0 32 32">
                                                <path
                                                    d="M22.736 6.4v0c1.792 0 3.44 1.12 4.128 2.768 0.8 1.92 0.112 4.144-1.856 6.112l-9.024 8.992-9.024-8.976c-1.984-1.984-2.64-4.144-1.824-6.080 0.688-1.68 2.352-2.8 4.144-2.8 1.504 0 3.040 0.752 4.448 2.16l2.256 2.256 2.256-2.256c1.44-1.424 2.992-2.176 4.496-2.176zM22.736 3.2c-2.176 0-4.544 0.912-6.752 3.104-2.192-2.176-4.544-3.088-6.704-3.088-6.368 0-11.040 7.904-4.576 14.336l11.28 11.248 11.28-11.248c6.496-6.448 1.856-14.352-4.528-14.352v0z">
                                                </path>
                                            </svg></span></span>
                                    <span class="motta-button__text  screen-reader-text"></span>
                                </a>
                            </div>
                            <div class="header-cart">
                                <a href="/carrello/" data-toggle="off-canvas" data-target="cart-panel"
                                    class="motta-button motta-button--icon motta-button--text">
                                    <span class="motta-button__icon">
                                        <span class="motta-svg-icon motta-svg-icon--cart-bag"><svg width="24"
                                                height="24" aria-hidden="true" role="img" focusable="false"
                                                viewBox="0 0 32 32">
                                                <path
                                                    d="M24 6.4h-1.616c-0.048-1.744-0.8-3.408-2.096-4.592-1.344-1.216-3.136-1.792-4.944-1.616-3.088 0.304-5.504 2.992-5.712 6.208h-1.632c-2.64 0-4.8 2.16-4.8 4.8v11.2c0 4.416 3.584 8 8 8h9.6c4.416 0 8-3.584 8-8v-11.2c0-2.64-2.16-4.8-4.8-4.8zM15.664 3.376c0.928-0.096 1.808 0.192 2.48 0.816 0.624 0.576 0.992 1.376 1.040 2.208h-6.352c0.192-1.584 1.36-2.88 2.832-3.024zM25.6 22.4c0 2.64-2.16 4.8-4.8 4.8h-9.6c-2.64 0-4.8-2.16-4.8-4.8v-11.2c0-0.88 0.72-1.6 1.6-1.6h16c0.88 0 1.6 0.72 1.6 1.6v11.2z">
                                                </path>
                                                <path
                                                    d="M16 15.2c-1.76 0-3.2-1.44-3.2-3.2h-3.2c0 3.536 2.864 6.4 6.4 6.4s6.4-2.864 6.4-6.4h-3.2c0 1.76-1.44 3.2-3.2 3.2z">
                                                </path>
                                            </svg></span> </span>
                                    <span class="motta-button__text  screen-reader-text">{{ __('Carrello') }}</span>
                                    <span
                                        class="header-counter header-cart__counter {{ ($cartCount ?? collect(session('cart', []))->sum()) > 0 ? '' : 'hidden' }}"
                                        data-cart-counter>{{ $cartCount ?? collect(session('cart', []))->sum() }}</span>
                                </a>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </header>
        <main id="site-content" class="site-content">
            @yield('content')
        </main>

       <footer id="site-footer" class="site-footer">
            <div class="footer-main ">
                <div data-elementor-type="wp-post" data-elementor-id="3518" class="elementor elementor-3518"
                    data-elementor-post-type="motta_footer">
                    <section
                        class="elementor-section elementor-top-section elementor-element elementor-element-678e99c2 elementor-section-boxed elementor-section-height-default elementor-section-height-default motta-responsive-column motta-tablet-column--default motta-responsive-column motta-mobile-column--default"
                        data-id="678e99c2" data-element_type="section" data-e-type="section">
                        <div class="elementor-container elementor-column-gap-default">
                            <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-3fd77418"
                                data-id="3fd77418" data-element_type="column" data-e-type="column">
                                <div class="elementor-widget-wrap elementor-element-populated">
                                    <div class="elementor-element elementor-element-45a58b31 elementor-widget-divider--view-line elementor-widget elementor-widget-divider"
                                        data-id="45a58b31" data-element_type="widget" data-e-type="widget"
                                        data-widget_type="divider.default">
                                        <div class="elementor-divider">
                                            <span class="elementor-divider-separator">
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <section
                        class="elementor-section elementor-top-section elementor-element elementor-element-64a773b2 elementor-section-boxed elementor-section-height-default elementor-section-height-default motta-responsive-column motta-tablet-column--default motta-responsive-column motta-mobile-column--default"
                        data-id="64a773b2" data-element_type="section" data-e-type="section">
                        <div class="elementor-container elementor-column-gap-default">
                            <div class="elementor-column elementor-col-25 elementor-top-column elementor-element elementor-element-3f5e29b0"
                                data-id="3f5e29b0" data-element_type="column" data-e-type="column">
                                <div class="elementor-widget-wrap elementor-element-populated">
                                    <div class="elementor-element elementor-element-77d1d03e elementor-widget elementor-widget-html"
                                        data-id="77d1d03e" data-element_type="widget" data-e-type="widget"
                                        data-widget_type="html.default">
                                        <div>

                                            <img src="{{ asset('images/logo-safir.png') }}" alt="Safir Forest"
                                                style="width:min(240px, 72vw);height:auto;max-width:100%;margin-bottom:12px;background:transparent;">

                                            <div style="font-size:14px;line-height:2.9;">

                                                <div>
                                                    <span style="font-weight:600;">SAFIR FOREST TRANS SRL</span>
                                                </div>

                                                <div>
                                                    <span style="font-weight:600;">{{ __('Indirizzo:') }}</span>
                                                    Șoseaua Centurii, Jilava, Ilfov, 077120, România
                                                </div>

                                                <div>
                                                    <span style="font-weight:600;">CUI:</span>
                                                    35873873
                                                    ·
                                                    <span style="font-weight:600;">{{ __('Cod TVA:') }}</span>
                                                    RO35873873
                                                    ·
                                                    <span style="font-weight:600;">{{ __('Nr. Reg. Com.:') }}</span>
                                                    J23/1303/2016
                                                </div>

                                            </div>

                                        </div>
                                    </div>
                                    <div class="elementor-element elementor-element-677b3b elementor-hidden-desktop elementor-hidden-tablet elementor-widget-divider--view-line elementor-widget elementor-widget-divider"
                                        data-id="677b3b" data-element_type="widget" data-e-type="widget"
                                        data-widget_type="divider.default">
                                        <div class="elementor-divider">
                                            <span class="elementor-divider-separator">
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="elementor-column elementor-col-25 elementor-top-column elementor-element elementor-element-14d002cb"
                                data-id="14d002cb" data-element_type="column" data-e-type="column">
                                <div class="elementor-widget-wrap elementor-element-populated">
                                    <div class="elementor-element elementor-element-2a2b0716 motta-navigation-menu--column elementor-widget elementor-widget-motta-navigation-menu"
                                        data-id="2a2b0716" data-element_type="widget" data-e-type="widget"
                                        data-settings="{&quot;toggle_menu_mobile&quot;:&quot;yes&quot;}"
                                        data-widget_type="motta-navigation-menu.default">
                                        <div class="elementor-widget-container">
                                            <div
                                                class="motta-navigation-menu-element motta-navigation-menu__container--group">
                                                <div class="motta-navigation-menu__title">{{ __('Il nostro magazzino') }}</div>
                                                <nav class="motta-navigation-menu">
                                                    <ul id="menu-footer-know-us"
                                                        class="nav-menu motta-navigation-menu__menu">
                                                        <li id="menu-item-21191"
                                                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-21191">
                                                            <a href="{{ route('page', 'despre-noi') }}" data-title="{{ __('Chi siamo') }}">{{ __('Chi siamo') }}</a>
                                                        </li>
                                                        <li id="menu-item-21232"
                                                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-21232">
                                                            <a href="{{ route('shop') }}" data-title="{{ __('Negozio') }}">{{ __('Negozio') }}</a>
                                                        </li>
                                                        <li id="menu-item-21233"
                                                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-21233">
                                                            <a href="{{ route('contact') }}"
                                                                data-title="{{ __('Contattaci') }}">{{ __('Contattaci') }}</a>
                                                        </li>
                                                    </ul>
                                                </nav>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="elementor-element elementor-element-66d38bc0 elementor-hidden-desktop elementor-hidden-tablet elementor-widget-divider--view-line elementor-widget elementor-widget-divider"
                                        data-id="66d38bc0" data-element_type="widget" data-e-type="widget"
                                        data-widget_type="divider.default">
                                        <div class="elementor-divider">
                                            <span class="elementor-divider-separator">
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="elementor-column elementor-col-25 elementor-top-column elementor-element elementor-element-12ac2a7b"
                                data-id="12ac2a7b" data-element_type="column" data-e-type="column">
                                <div class="elementor-widget-wrap elementor-element-populated">
                                    <div class="elementor-element elementor-element-15700337 motta-navigation-menu--column elementor-widget elementor-widget-motta-navigation-menu"
                                        data-id="15700337" data-element_type="widget" data-e-type="widget"
                                        data-settings="{&quot;toggle_menu_mobile&quot;:&quot;yes&quot;,&quot;toggle_menu&quot;:&quot;no&quot;,&quot;toggle_status&quot;:&quot;yes&quot;}"
                                        data-widget_type="motta-navigation-menu.default">
                                        <div class="elementor-widget-container">
                                            <div
                                                class="motta-navigation-menu-element motta-navigation-menu__container--group">
                                                <div class="motta-navigation-menu__title">{{ __('Le nostre politiche') }}</div>
                                                <nav class="motta-navigation-menu">
                                                    <ul id="menu-footer-policy"
                                                        class="nav-menu motta-navigation-menu__menu">
                                                        <li id="menu-item-21235"
                                                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-21235">
                                                            <a href="{{ route('page', 'confidentialitate') }}" data-title="{{ __('Privacy') }}">{{ __('Privacy') }}</a>
                                                        </li>
                                                        <li id="menu-item-21236"
                                                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-21236">
                                                            <a href="{{ route('page', 'expediere-si-livrare') }}"
                                                                data-title="{{ __('Spedizione e consegna') }}">{{ __('Spedizione e consegna') }}</a>
                                                        </li>
                                                        <li id="menu-item-21237"
                                                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-21237">
                                                            <a href="{{ route('page', 'returnari-si-rambursari') }}"
                                                                data-title="{{ __('Resi e rimborsi') }}">{{ __('Resi e rimborsi') }}</a>
                                                        </li>
                                                        <li id="menu-item-21238"
                                                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-21238">
                                                            <a href="{{ route('page', 'note-legale') }}" data-title="{{ __('Note legali') }}">{{ __('Note legali') }}</a>
                                                        </li>
                                                        <li id="menu-item-21239"
                                                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-21239">
                                                            <a href="{{ route('page', 'metode-de-plata') }}"
                                                                data-title="{{ __('Metodi di pagamento') }}">{{ __('Metodi di pagamento') }}</a>
                                                        </li>
                                                        <li id="menu-item-21286"
                                                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-21286">
                                                            <a href="{{ route('page', 'termeni-si-conditii') }}"
                                                                data-title="{{ __('Termini e condizioni') }}">{{ __('Termini e condizioni') }}</a>
                                                        </li>
                                                    </ul>
                                                </nav>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="elementor-element elementor-element-37e42969 elementor-hidden-desktop elementor-hidden-tablet elementor-widget-divider--view-line elementor-widget elementor-widget-divider"
                                        data-id="37e42969" data-element_type="widget" data-e-type="widget"
                                        data-widget_type="divider.default">
                                        <div class="elementor-divider">
                                            <span class="elementor-divider-separator">
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="elementor-column elementor-col-25 elementor-top-column elementor-element elementor-element-51b23040"
                                data-id="51b23040" data-element_type="column" data-e-type="column">
                                <div class="elementor-widget-wrap elementor-element-populated">
                                    <div class="elementor-element elementor-element-61323206 motta-navigation-menu--column elementor-widget elementor-widget-motta-navigation-menu"
                                        data-id="61323206" data-element_type="widget" data-e-type="widget"
                                        data-settings="{&quot;toggle_menu_mobile&quot;:&quot;yes&quot;,&quot;toggle_menu&quot;:&quot;no&quot;,&quot;toggle_status&quot;:&quot;yes&quot;}"
                                        data-widget_type="motta-navigation-menu.default">
                                        <div class="elementor-widget-container">
                                            <div
                                                class="motta-navigation-menu-element motta-navigation-menu__container--group">
                                                <div class="motta-navigation-menu__title">{{ __('Il mio account') }}</div>
                                                <nav class="motta-navigation-menu">
                                                    <ul id="menu-footer-orders-returns"
                                                        class="nav-menu motta-navigation-menu__menu">
                                                        <li id="menu-item-6655"
                                                            class="menu-item menu-item-type-custom menu-item-object-custom menu-item-6655">
                                                            <a href="{{ route('tracking-order') }}"
                                                                data-title="{{ __('Traccia ordine') }}">{{ __('Traccia ordine') }}</a>
                                                        </li>
                                                        <li id="menu-item-6656"
                                                            class="menu-item menu-item-type-custom menu-item-object-custom menu-item-6656">
                                                            <a href="{{ route('page', 'expediere-si-livrare') }}"
                                                                data-title="{{ __('Spedizione e consegna') }}">{{ __('Spedizione e consegna') }}</a>
                                                        </li>
                                                        <li id="menu-item-6657"
                                                            class="menu-item menu-item-type-custom menu-item-object-custom menu-item-6657">
                                                            <a href="{{ route('page', 'returnari-si-rambursari') }}" data-title="{{ __('Resi e cambi') }}">{{ __('Resi e cambi') }}</a>
                                                        </li>
                                                    </ul>
                                                </nav>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="elementor-element elementor-element-5f358fb6 elementor-hidden-desktop elementor-hidden-tablet elementor-widget-divider--view-line elementor-widget elementor-widget-divider"
                                        data-id="5f358fb6" data-element_type="widget" data-e-type="widget"
                                        data-widget_type="divider.default">
                                        <div class="elementor-divider">
                                            <span class="elementor-divider-separator">
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <section
                        class="elementor-section elementor-top-section elementor-element elementor-element-11560e0e elementor-hidden-mobile elementor-section-boxed elementor-section-height-default elementor-section-height-default motta-responsive-column motta-tablet-column--default motta-responsive-column motta-mobile-column--default"
                        data-id="11560e0e" data-element_type="section" data-e-type="section">
                        <div class="elementor-container elementor-column-gap-no">
                            <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-28ee0c0a"
                                data-id="28ee0c0a" data-element_type="column" data-e-type="column">
                                <div class="elementor-widget-wrap elementor-element-populated">
                                    <div class="elementor-element elementor-element-7c4e4c78 elementor-widget-divider--view-line elementor-widget elementor-widget-divider"
                                        data-id="7c4e4c78" data-element_type="widget" data-e-type="widget"
                                        data-widget_type="divider.default">
                                        <div class="elementor-divider">
                                            <span class="elementor-divider-separator">
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <style>
                        .rizzo-payment-logos {
                            display: flex;
                            flex-wrap: wrap;
                            align-items: center;
                            justify-content: flex-end;
                            gap: 12px;
                        }

                        .rizzo-payment-logos img {
                            height: 16px;
                            width: auto;
                            max-width: 100%;
                            object-fit: contain;
                        }

                        @media (max-width: 767px) {
                            .rizzo-payment-logos {
                                justify-content: center;
                                gap: 10px;
                            }

                            .rizzo-payment-logos img {
                                height: 22px;
                            }
                        }
                    </style>
                    <section
                        class="elementor-section elementor-top-section elementor-element elementor-element-309ecfe9 elementor-section-content-middle elementor-section-boxed elementor-section-height-default elementor-section-height-default motta-responsive-column motta-tablet-column--default motta-responsive-column motta-mobile-column--default"
                        data-id="309ecfe9" data-element_type="section" data-e-type="section">
                        <div class="elementor-container elementor-column-gap-default">
                            <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-601148ea"
                                data-id="601148ea" data-element_type="column" data-e-type="column">
                                <div class="elementor-widget-wrap elementor-element-populated">
                                    <div class="elementor-element elementor-widget elementor-widget-html"
                                        data-element_type="widget" data-widget_type="html.default">
                                        <div class="elementor-widget-container">
                                            <div class="rizzo-payment-logos">
                                                <img src="{{ asset('images/payments/visa.png') }}" alt="Visa">
                                                <img src="{{ asset('images/payments/mastercard.png') }}"
                                                    alt="Mastercard">
                                                <img src="{{ asset('images/payments/paypal.svg') }}" alt="PayPal">
                                                <img src="{{ asset('images/payments/satispay.webp') }}"
                                                    alt="Satispay">
                                                <img src="{{ asset('images/payments/scalapay.png') }}"
                                                    alt="Scalapay">
                                                <img src="{{ asset('images/payments/klarna.png') }}" alt="Klarna">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
            <div class="footer-mobile">
                <div data-elementor-type="wp-post" data-elementor-id="4128" class="elementor elementor-4128"
                    data-elementor-post-type="motta_footer">
                    <section
                        class="elementor-section elementor-top-section elementor-element elementor-element-23c5f1d0 elementor-section-boxed elementor-section-height-default elementor-section-height-default motta-responsive-column motta-tablet-column--default motta-responsive-column motta-mobile-column--default"
                        data-id="23c5f1d0" data-element_type="section" data-e-type="section">
                        <div class="elementor-container elementor-column-gap-default">
                            <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-27ce225d"
                                data-id="27ce225d" data-element_type="column" data-e-type="column">
                                <div class="elementor-widget-wrap elementor-element-populated">
                                    <div class="elementor-element elementor-element-67e137ac elementor-widget-divider--view-line elementor-widget elementor-widget-divider"
                                        data-id="67e137ac" data-element_type="widget" data-e-type="widget"
                                        data-widget_type="divider.default">
                                        <div class="elementor-divider">
                                            <span class="elementor-divider-separator">
                                            </span>
                                        </div>
                                    </div>
                                    <div class="elementor-element elementor-element-b14b656 motta-navigation-menu--column elementor-widget elementor-widget-motta-navigation-menu"
                                        data-id="b14b656" data-element_type="widget" data-e-type="widget"
                                        data-settings="{&quot;toggle_menu&quot;:&quot;yes&quot;,&quot;toggle_menu_mobile&quot;:&quot;yes&quot;,&quot;toggle_status_mobile&quot;:&quot;yes&quot;,&quot;toggle_status&quot;:&quot;yes&quot;}"
                                        data-widget_type="motta-navigation-menu.default">
                                        <div class="elementor-widget-container">
                                            <div
                                                class="motta-navigation-menu-element motta-navigation-menu__container--group">
                                                <div class="motta-navigation-menu__title">{{ __('Il nostro magazzino') }}</div>
                                                <nav class="motta-navigation-menu">
                                                    <ul id="menu-footer-know-us-1"
                                                        class="nav-menu motta-navigation-menu__menu">
                                                        <li
                                                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-21191">
                                                            <a href="{{ route('page', 'despre-noi') }}" data-title="{{ __('Chi siamo') }}">{{ __('Chi siamo') }}</a>
                                                        </li>
                                                        <li
                                                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-21232">
                                                            <a href="{{ route('shop') }}" data-title="{{ __('Negozio') }}">{{ __('Negozio') }}</a>
                                                        </li>
                                                        <li
                                                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-21233">
                                                            <a href="{{ route('contact') }}"
                                                                data-title="{{ __('Contattaci') }}">{{ __('Contattaci') }}</a>
                                                        </li>
                                                    </ul>
                                                </nav>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <section
                        class="elementor-section elementor-top-section elementor-element elementor-element-4cd5ee80 elementor-section-boxed elementor-section-height-default elementor-section-height-default motta-responsive-column motta-tablet-column--default motta-responsive-column motta-mobile-column--default"
                        data-id="4cd5ee80" data-element_type="section" data-e-type="section">
                        <div class="elementor-container elementor-column-gap-default">
                            <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-603371fe"
                                data-id="603371fe" data-element_type="column" data-e-type="column">
                                <div class="elementor-widget-wrap elementor-element-populated">
                                    <div class="elementor-element elementor-element-6b6a3af0 elementor-widget-divider--view-line elementor-widget elementor-widget-divider"
                                        data-id="6b6a3af0" data-element_type="widget" data-e-type="widget"
                                        data-widget_type="divider.default">
                                        <div class="elementor-divider">
                                            <span class="elementor-divider-separator">
                                            </span>
                                        </div>
                                    </div>
                                    <div class="elementor-element elementor-element-7c996802 motta-navigation-menu--column elementor-widget elementor-widget-motta-navigation-menu"
                                        data-id="7c996802" data-element_type="widget" data-e-type="widget"
                                        data-settings="{&quot;toggle_menu_mobile&quot;:&quot;yes&quot;,&quot;toggle_menu&quot;:&quot;yes&quot;}"
                                        data-widget_type="motta-navigation-menu.default">
                                        <div class="elementor-widget-container">
                                            <div
                                                class="motta-navigation-menu-element motta-navigation-menu__container--group">
                                                <div class="motta-navigation-menu__title">{{ __('Le nostre politiche') }}</div>
                                                <nav class="motta-navigation-menu">
                                                    <ul id="menu-footer-policy-1"
                                                        class="nav-menu motta-navigation-menu__menu">
                                                        <li
                                                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-21235">
                                                            <a href="{{ route('page', 'confidentialitate') }}" data-title="{{ __('Privacy') }}">{{ __('Privacy') }}</a>
                                                        </li>
                                                        <li
                                                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-21236">
                                                            <a href="{{ route('page', 'expediere-si-livrare') }}"
                                                                data-title="{{ __('Spedizione e consegna') }}">{{ __('Spedizione e consegna') }}</a>
                                                        </li>
                                                        <li
                                                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-21237">
                                                            <a href="{{ route('page', 'returnari-si-rambursari') }}"
                                                                data-title="{{ __('Resi e rimborsi') }}">{{ __('Resi e rimborsi') }}</a>
                                                        </li>
                                                        <li
                                                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-21238">
                                                            <a href="{{ route('page', 'note-legale') }}" data-title="{{ __('Note legali') }}">{{ __('Note legali') }}</a>
                                                        </li>
                                                        <li
                                                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-21239">
                                                            <a href="{{ route('page', 'metode-de-plata') }}"
                                                                data-title="{{ __('Metodi di pagamento') }}">{{ __('Metodi di pagamento') }}</a>
                                                        </li>
                                                        <li
                                                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-21286">
                                                            <a href="{{ route('page', 'termeni-si-conditii') }}"
                                                                data-title="{{ __('Termini e condizioni') }}">{{ __('Termini e condizioni') }}</a>
                                                        </li>
                                                    </ul>
                                                </nav>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <section
                        class="elementor-section elementor-top-section elementor-element elementor-element-2dd0b0b3 elementor-section-boxed elementor-section-height-default elementor-section-height-default motta-responsive-column motta-tablet-column--default motta-responsive-column motta-mobile-column--default"
                        data-id="2dd0b0b3" data-element_type="section" data-e-type="section">
                        <div class="elementor-container elementor-column-gap-default">
                            <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-3c10d15c"
                                data-id="3c10d15c" data-element_type="column" data-e-type="column">
                                <div class="elementor-widget-wrap elementor-element-populated">
                                    <div class="elementor-element elementor-element-1d1a19d7 elementor-widget-divider--view-line elementor-widget elementor-widget-divider"
                                        data-id="1d1a19d7" data-element_type="widget" data-e-type="widget"
                                        data-widget_type="divider.default">
                                        <div class="elementor-divider">
                                            <span class="elementor-divider-separator">
                                            </span>
                                        </div>
                                    </div>
                                    <div class="elementor-element elementor-element-339bb943 motta-navigation-menu--column elementor-widget elementor-widget-motta-navigation-menu"
                                        data-id="339bb943" data-element_type="widget" data-e-type="widget"
                                        data-settings="{&quot;toggle_menu_mobile&quot;:&quot;yes&quot;,&quot;toggle_menu&quot;:&quot;yes&quot;}"
                                        data-widget_type="motta-navigation-menu.default">
                                        <div class="elementor-widget-container">
                                            <div
                                                class="motta-navigation-menu-element motta-navigation-menu__container--group">
                                                <div class="motta-navigation-menu__title">{{ __('Il mio account') }}</div>
                                                <nav class="motta-navigation-menu">
                                                    <ul id="menu-footer-orders-returns-1"
                                                        class="nav-menu motta-navigation-menu__menu">
                                                        <li
                                                            class="menu-item menu-item-type-custom menu-item-object-custom menu-item-6655">
                                                            <a href="{{ route('tracking-order') }}"
                                                                data-title="{{ __('Traccia ordine') }}">{{ __('Traccia ordine') }}</a>
                                                        </li>
                                                        <li
                                                            class="menu-item menu-item-type-custom menu-item-object-custom menu-item-6656">
                                                            <a href="{{ route('page', 'expediere-si-livrare') }}"
                                                                data-title="{{ __('Spedizione e consegna') }}">{{ __('Spedizione e consegna') }}</a>
                                                        </li>
                                                        <li
                                                            class="menu-item menu-item-type-custom menu-item-object-custom menu-item-6657">
                                                            <a href="{{ route('page', 'returnari-si-rambursari') }}" data-title="{{ __('Resi e cambi') }}">{{ __('Resi e cambi') }}</a>
                                                        </li>
                                                    </ul>
                                                </nav>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                    <section
                        class="elementor-section elementor-top-section elementor-element elementor-element-56d64e4c elementor-section-boxed elementor-section-height-default elementor-section-height-default motta-responsive-column motta-tablet-column--default motta-responsive-column motta-mobile-column--default"
                        data-id="56d64e4c" data-element_type="section" data-e-type="section">
                        <div class="elementor-container elementor-column-gap-default">
                            <div class="elementor-column elementor-col-100 elementor-top-column elementor-element elementor-element-4f661b14"
                                data-id="4f661b14" data-element_type="column" data-e-type="column">
                                <div class="elementor-widget-wrap elementor-element-populated">
                                    <div class="elementor-element elementor-element-70f86ba5 elementor-widget elementor-widget-html"
                                        data-id="70f86ba5" data-element_type="widget" data-e-type="widget"
                                        data-widget_type="html.default">
                                        <div>

                                            <img src="{{ asset('images/logo-safir.png') }}" alt="Safir Forest"
                                                style="width:min(240px, 72vw);height:auto;max-width:100%;margin-bottom:12px;background:transparent;">

                                            <div style="font-size:14px;line-height:2.9;">

                                                <div>
                                                    <span style="font-weight:600;">SAFIR FOREST TRANS SRL</span>
                                                </div>

                                                <div>
                                                    <span style="font-weight:600;">{{ __('Indirizzo:') }}</span>
                                                    Șoseaua Centurii, Jilava, Ilfov, 077120, România
                                                </div>

                                                <div>
                                                    <span style="font-weight:600;">CUI:</span>
                                                    35873873
                                                    ·
                                                    <span style="font-weight:600;">{{ __('Cod TVA:') }}</span>
                                                    RO35873873
                                                    ·
                                                    <span style="font-weight:600;">{{ __('Nr. Reg. Com.:') }}</span>
                                                    J23/1303/2016
                                                </div>

                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>
                </div>
            </div>
        </footer>
    </div>


<a href="#page" id="gotop"><span class="motta-svg-icon motta-svg-icon--pr-arrow"><svg width="24"
        height="24" aria-hidden="true" role="img" focusable="false" viewBox="0 0 32 32">
        <path
            d="M20.112 5.488l-1.824 1.824 7.424 7.408h-22.512v2.56h22.512l-7.424 7.408 1.824 1.824 10.496-10.512z">
        </path>
    </svg></span></a>
</div><!-- #page -->

<div id="search-modal" class="modal search-modal">
<div class="modal__backdrop"></div>
<div class="modal__container">
    <div class="modal__header">
        <form class="search-modal__form" method="get" action="{{ route('shop') }}">
            <input type="search" name="s"
                class="search-modal__field motta-input--medium  motta-input--raised"
                value="{{ request('s', request('search')) }}" placeholder="{{ __('Cerca prodotti') }}"
                autocomplete="off">
            <button class="search-modal__submit mt-button__icon--subtle motta-button--text" type="submit"
                aria-label="{{ __('Cerca') }}"><span class="motta-svg-icon motta-svg-icon--search"><svg width="24"
                        height="24" aria-hidden="true" role="img" focusable="false"
                        viewBox="0 0 32 32">
                        <path
                            d="M28.8 26.544l-5.44-5.44c1.392-1.872 2.24-4.192 2.24-6.704 0-6.176-5.024-11.2-11.2-11.2s-11.2 5.024-11.2 11.2 5.024 11.2 11.2 11.2c2.512 0 4.832-0.848 6.688-2.24l5.44 5.44 2.272-2.256zM6.4 14.4c0-4.416 3.584-8 8-8s8 3.584 8 8-3.584 8-8 8-8-3.584-8-8z">
                        </path>
                    </svg></span></button>
            <span class="motta-svg-icon motta-svg-icon--close close-search-results"><svg width="24"
                    height="24" aria-hidden="true" role="img" focusable="false"
                    viewBox="0 0 32 32">
                    <path
                        d="M28.336 5.936l-2.272-2.272-10.064 10.080-10.064-10.080-2.272 2.272 10.080 10.064-10.080 10.064 2.272 2.272 10.064-10.080 10.064 10.080 2.272-2.272-10.080-10.064z">
                    </path>
                </svg></span>
            <div class="header-search__results search-results woocommerce"></div>
        </form>
    </div>

    <div class="modal__content">
    </div>
    <button class="modal__button-close motta-button--text" type="submit"><span
            class="motta-svg-icon motta-svg-icon--close"><svg width="24" height="24"
                aria-hidden="true" role="img" focusable="false" viewBox="0 0 32 32">
                <path
                    d="M28.336 5.936l-2.272-2.272-10.064 10.080-10.064-10.080-2.272 2.272 10.080 10.064-10.080 10.064 2.272 2.272 10.064-10.080 10.064 10.080 2.272-2.272-10.080-10.064z">
                </path>
            </svg></span> {{ __('Chiudi') }}</button>
</div>
</div>
<div id="motta-mobile-navigation-bar" class="motta-mobile-navigation-bar steard_adaptive">

<a href="/" class="motta-mobile-navigation-bar__icon home-icon">
    <span class="motta-svg-icon motta-svg-icon--home"><svg width="24" height="24"
            aria-hidden="true" role="img" focusable="false" viewBox="0 0 32 32">
            <path
                d="M27.52 11.84l-9.6-7.2c-0.64-0.48-1.28-0.64-1.92-0.64s-1.28 0.16-1.92 0.64l-9.6 7.2c-0.8 0.64-1.28 1.6-1.28 2.56v11.2c0 1.76 1.44 3.2 3.2 3.2h19.2c1.76 0 3.2-1.44 3.2-3.2v-11.2c0-0.96-0.48-1.92-1.28-2.56zM25.6 25.6h-7.2v-4c0-1.28-1.12-2.4-2.4-2.4s-2.4 1.12-2.4 2.4v4h-7.2v-11.2l9.6-7.2 9.6 7.2v11.2z">
            </path>
        </svg></span> <em>{{ __('Inizio') }}</em>
</a>
<a href="/negozio/" class="motta-mobile-navigation-bar__icon menu-icon">
    <span class="motta-svg-icon motta-svg-icon--categories-v2"><svg width="24" height="24"
            aria-hidden="true" role="img" focusable="false" viewBox="0 0 32 32">
            <path
                d="M8.8 6.4c1.328 0 2.4 1.072 2.4 2.4s-1.072 2.4-2.4 2.4-2.4-1.072-2.4-2.4 1.072-2.4 2.4-2.4zM8.8 3.2c-3.088 0-5.6 2.512-5.6 5.6s2.512 5.6 5.6 5.6 5.6-2.512 5.6-5.6-2.512-5.6-5.6-5.6v0z">
            </path>
            <path
                d="M23.2 6.4c1.328 0 2.4 1.072 2.4 2.4s-1.072 2.4-2.4 2.4-2.4-1.072-2.4-2.4 1.072-2.4 2.4-2.4zM23.2 3.2c-3.088 0-5.6 2.512-5.6 5.6s2.512 5.6 5.6 5.6 5.6-2.512 5.6-5.6-2.512-5.6-5.6-5.6v0z">
            </path>
            <path
                d="M8.8 20.8c1.328 0 2.4 1.072 2.4 2.4s-1.072 2.4-2.4 2.4-2.4-1.072-2.4-2.4 1.072-2.4 2.4-2.4zM8.8 17.6c-3.088 0-5.6 2.512-5.6 5.6s2.512 5.6 5.6 5.6 5.6-2.512 5.6-5.6-2.512-5.6-5.6-5.6v0z">
            </path>
            <path
                d="M23.2 20.8c1.328 0 2.4 1.072 2.4 2.4s-1.072 2.4-2.4 2.4-2.4-1.072-2.4-2.4 1.072-2.4 2.4-2.4zM23.2 17.6c-3.088 0-5.6 2.512-5.6 5.6s2.512 5.6 5.6 5.6 5.6-2.512 5.6-5.6-2.512-5.6-5.6-5.6v0z">
            </path>
        </svg></span> <em>{{ __('Negozio') }}</em>
</a>

<a href="/carrello/" class="motta-mobile-navigation-bar__icon cart-icon" data-toggle="off-canvas"
    data-target="cart-panel">
    <span>
        <span class="motta-svg-icon motta-svg-icon--cart-trolley"><svg width="24" height="24"
                aria-hidden="true" role="img" focusable="false" viewBox="0 0 32 32">
                <path
                    d="M25.248 22.4l3.552-14.4h-18.528l-0.96-4.8h-6.112v3.2h3.488l3.2 16h15.36zM24.704 11.2l-1.968 8h-10.24l-1.6-8h13.808z">
                </path>
                <path
                    d="M25.6 26.4c0 1.325-1.075 2.4-2.4 2.4s-2.4-1.075-2.4-2.4c0-1.325 1.075-2.4 2.4-2.4s2.4 1.075 2.4 2.4z">
                </path>
                <path
                    d="M14.4 26.4c0 1.325-1.075 2.4-2.4 2.4s-2.4-1.075-2.4-2.4c0-1.325 1.075-2.4 2.4-2.4s2.4 1.075 2.4 2.4z">
                </path>
            </svg></span> <span class="counter cart-counter hidden">0</span>
    </span>
    <em>{{ __('Carrello') }}</em>
</a>

<a href="{{ route('wishlist') }}" class="motta-mobile-navigation-bar__icon wishlist-icon">
    <span>
        <span class="motta-svg-icon motta-svg-icon--wishlist"><svg width="24" height="24"
                aria-hidden="true" role="img" focusable="false" viewBox="0 0 32 32">
                <path
                    d="M22.736 6.4v0c1.792 0 3.44 1.12 4.128 2.768 0.8 1.92 0.112 4.144-1.856 6.112l-9.024 8.992-9.024-8.976c-1.984-1.984-2.64-4.144-1.824-6.080 0.688-1.68 2.352-2.8 4.144-2.8 1.504 0 3.040 0.752 4.448 2.16l2.256 2.256 2.256-2.256c1.44-1.424 2.992-2.176 4.496-2.176zM22.736 3.2c-2.176 0-4.544 0.912-6.752 3.104-2.192-2.176-4.544-3.088-6.704-3.088-6.368 0-11.040 7.904-4.576 14.336l11.28 11.248 11.28-11.248c6.496-6.448 1.856-14.352-4.528-14.352v0z">
                </path>
            </svg></span> <span class="counter wishlist-counter"
            data-wishlist-counter>{{ auth()->check() ? auth()->user()->favorites()->count() : 0 }}</span>
    </span>
    <em>{{ __('Lista desideri') }}</em>
</a>

<a href="{{ route('account') }}" class="motta-mobile-navigation-bar__icon account-icon"
    data-toggle="off-canvas" data-target="account-panel">
    <span class="motta-svg-icon motta-svg-icon--account"><svg width="24" height="24"
            aria-hidden="true" role="img" focusable="false" viewBox="0 0 32 32">
            <path
                d="M16 16c-4.064 0-6.4-2.336-6.4-6.4 0-3.536 2.864-6.4 6.4-6.4s6.4 2.864 6.4 6.4c0 4-2.4 6.4-6.4 6.4zM16 6.4c-1.76 0-3.2 1.44-3.2 3.2 0 2.272 0.928 3.2 3.2 3.2 2.24 0 3.2-0.96 3.2-3.2 0-1.76-1.44-3.2-3.2-3.2z">
            </path>
            <path
                d="M27.2 28.8h-22.4v-3.2c0-4.416 3.584-8 8-8h6.4c4.416 0 8 3.584 8 8v3.2zM8 25.6h16c0-2.64-2.16-4.8-4.8-4.8h-6.4c-2.64 0-4.8 2.16-4.8 4.8z">
            </path>
        </svg></span> <em>{{ __('Account') }}</em>
</a>
</div>
<script type="speculationrules">
{"prefetch":[{"source":"document","where":{"e":[{"href_matches":"/*"},{"not":{"href_matches":["/wp-*.php","/wp-admin/*","/wp-content/uploads/*","/wp-content/*","/wp-content/plugins/*","/wp-content/themes/motta-child/*","/wp-content/themes/motta/*","/*\\?(.+)"]}},{"not":{"selector_matches":"a[rel~=\"nofollow\"]"}},{"not":{"selector_matches":".no-prefetch, .no-prefetch a"}}]},"eagerness":"conservative"}]}
</script>

<script id='kirki-viewport-lists'>
    var kirkiViewports = {
        "md": {
            "value": 1200,
            "scale": 1,
            "minWidth": 1200,
            "maxWidth": 1200,
            "title": "Desktop",
            "icon": "desktop",
            "activeIcon": "desktop-hover",
            "id": "md",
            "type": "max"
        },
        "tablet": {
            "value": 991,
            "scale": 1,
            "minWidth": 991,
            "maxWidth": 991,
            "title": "Tablet",
            "icon": "tablet-default",
            "activeIcon": "tablet-hover",
            "type": "max",
            "id": "tablet"
        },
        "mobileLescape": {
            "value": 767,
            "scale": 1,
            "minWidth": 767,
            "maxWidth": 767,
            "title": "Lescape",
            "icon": "phone-hr-default",
            "activeIcon": "phone-hr-hover",
            "type": "max",
            "id": "mobileLescape"
        },
        "mobile": {
            "value": 575,
            "scale": 1,
            "minWidth": 575,
            "maxWidth": 575,
            "title": "Mobile",
            "icon": "phone-vr-default",
            "activeIcon": "phone-vr-hover",
            "type": "max",
            "id": "mobile"
        }
    };
</script>
<script id='kirki-variable-lists'>
    var kirkiCSSVariable = {
        "data": [{
            "title": "Colors",
            "key": "color",
            "modes": [{
                "title": "Default",
                "key": "default"
            }],
            "variables": []
        }, {
            "title": "Numbers",
            "key": "size",
            "modes": [{
                "title": "Default",
                "key": "default"
            }],
            "variables": []
        }, {
            "title": "Text Styles",
            "key": "text-style",
            "modes": [{
                "title": "Default",
                "key": "default"
            }],
            "variables": []
        }, {
            "title": "Font Family",
            "key": "font-family",
            "modes": [{
                "title": "Default",
                "key": "default"
            }],
            "variables": []
        }]
    };
</script>
<script id="kirki-api-e-nonce">
    window.wp_kirki = {
        ajaxUrl: "/wp-admin/admin-ajax.php",
        restUrl: "/wp-json/",
        siteUrl: "",
        apiVersion: "v1",
        postId: "4442",
        nonce: "233687c294",
        call_from: "",
        templateId: "",
        context: {
            "id": 4442,
            "type": "post"
        }
    };
</script>
<div id="quick-view-modal" class="quick-view-modal modal single-product">
<div class="modal__backdrop"></div>
<div class="modal__quickview">
    <span class="motta-svg-icon motta-svg-icon--close modal__button-close"><svg width="24"
            height="24" aria-hidden="true" role="img" focusable="false" viewBox="0 0 32 32">
            <path
                d="M28.336 5.936l-2.272-2.272-10.064 10.080-10.064-10.080-2.272 2.272 10.080 10.064-10.080 10.064 2.272 2.272 10.064-10.080 10.064 10.080 2.272-2.272-10.080-10.064z">
            </path>
        </svg></span>
    <div class="modal__content woocommerce">
        <div class="modal__product product-quickview"></div>
    </div>
</div>
<span class="modal__loader"><span class="mottaSpinner"></span></span>
</div>
<script>
    const lazyloadRunObserver = () => {
        const lazyloadBackgrounds = document.querySelectorAll(`.e-con.e-parent:not(.e-lazyloaded)`);
        const lazyloadBackgroundObserver = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    let lazyloadBackground = entry.target;
                    if (lazyloadBackground) {
                        lazyloadBackground.classList.add('e-lazyloaded');
                    }
                    lazyloadBackgroundObserver.unobserve(entry.target);
                }
            });
        }, {
            rootMargin: '200px 0px 200px 0px'
        });
        lazyloadBackgrounds.forEach((lazyloadBackground) => {
            lazyloadBackgroundObserver.observe(lazyloadBackground);
        });
    };
    const events = [
        'DOMContentLoaded',
        'elementor/lazyload/observe',
    ];
    events.forEach((event) => {
        document.addEventListener(event, lazyloadRunObserver);
    });
</script>

<div id="hamburger-panel" class="offscreen-panel offscreen-panel--side-left hamburger-panel">
<div class="panel__backdrop"></div>
<div class="panel__container">
    <span class="motta-svg-icon motta-svg-icon--close panel__button-close"><svg width="24"
            height="24" aria-hidden="true" role="img" focusable="false" viewBox="0 0 32 32">
            <path
                d="M28.336 5.936l-2.272-2.272-10.064 10.080-10.064-10.080-2.272 2.272 10.080 10.064-10.080 10.064 2.272 2.272 10.064-10.080 10.064 10.080 2.272-2.272-10.080-10.064z">
            </path>
        </svg></span>
    <div class="panel__header">
        <div class="header-category__box">
            <div class="header-category__box-image"></div>
            <div class="header-category__top">
                <span class="header-category__back">
                    <span class="motta-svg-icon motta-svg-icon--left"><svg width="24" height="24"
                            aria-hidden="true" role="img" focusable="false" viewBox="0 0 32 32">
                            <path d="M20.58 2.58l2.84 2.84-10.6 10.58 10.6 10.58-2.84 2.84-13.4-13.42z"></path>
                        </svg></span>{{ __('Menu principale') }} </span>
                <span class="motta-svg-icon motta-svg-icon--close panel__button-close"><svg width="24"
                        height="24" aria-hidden="true" role="img" focusable="false"
                        viewBox="0 0 32 32">
                        <path
                            d="M28.336 5.936l-2.272-2.272-10.064 10.080-10.064-10.080-2.272 2.272 10.080 10.064-10.080 10.064 2.272 2.272 10.064-10.080 10.064 10.080 2.272-2.272-10.080-10.064z">
                        </path>
                    </svg></span>
            </div>
            <div class="header-category__sub-title"></div>
        </div>
        <a href="{{ route('account') }}" class="motta-button  motta-button-text hamburger-panel__name">
            <span class="motta-button__icon"><span class="motta-svg-icon motta-svg-icon--account"><svg
                        width="24" height="24" aria-hidden="true" role="img"
                        focusable="false" viewBox="0 0 32 32">
                        <path
                            d="M16 16c-4.064 0-6.4-2.336-6.4-6.4 0-3.536 2.864-6.4 6.4-6.4s6.4 2.864 6.4 6.4c0 4-2.4 6.4-6.4 6.4zM16 6.4c-1.76 0-3.2 1.44-3.2 3.2 0 2.272 0.928 3.2 3.2 3.2 2.24 0 3.2-0.96 3.2-3.2 0-1.76-1.44-3.2-3.2-3.2z">
                        </path>
                        <path
                            d="M27.2 28.8h-22.4v-3.2c0-4.416 3.584-8 8-8h6.4c4.416 0 8 3.584 8 8v3.2zM8 25.6h16c0-2.64-2.16-4.8-4.8-4.8h-6.4c-2.64 0-4.8 2.16-4.8 4.8z">
                        </path>
                    </svg></span></span>
            <span class="motta-button__text">@auth {{ __('Ciao,') }} {{ explode(' ', auth()->user()->name)[0] }}
                @else
                {{ __('Ciao, Accedi') }} @endauth
            </span>
        </a>
    </div>

    <div class="panel__content ">
        <div class="hamburger-panel__item"><a class="motta-button  motta-button--text"
                href="{{ route('wishlist') }}">
                <span class="motta-button__icon"><span class="motta-svg-icon motta-svg-icon--wishlist"><svg
                            width="24" height="24" aria-hidden="true" role="img"
                            focusable="false" viewBox="0 0 32 32">
                            <path
                                d="M22.736 6.4v0c1.792 0 3.44 1.12 4.128 2.768 0.8 1.92 0.112 4.144-1.856 6.112l-9.024 8.992-9.024-8.976c-1.984-1.984-2.64-4.144-1.824-6.080 0.688-1.68 2.352-2.8 4.144-2.8 1.504 0 3.040 0.752 4.448 2.16l2.256 2.256 2.256-2.256c1.44-1.424 2.992-2.176 4.496-2.176zM22.736 3.2c-2.176 0-4.544 0.912-6.752 3.104-2.192-2.176-4.544-3.088-6.704-3.088-6.368 0-11.040 7.904-4.576 14.336l11.28 11.248 11.28-11.248c6.496-6.448 1.856-14.352-4.528-14.352v0z">
                            </path>
                        </svg></span></span>
                <span class="motta-button__text">{{ __('Lista desideri') }}</span>

            </a></div>
        <div class="hamburger-panel__item"><a class="motta-button  motta-button--text"
                href="/traccia-ordine/">
                <span class="motta-button__icon"><span
                        class="motta-svg-icon motta-svg-icon--track-order"><svg width="24"
                            height="24" aria-hidden="true" role="img" focusable="false"
                            viewBox="0 0 32 32">
                            <path
                                d="M24.528 3.2h-17.056l-4.272 8.96v16.64h25.6v-16.64l-4.272-8.96zM24.8 11.2h-7.2v-4.8h4.912l2.288 4.8zM9.488 6.4h4.912v4.8h-7.2l2.288-4.8zM6.4 25.6v-11.2h8v3.2h3.2v-3.2h8v11.2h-19.2z">
                            </path>
                        </svg></span></span>
                <span class="motta-button__text">{{ __('Traccia ordine') }}</span>
            </a></div>
        <div class="hamburger-panel__item"><a class="motta-button  motta-button--text"
                href="/centro-assistenza/">
                <span class="motta-button__icon"><span
                        class="motta-svg-icon motta-svg-icon--help-center"><svg width="24"
                            height="24" aria-hidden="true" role="img" focusable="false"
                            viewBox="0 0 32 32">
                            <path
                                d="M16 6.4c5.296 0 9.6 4.304 9.6 9.6s-4.304 9.6-9.6 9.6-9.6-4.304-9.6-9.6 4.304-9.6 9.6-9.6zM16 3.2c-7.072 0-12.8 5.728-12.8 12.8s5.728 12.8 12.8 12.8 12.8-5.728 12.8-12.8-5.728-12.8-12.8-12.8v0z">
                            </path>
                            <path
                                d="M14.8 18.16c-0.048-0.224-0.064-0.448-0.064-0.704 0-0.752 0.304-1.568 1.216-2.256l0.816-0.608c0.432-0.32 0.576-0.704 0.576-1.12 0-0.624-0.464-1.232-1.424-1.232-0.928 0-1.472 0.752-1.472 1.504 0 0.368 0.032 0.528 0.048 0.592l-2.24-0.080c-0.048-0.224-0.064-0.464-0.064-0.672 0-1.872 1.392-3.456 3.728-3.456 2.592 0 3.888 1.552 3.888 3.152 0 1.28-0.592 2.16-1.552 2.88l-0.608 0.448c-0.56 0.416-0.944 0.832-0.944 1.552h-1.904zM15.808 19.104c0.768 0 1.392 0.624 1.392 1.392 0 0.752-0.624 1.376-1.392 1.376s-1.376-0.624-1.376-1.376c0-0.768 0.608-1.392 1.376-1.392z">
                            </path>
                        </svg></span></span>
                <span class="motta-button__text">{{ __('Centro assistenza') }}</span>
            </a></div>
        <hr class="mobile-menu__divider divider">
    <nav class="main-navigation primary-navigation">
    <ul id="menu-primary-menu" class="menu">
        <li id="menu-item-21043"
            class="menu-item menu-item-type-taxonomy menu-item-object-product_cat menu-item-21043"><a
                href="{{ route('category', 'peleti-din-lemn') }}" data-title="{{ __('Pellet di legno') }}">{{ __('Pellet di legno') }}</a></li>
        <li id="menu-item-21044"
            class="menu-item menu-item-type-taxonomy menu-item-object-product_cat menu-item-21044"><a
                href="{{ route('category', 'sobe-pe-peleti') }}" data-title="{{ __('Stufe a pellet') }}">{{ __('Stufe a pellet') }}</a></li>
        <li id="menu-item-21100"
            class="menu-item menu-item-type-taxonomy menu-item-object-product_cat menu-item-21100"><a
                href="{{ route('category', 'lemn-de-foc') }}" data-title="{{ __('Legna da ardere') }}">{{ __('Legna da ardere') }}</a></li>
        <li id="menu-item-21473"
            class="menu-item menu-item-type-taxonomy menu-item-object-product_cat menu-item-21473"><a
                href="{{ route('category', 'brichete-din-lemn') }}"
                data-title="{{ __('Bricchetti di legno') }}">{{ __('Bricchetti di legno') }}</a></li>
    </ul>
</nav>
        <nav class="preferences-menu">
            <div class="preferences-menu__heading">{{ __('Preferenze') }}</div>
            <ul>

            </ul>
        </nav>
    </div>
</div>
</div>
<div id="account-panel" class="offscreen-panel account-panel">
<div class="panel__backdrop"></div>
<div class="panel__container">
    <span class="motta-svg-icon motta-svg-icon--close panel__button-close"><svg width="24"
            height="24" aria-hidden="true" role="img" focusable="false" viewBox="0 0 32 32">
            <path
                d="M28.336 5.936l-2.272-2.272-10.064 10.080-10.064-10.080-2.272 2.272 10.080 10.064-10.080 10.064 2.272 2.272 10.064-10.080 10.064 10.080 2.272-2.272-10.080-10.064z">
            </path>
        </svg></span>
    <div class="panel__header">
        <div class="account-panel__avatar"><span class="motta-svg-icon motta-svg-icon--account"><svg
                    width="24" height="24" aria-hidden="true" role="img" focusable="false"
                    viewBox="0 0 32 32">
                    <path
                        d="M16 16c-4.064 0-6.4-2.336-6.4-6.4 0-3.536 2.864-6.4 6.4-6.4s6.4 2.864 6.4 6.4c0 4-2.4 6.4-6.4 6.4zM16 6.4c-1.76 0-3.2 1.44-3.2 3.2 0 2.272 0.928 3.2 3.2 3.2 2.24 0 3.2-0.96 3.2-3.2 0-1.76-1.44-3.2-3.2-3.2z">
                    </path>
                    <path
                        d="M27.2 28.8h-22.4v-3.2c0-4.416 3.584-8 8-8h6.4c4.416 0 8 3.584 8 8v3.2zM8 25.6h16c0-2.64-2.16-4.8-4.8-4.8h-6.4c-2.64 0-4.8 2.16-4.8 4.8z">
                    </path>
                </svg></span></div>
        <div class="account-panel__name">{{ __('Il mio account') }}</div>
    </div>

    <div class="panel__content">
        <ul class="account-panel__links">
            <li class="account-panel__link"><a class="motta-button  motta-button--text"
                    href="{{ route('account') }}">
                    <span class="motta-button__icon"><span
                            class="motta-svg-icon motta-svg-icon--account"><svg width="24"
                                height="24" aria-hidden="true" role="img" focusable="false"
                                viewBox="0 0 32 32">
                                <path
                                    d="M16 16c-4.064 0-6.4-2.336-6.4-6.4 0-3.536 2.864-6.4 6.4-6.4s6.4 2.864 6.4 6.4c0 4-2.4 6.4-6.4 6.4zM16 6.4c-1.76 0-3.2 1.44-3.2 3.2 0 2.272 0.928 3.2 3.2 3.2 2.24 0 3.2-0.96 3.2-3.2 0-1.76-1.44-3.2-3.2-3.2z">
                                </path>
                                <path
                                    d="M27.2 28.8h-22.4v-3.2c0-4.416 3.584-8 8-8h6.4c4.416 0 8 3.584 8 8v3.2zM8 25.6h16c0-2.64-2.16-4.8-4.8-4.8h-6.4c-2.64 0-4.8 2.16-4.8 4.8z">
                                </path>
                            </svg></span></span>
                    <span class="motta-button__text">@auth {{ __('Il mio account') }}
                        @else
                        {{ __('Accedi') }} @endauth
                    </span>
                </a></li>@auth<li class="account-panel__link">
                    <form method="POST" action="{{ route('logout') }}"><button type="submit"
                            class="motta-button motta-button--text" style="width:100%;text-align:left;">
                            <span class="motta-button__icon"><span
                                    class="motta-svg-icon motta-svg-icon--account"><svg width="24"
                                        height="24" aria-hidden="true" role="img" focusable="false"
                                        viewBox="0 0 32 32">
                                        <path
                                            d="M16 16c-4.064 0-6.4-2.336-6.4-6.4 0-3.536 2.864-6.4 6.4-6.4s6.4 2.864 6.4 6.4c0 4-2.4 6.4-6.4 6.4zM16 6.4c-1.76 0-3.2 1.44-3.2 3.2 0 2.272 0.928 3.2 3.2 3.2 2.24 0 3.2-0.96 3.2-3.2 0-1.76-1.44-3.2-3.2-3.2z">
                                        </path>
                                    </svg></span></span>
                            <span class="motta-button__text">{{ __('Esci') }}</span>
                        </button>@csrf</form>
            </li>@endauth
            <li class="account-panel__link">
                <a class="motta-button  motta-button--text" href="{{ route('wishlist') }}">
                    <span class="motta-button__icon"><span
                            class="motta-svg-icon motta-svg-icon--wishlist"><svg width="24"
                                height="24" aria-hidden="true" role="img" focusable="false"
                                viewBox="0 0 32 32">
                                <path
                                    d="M22.736 6.4v0c1.792 0 3.44 1.12 4.128 2.768 0.8 1.92 0.112 4.144-1.856 6.112l-9.024 8.992-9.024-8.976c-1.984-1.984-2.64-4.144-1.824-6.080 0.688-1.68 2.352-2.8 4.144-2.8 1.504 0 3.040 0.752 4.448 2.16l2.256 2.256 2.256-2.256c1.44-1.424 2.992-2.176 4.496-2.176zM22.736 3.2c-2.176 0-4.544 0.912-6.752 3.104-2.192-2.176-4.544-3.088-6.704-3.088-6.368 0-11.040 7.904-4.576 14.336l11.28 11.248 11.28-11.248c6.496-6.448 1.856-14.352-4.528-14.352v0z">
                                </path>
                            </svg></span></span>
                    <span class="motta-button__text">{{ __('Lista desideri') }}</span>

                </a>
            </li>
            <li class="account-panel__link"><a class="motta-button  motta-button--text"
                    href="/traccia-ordine/">
                    <span class="motta-button__icon"><span
                            class="motta-svg-icon motta-svg-icon--track-order"><svg width="24"
                                height="24" aria-hidden="true" role="img" focusable="false"
                                viewBox="0 0 32 32">
                                <path
                                    d="M24.528 3.2h-17.056l-4.272 8.96v16.64h25.6v-16.64l-4.272-8.96zM24.8 11.2h-7.2v-4.8h4.912l2.288 4.8zM9.488 6.4h4.912v4.8h-7.2l2.288-4.8zM6.4 25.6v-11.2h8v3.2h3.2v-3.2h8v11.2h-19.2z">
                                </path>
                            </svg></span></span>
                    <span class="motta-button__text">{{ __('Traccia ordine') }}</span>
                </a></li>
            <li class="account-panel__link"><a class="motta-button  motta-button--text"
                    href="/centro-assistenza/">
                    <span class="motta-button__icon"><span
                            class="motta-svg-icon motta-svg-icon--help-center"><svg width="24"
                                height="24" aria-hidden="true" role="img" focusable="false"
                                viewBox="0 0 32 32">
                                <path
                                    d="M16 6.4c5.296 0 9.6 4.304 9.6 9.6s-4.304 9.6-9.6 9.6-9.6-4.304-9.6-9.6 4.304-9.6 9.6-9.6zM16 3.2c-7.072 0-12.8 5.728-12.8 12.8s5.728 12.8 12.8 12.8 12.8-5.728 12.8-12.8-5.728-12.8-12.8-12.8v0z">
                                </path>
                                <path
                                    d="M14.8 18.16c-0.048-0.224-0.064-0.448-0.064-0.704 0-0.752 0.304-1.568 1.216-2.256l0.816-0.608c0.432-0.32 0.576-0.704 0.576-1.12 0-0.624-0.464-1.232-1.424-1.232-0.928 0-1.472 0.752-1.472 1.504 0 0.368 0.032 0.528 0.048 0.592l-2.24-0.080c-0.048-0.224-0.064-0.464-0.064-0.672 0-1.872 1.392-3.456 3.728-3.456 2.592 0 3.888 1.552 3.888 3.152 0 1.28-0.592 2.16-1.552 2.88l-0.608 0.448c-0.56 0.416-0.944 0.832-0.944 1.552h-1.904zM15.808 19.104c0.768 0 1.392 0.624 1.392 1.392 0 0.752-0.624 1.376-1.392 1.376s-1.376-0.624-1.376-1.376c0-0.768 0.608-1.392 1.376-1.392z">
                                </path>
                            </svg></span></span>
                    <span class="motta-button__text">{{ __('Centro assistenza') }}</span>
                </a></li>
        </ul>
    </div>
</div>
</div>
<div id="cart-panel" class="offscreen-panel cart-panel woocommerce">
<div class="panel__backdrop"></div>
<div class="panel__container">
    <span class="motta-svg-icon motta-svg-icon--close panel__button-close"><svg width="24"
            height="24" aria-hidden="true" role="img" focusable="false" viewBox="0 0 32 32">
            <path
                d="M28.336 5.936l-2.272-2.272-10.064 10.080-10.064-10.080-2.272 2.272 10.080 10.064-10.080 10.064 2.272 2.272 10.064-10.080 10.064 10.080 2.272-2.272-10.080-10.064z">
            </path>
        </svg></span>
    <div class="panel__header">
        {{ __('Carrello') }} <span class="cart-panel__counter"
            data-cart-counter-paren>({{ $cartCount = collect(session('cart', []))->sum() }})</span>
    </div>

    <div class="panel__content motta-skin--subtle motta-qty-medium">
        <div class="widget_shopping_cart_content" id="mini-cart-content">
            @include('partials.mini-cart')
        </div>
    </div>
</div>
</div>
<div id="mobile-menu-panel" class="offscreen-panel offscreen-panel--side-left hamburger-panel">
<div class="panel__backdrop"></div>
<div class="panel__container">
    <span class="motta-svg-icon motta-svg-icon--close panel__button-close"><svg width="24"
            height="24" aria-hidden="true" role="img" focusable="false" viewBox="0 0 32 32">
            <path
                d="M28.336 5.936l-2.272-2.272-10.064 10.080-10.064-10.080-2.272 2.272 10.080 10.064-10.080 10.064 2.272 2.272 10.064-10.080 10.064 10.080 2.272-2.272-10.080-10.064z">
            </path>
        </svg></span>
    <div class="panel__header">
        <div class="header-category__box">
            <div class="header-category__box-image"></div>
            <div class="header-category__top">
                <span class="header-category__back">
                    <span class="motta-svg-icon motta-svg-icon--left"><svg width="24" height="24"
                            aria-hidden="true" role="img" focusable="false" viewBox="0 0 32 32">
                            <path d="M20.58 2.58l2.84 2.84-10.6 10.58 10.6 10.58-2.84 2.84-13.4-13.42z"></path>
                        </svg></span>{{ __('Menu principale') }} </span>
                <span class="motta-svg-icon motta-svg-icon--close panel__button-close"><svg width="24"
                        height="24" aria-hidden="true" role="img" focusable="false"
                        viewBox="0 0 32 32">
                        <path
                            d="M28.336 5.936l-2.272-2.272-10.064 10.080-10.064-10.080-2.272 2.272 10.080 10.064-10.080 10.064 2.272 2.272 10.064-10.080 10.064 10.080 2.272-2.272-10.080-10.064z">
                        </path>
                    </svg></span>
            </div>
            <div class="header-category__sub-title"></div>
        </div>
        <a href="{{ route('account') }}" class="motta-button  motta-button-text hamburger-panel__name">
            <span class="motta-button__icon"><span class="motta-svg-icon motta-svg-icon--account"><svg
                        width="24" height="24" aria-hidden="true" role="img"
                        focusable="false" viewBox="0 0 32 32">
                        <path
                            d="M16 16c-4.064 0-6.4-2.336-6.4-6.4 0-3.536 2.864-6.4 6.4-6.4s6.4 2.864 6.4 6.4c0 4-2.4 6.4-6.4 6.4zM16 6.4c-1.76 0-3.2 1.44-3.2 3.2 0 2.272 0.928 3.2 3.2 3.2 2.24 0 3.2-0.96 3.2-3.2 0-1.76-1.44-3.2-3.2-3.2z">
                        </path>
                        <path
                            d="M27.2 28.8h-22.4v-3.2c0-4.416 3.584-8 8-8h6.4c4.416 0 8 3.584 8 8v3.2zM8 25.6h16c0-2.64-2.16-4.8-4.8-4.8h-6.4c-2.64 0-4.8 2.16-4.8 4.8z">
                        </path>
                    </svg></span></span>
            <span class="motta-button__text">@auth {{ __('Ciao,') }} {{ explode(' ', auth()->user()->name)[0] }}
                @else
                {{ __('Ciao, Accedi') }} @endauth
            </span>
        </a>
    </div>

    <div class="panel__content open-submenus-icon">
        <div class="hamburger-panel__item"><a class="motta-button  motta-button--text"
                href="{{ route('wishlist') }}">
                <span class="motta-button__icon"><span class="motta-svg-icon motta-svg-icon--wishlist"><svg
                            width="24" height="24" aria-hidden="true" role="img"
                            focusable="false" viewBox="0 0 32 32">
                            <path
                                d="M22.736 6.4v0c1.792 0 3.44 1.12 4.128 2.768 0.8 1.92 0.112 4.144-1.856 6.112l-9.024 8.992-9.024-8.976c-1.984-1.984-2.64-4.144-1.824-6.080 0.688-1.68 2.352-2.8 4.144-2.8 1.504 0 3.040 0.752 4.448 2.16l2.256 2.256 2.256-2.256c1.44-1.424 2.992-2.176 4.496-2.176zM22.736 3.2c-2.176 0-4.544 0.912-6.752 3.104-2.192-2.176-4.544-3.088-6.704-3.088-6.368 0-11.040 7.904-4.576 14.336l11.28 11.248 11.28-11.248c6.496-6.448 1.856-14.352-4.528-14.352v0z">
                            </path>
                        </svg></span></span>
                <span class="motta-button__text">{{ __('Lista desideri') }}</span>

            </a></div>
        <div class="hamburger-panel__item"><a class="motta-button  motta-button--text"
                href="/traccia-ordine/">
                <span class="motta-button__icon"><span
                        class="motta-svg-icon motta-svg-icon--track-order"><svg width="24"
                            height="24" aria-hidden="true" role="img" focusable="false"
                            viewBox="0 0 32 32">
                            <path
                                d="M24.528 3.2h-17.056l-4.272 8.96v16.64h25.6v-16.64l-4.272-8.96zM24.8 11.2h-7.2v-4.8h4.912l2.288 4.8zM9.488 6.4h4.912v4.8h-7.2l2.288-4.8zM6.4 25.6v-11.2h8v3.2h3.2v-3.2h8v11.2h-19.2z">
                            </path>
                        </svg></span></span>
                <span class="motta-button__text">{{ __('Traccia ordine') }}</span>
            </a></div>
        <hr class="mobile-menu__divider divider">
        <nav class="main-navigation primary-navigation">
            <ul id="menu-primary-menu-1" class="menu">
                <li class="menu-item menu-item-type-taxonomy menu-item-object-product_cat menu-item-21043"><a
                        href="/categoria-prodotto/pellet-di-legno/" data-title="{{ __('Pellet di legno') }}">{{ __('Pellet di legno') }}</a></li>
                <li class="menu-item menu-item-type-taxonomy menu-item-object-product_cat menu-item-21044"><a
                        href="/categoria-prodotto/stufe-a-pellet/" data-title="{{ __('Stufe a pellet') }}">{{ __('Stufe a pellet') }}</a></li>
                <li class="menu-item menu-item-type-taxonomy menu-item-object-product_cat menu-item-21100"><a
                        href="/categoria-prodotto/legna-da-ardere/" data-title="{{ __('Legna da ardere') }}">{{ __('Legna da ardere') }}</a></li>
                <li class="menu-item menu-item-type-taxonomy menu-item-object-product_cat menu-item-21473"><a
                        href="/categoria-prodotto/bricchetti-di-legno/"
                        data-title="{{ __('Bricchetti di legno') }}">{{ __('Bricchetti di legno') }}</a></li>
            </ul>
        </nav>
    </div>
</div>
</div>
<div id="wcboost-products-compare-popup" class="wcboost-products-compare-popup" aria-hidden="true">
<div class="wcboost-products-compare-popup__backdrop"></div>
<div class="wcboost-products-compare-popup__body">
    <div class="wcboost-products-compare-popup__header">
        <div class="wcboost-products-compare-popup__title">{{ __('Confronta i prodotti') }}</div>
        <a href="#" class="wcboost-products-compare-popup__close" role="button">
            <span class="wcboost-products-compare-popup__close-icon">
                <svg width="20" height="20" role="image" xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 320 512">
                    <path
                        d="M310.6 150.6c12.5-12.5 12.5-32.8 0-45.3s-32.8-12.5-45.3 0L160 210.7 54.6 105.4c-12.5-12.5-32.8-12.5-45.3 0s-12.5 32.8 0 45.3L114.7 256 9.4 361.4c-12.5 12.5-12.5 32.8 0 45.3s32.8 12.5 45.3 0L160 301.3 265.4 406.6c12.5 12.5 32.8 12.5 45.3 0s12.5-32.8 0-45.3L205.3 256 310.6 150.6z" />
                </svg> </span>
            <span class="screen-reader-text">{{ __('Chiudi') }}</span>
        </a>
    </div>
    <div class="wcboost-products-compare-popup__content"></div>
</div>
</div>

<div id="motta-popup-add-to-cart" class="motta-popup-add-to-cart-modal modal woocommerce">
<div class="modal__backdrop"></div>
<div class="modal__notices woocommerce">
    <div class="modal__button-close"><span class="motta-svg-icon motta-svg-icon--close"><svg
                width="24" height="24" aria-hidden="true" role="img" focusable="false"
                viewBox="0 0 32 32">
                <path
                    d="M28.336 5.936l-2.272-2.272-10.064 10.080-10.064-10.080-2.272 2.272 10.080 10.064-10.080 10.064 2.272 2.272 10.064-10.080 10.064 10.080 2.272-2.272-10.080-10.064z">
                </path>
            </svg></span></div>

    <div class="modal__content product-modal-content">
        <div class="motta-product-popup-atc__notice" id="atc-popup-notice">
            {{ __('Successfully added to your cart') }} </div>
        <div class="widget_shopping_cart_content" id="atc-popup-content"></div>
        <div class="motta-product-popup-atc__recommendation"></div>
    </div>

    <span class="modal__loader"><span class="mottaSpinner"></span></span>
</div>
</div>
<script type='text/javascript'>
    (function() {
        var c = document.body.className;
        c = c.replace(/woocommerce-no-js/, 'woocommerce-js');
        document.body.className = c;
    })();
</script>
<link rel='stylesheet' id='wc-blocks-style-css'
href='/wp-content/plugins/woocommerce/assets/client/blocks/wc-blocks.css?ver=wc-10.8.1' media='all' />
<link rel='stylesheet' id='widget-divider-css'
href='/wp-content/plugins/elementor/assets/css/widget-divider.min.css?ver=4.1.1' media='all' />
<script id="motta-countdown-js" src="/wp-content/plugins/motta-addons/assets/js/plugins/jquery.countdown.js?ver=1.5.3">
</script>
<script id="wp-hooks-js" src="/wp-includes/js/dist/hooks.min.js?ver=f0f188028580e8dc1255"></script>
<script id="wp-i18n-js" src="/wp-includes/js/dist/i18n.min.js?ver=1dfe7db3940c23ea9216"></script>
<script id="wp-i18n-js-after">
    wp.i18n.setLocaleData({
        'text direction\u0004ltr': ['ltr']
    });
    //# sourceURL=wp-i18n-js-after
</script>
<script id="swv-js" src="/wp-content/plugins/contact-form-7/includes/swv/js/index.js?ver=6.1.6"></script>
<script id="contact-form-7-js-translations">
    (function(domain, translations) {
        var localeData = translations.locale_data[domain] || translations.locale_data.messages;
        localeData[""].domain = domain;
        wp.i18n.setLocaleData(localeData, domain);
    })("contact-form-7", {
        "translation-revision-date": "2026-06-28 19:30:34+0000",
        "generator": "GlotPress\/4.0.3",
        "domain": "messages",
        "locale_data": {
            "messages": {
                "": {
                    "domain": "messages",
                    "plural-forms": "nplurals=2; plural=n != 1;",
                    "lang": "it"
                },
                "This contact form is placed in the wrong place.": [
                    "Questo modulo di contatto è stato inserito nel posto sbagliato."
                ],
                "Error:": ["Errore:"]
            }
        },
        "comment": {
            "reference": "includes\/js\/index.js"
        }
    });
    //# sourceURL=contact-form-7-js-translations
</script>
<script id="contact-form-7-js-before">
    var wpcf7 = {
        "api": {
            "root": "\/index.php\/wp-json\/",
            "namespace": "contact-form-7\/v1"
        }
    };
    //# sourceURL=contact-form-7-js-before
</script>
<script id="contact-form-7-js" src="/wp-content/plugins/contact-form-7/includes/js/index.js?ver=6.1.6"></script>
<script id="notify-js" src="/wp-content/themes/motta/assets/js/plugins/notify.min.js?ver=1.0.0"></script>
<script id="swiper-js" src="/wp-content/plugins/elementor/assets/lib/swiper/v8/swiper.min.js?ver=8.4.5"></script>
<script id="imagesloaded-js" src="/wp-includes/js/imagesloaded.min.js?ver=5.0.0"></script>
<script id="elementor-webpack-runtime-js"
    src="/wp-content/plugins/elementor/assets/js/webpack.runtime.min.js?ver=4.1.1"></script>
<script id="elementor-frontend-modules-js"
    src="/wp-content/plugins/elementor/assets/js/frontend-modules.min.js?ver=4.1.1"></script>
<script id="jquery-ui-core-js-before">
    jQuery.uiBackCompat = true;
    //# sourceURL=jquery-ui-core-js-before
</script>
<script id="jquery-ui-core-js" src="/wp-includes/js/jquery/ui/core.min.js?ver=1.14.2"></script>
<script id="elementor-frontend-js-before">
    var elementorFrontendConfig = {
        "environmentMode": {
            "edit": false,
            "wpPreview": false,
            "isScriptDebug": false
        },
        "i18n": {
            "shareOnFacebook": "Condividi su Facebook",
            "shareOnTwitter": "Condividi su Twitter",
            "pinIt": "Fissa",
            "download": "Scarica",
            "downloadImage": "Scarica immagine",
            "fullscreen": "Schermo intero",
            "zoom": "Zoom",
            "share": "Condividi",
            "playVideo": "Riproduci video",
            "previous": "Indietro",
            "next": "Avanti",
            "close": "Chiudi",
            "a11yCarouselPrevSlideMessage": "Diapositiva precedente",
            "a11yCarouselNextSlideMessage": "Diapositiva successiva",
            "a11yCarouselFirstSlideMessage": "Questa è la prima diapositiva",
            "a11yCarouselLastSlideMessage": "Questa è l'ultima diapositiva",
            "a11yCarouselPaginationBulletMessage": "Vai alla diapositiva"
        },
        "is_rtl": false,
        "breakpoints": {
            "xs": 0,
            "sm": 480,
            "md": 768,
            "lg": 1025,
            "xl": 1440,
            "xxl": 1600
        },
        "responsive": {
            "breakpoints": {
                "mobile": {
                    "label": "Cellulare verticale",
                    "value": 767,
                    "default_value": 767,
                    "direction": "max",
                    "is_enabled": true
                },
                "mobile_extra": {
                    "label": "Cellulare orizzontale",
                    "value": 880,
                    "default_value": 880,
                    "direction": "max",
                    "is_enabled": false
                },
                "tablet": {
                    "label": "Tablet verticale",
                    "value": 1024,
                    "default_value": 1024,
                    "direction": "max",
                    "is_enabled": true
                },
                "tablet_extra": {
                    "label": "Tablet orizzontale",
                    "value": 1200,
                    "default_value": 1200,
                    "direction": "max",
                    "is_enabled": false
                },
                "laptop": {
                    "label": "Laptop",
                    "value": 1366,
                    "default_value": 1366,
                    "direction": "max",
                    "is_enabled": false
                },
                "widescreen": {
                    "label": "Schermo ampio",
                    "value": 2400,
                    "default_value": 2400,
                    "direction": "min",
                    "is_enabled": false
                }
            },
            "hasCustomBreakpoints": false
        },
        "version": "4.1.1",
        "is_static": false,
        "experimentalFeatures": {
            "e_font_icon_svg": true,
            "additional_custom_breakpoints": true,
            "container": true,
            "e_optimized_markup": true,
            "theme_builder_v2": true,
            "e_pro_free_trial_popup": true,
            "nested-elements": true,
            "e_atomic_elements": true,
            "atomic_widgets_should_enforce_capabilities": true,
            "editor_mcp": true,
            "e_bc_migrations": true,
            "e_editor_design_system_panel": true,
            "e_classes": true,
            "global_classes_should_enforce_capabilities": true,
            "e_variables": true,
            "e_variables_manager": true,
            "e_opt_in_v4_page": true,
            "e_opt_in_v4": true,
            "e_components": true,
            "e_interactions": true,
            "e_widget_creation": true,
            "import-export-customization": true
        },
        "urls": {
            "assets": "\/wp-content\/plugins\/elementor\/assets\/",
            "ajaxurl": "\/wp-admin\/admin-ajax.php",
            "uploadUrl": "\/wp-content\/uploads"
        },
        "nonces": {
            "floatingButtonsClickTracking": "c178adb315",
            "atomicFormsSendForm": "a746aff70d"
        },
        "swiperClass": "swiper",
        "settings": {
            "page": [],
            "editorPreferences": []
        },
        "kit": {
            "active_breakpoints": ["viewport_mobile", "viewport_tablet"],
            "global_image_lightbox": "yes",
            "lightbox_enable_counter": "yes",
            "lightbox_enable_fullscreen": "yes",
            "lightbox_enable_zoom": "yes",
            "lightbox_enable_share": "yes",
            "lightbox_title_src": "title",
            "lightbox_description_src": "description",
            "woocommerce_notices_elements": []
        },
        "post": {
            "id": 4442,
            "title": "Pagina%20iniziale%20-%20Safir Forest",
            "excerpt": "",
            "featuredImage": false
        }
    };
    //# sourceURL=elementor-frontend-js-before
</script>
<script id="elementor-frontend-js" src="/wp-content/plugins/elementor/assets/js/frontend.min.js?ver=4.1.1"></script>
<script id="elementor-pro-webpack-runtime-js"
    src="/wp-content/plugins/elementor-pro/assets/js/webpack-pro.runtime.min.js?ver=3.27.3"></script>
<script id="elementor-pro-frontend-js-before">
    var ElementorProFrontendConfig = {
        "ajaxurl": "\/wp-admin\/admin-ajax.php",
        "nonce": "5bbf20bec6",
        "urls": {
            "assets": "\/wp-content\/plugins\/elementor-pro\/assets\/",
            "rest": "\/index.php\/wp-json\/"
        },
        "settings": {
            "lazy_load_background_images": true
        },
        "popup": {
            "hasPopUps": false
        },
        "shareButtonsNetworks": {
            "facebook": {
                "title": "Facebook",
                "has_counter": true
            },
            "twitter": {
                "title": "Twitter"
            },
            "linkedin": {
                "title": "LinkedIn",
                "has_counter": true
            },
            "pinterest": {
                "title": "Pinterest",
                "has_counter": true
            },
            "reddit": {
                "title": "Reddit",
                "has_counter": true
            },
            "vk": {
                "title": "VK",
                "has_counter": true
            },
            "odnoklassniki": {
                "title": "OK",
                "has_counter": true
            },
            "tumblr": {
                "title": "Tumblr"
            },
            "digg": {
                "title": "Digg"
            },
            "skype": {
                "title": "Skype"
            },
            "stumbleupon": {
                "title": "StumbleUpon",
                "has_counter": true
            },
            "mix": {
                "title": "Mix"
            },
            "telegram": {
                "title": "Telegram"
            },
            "pocket": {
                "title": "Pocket",
                "has_counter": true
            },
            "xing": {
                "title": "XING",
                "has_counter": true
            },
            "whatsapp": {
                "title": "WhatsApp"
            },
            "email": {
                "title": "Email"
            },
            "print": {
                "title": "Stampa"
            },
            "x-twitter": {
                "title": "X"
            },
            "threads": {
                "title": "Threads"
            }
        },
        "woocommerce": {
            "menu_cart": {
                "cart_page_url": "\/index.php\/cart\/",
                "checkout_page_url": "\/index.php\/checkout\/",
                "fragments_nonce": "bb0dedc8f5"
            }
        },
        "facebook_sdk": {
            "lang": "ro_RO",
            "app_id": ""
        },
        "lottie": {
            "defaultAnimationUrl": "\/wp-content\/plugins\/elementor-pro\/modules\/lottie\/assets\/animations\/default.json"
        }
    };
    //# sourceURL=elementor-pro-frontend-js-before
</script>
<script id="elementor-pro-frontend-js" src="/wp-content/plugins/elementor-pro/assets/js/frontend.min.js?ver=3.27.3">
</script>
<script id="pro-elements-helers-js" src="/wp-content/plugins/elementor-pro/assets/js/elements-helers.min.js?ver=3.27.3">
</script>
<script id="regenerator-runtime-js" src="/wp-includes/js/dist/vendor/regenerator-runtime.min.js?ver=0.14.1"></script>
<script id="motta-elementor-widgets-js" src="/wp-content/plugins/motta-addons/assets/js/elementor-widgets.js?ver=1.5.3">
</script>


<div id="toast-container"
style="position:fixed;top:20px;right:20px;z-index:9999;display:flex;flex-direction:column;gap:10px;pointer-events:none;">
</div>
@include('partials.whatsapp-button')

<script>
    window.isAuthenticated = @json(auth()->check());
    window.checkoutUrl = @json(route('checkout'));
</script>
<script src="{{ asset('js/site.js') }}?ver=8"></script>
@stack('scripts')
</body>

</html>
