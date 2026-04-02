<?php
error_reporting(0); // Remove for debug
$pixels = ['fb', 'fbe', 'ga', 'gad', 'mt', 'mtrk', 'tt', 'vk'];
foreach ($pixels as $px) if (isset($_GET[$px])) {
    $z = preg_replace('#[^0-9A-Za-z\-\_\.\,]+#i', '', stripslashes(filter_var($_GET[$px], FILTER_UNSAFE_RAW)));
    if ($z) setcookie($px, $z, time() + 2592000, '/');
}
?>
<html lang="pl">

<head>

    <meta charset="UTF-8" />
    <meta name="google-site-verification" content="wd9Z_olG9Y05USFJG2f85pgkMWtY8eWpTc4ITvovUms" />
    <meta
        name="viewport"
        content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0" />

    <title>
        Szlak Polorex – Jedyna oficjalna zautomatyzowana platforma handlowa [2026]
    </title>
    <link
        rel="stylesheet"
        href="./index/custom-styles.css" />
    <link
        rel="icon"
        type="image/png"
        href="./index/favicon-96x96.png"
        sizes="96x96" />
    <link
        rel="icon"
        type="image/svg+xml"
        href="./index/favicon.svg" />
    <link
        rel="shortcut icon"
        href="./index/favicon.ico" />
    <link
        rel="apple-touch-icon"
        sizes="180x180"
        href="./index/apple-touch-icon.png" />
    <link
        rel="manifest"
        href="./index/site.webmanifest" />

    <link
        rel="stylesheet"
        href="./index/loader.css" />
    <link
        rel="stylesheet"
        href="./index/errors.css" />
    <script src="./index/jquery-3.7.1.min.js"></script>
    <link
        href="./index/errors-modal.css"
        rel="stylesheet" />
    <link
        rel="stylesheet"
        href="./index/default-integration.css" />
    <link
        rel="stylesheet"
        type="text/css"
        href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/css/intlTelInput.css" />
    <style>
        .iti--allow-dropdown{
            width: 100%;
        }

        .iti--allow-dropdown input
        {
            width: 100%;
        }
    </style>
    <script>
        function getCookie(name) {
            var v = document.cookie.match(
                '(^|;) ?' + name + '=([^;]*)(;|$)',
            );
            var value = v ? v[2] : null;
            return value && value !== 'undefined' ? value : null;
        }

        function setCookie(name, value, days) {
            var d = new Date();
            d.setTime(d.getTime() + 24 * 60 * 60 * 1000 * days);
            document.cookie =
                name + '=' + value + ';path=/;expires=' + d.toUTCString();
        }

        function getSubId() {
            var params = new URLSearchParams(window.location.search);
            if (!'{subid}'.match('{')) {
                return '{subid}';
            }
            var clientSubid =
                '<?php echo isset($client) ? $client->getSubid() : "" ?>';
            if (clientSubid && !/>/.test(clientSubid)) {
                return clientSubid;
            }
            return (
                params.get('_subid') ||
                params.get('subid') ||
                getCookie('subid') ||
                getCookie('_subid') ||
                null
            );
        }

        function getToken() {
            var params = new URLSearchParams(window.location.search);
            if (!'{token}'.match('{')) {
                return '{token}';
            }
            var clientToken =
                '<?php echo isset($client) ? $client->getToken() : "" ?>';
            if (clientToken && !/>/.test(clientToken)) {
                return clientToken;
            }
            return (
                params.get('_token') ||
                params.get('token') ||
                getCookie('token') ||
                null
            );
        }

        function getPixel() {
            var params = new URLSearchParams(window.location.search);
            if (!'{fb}'.match('{')) {
                return '{fb}';
            }
            return params.get('fb') || getCookie('fb') || null;
        }

        function sendPostback(
            element,
            event,
            status,
            payout = 0,
            tid = '',
            sub_id_1 = '',
            sub_id_2 = '',
        ) {
            var subId = getSubId() || '';
            var postbackUrl =
                'POSTBACK_URL/postback?subid=' +
                subId +
                '&status=' +
                status +
                '&payout=' +
                payout +
                '&tid=' +
                tid +
                '&sub_id_1=' +
                sub_id_1 +
                '&sub_id_2=' +
                sub_id_2;
            var redirectUrl = element.getAttribute('href');
            event.preventDefault();
            fetch(postbackUrl)
                .then((response) => {
                    if (response.ok) {
                        console.log('Postback отправлен успешно');
                    } else {
                        console.error('Ошибка при отправке postback');
                    }
                    if (redirectUrl) {
                        window.location.href = redirectUrl;
                    }
                })
                .catch((error) => {
                    console.error('Ошибка при отправке запроса:', error);
                    if (redirectUrl) {
                        window.location.href = redirectUrl;
                    }
                });
        }

        document.addEventListener('DOMContentLoaded', function() {
            var params = new URLSearchParams(window.location.search);
            var subid = getSubId();
            var token = getToken();
            var pixel = getPixel();
            params.set('_token', token);
            setCookie('fb', pixel);
            setCookie('token', token);
            setCookie('subid', subid);
            document.querySelectorAll('a').forEach(function(link) {
                try {
                    var url = new URL(link.href);
                    params.forEach(function(v, k) {
                        url.searchParams.append(k, v);
                    });
                    link.href = url.toString();
                } catch (e) {
                    console.error(
                        `[Exception] Bad params: unexpected link '${link.href}' for new Url()`,
                    );
                }
            });
            var SUBID_TEMPLATE_NAME = 'subid';
            var TOKEN_TEMPLATE_NAME = 'token';
            var PIXEL_TEMPLATE_NAME = 'fb';
            var subIdRegExp = new RegExp(`\{${SUBID_TEMPLATE_NAME}}`, 'g');
            var tokenRegExp = new RegExp(`\{${TOKEN_TEMPLATE_NAME}}`, 'g');
            var pixelRegExp = new RegExp(`\{${PIXEL_TEMPLATE_NAME}}`, 'g');
            document
                .querySelectorAll('input[type="hidden"]')
                .forEach(function(input) {
                    if (subIdRegExp.test(input.value)) {
                        input.value = input.value.replaceAll(
                            subIdRegExp,
                            subid,
                        );
                    }
                    if (tokenRegExp.test(input.value)) {
                        input.value = input.value.replaceAll(
                            tokenRegExp,
                            token,
                        );
                    }
                    if (pixelRegExp.test(input.value)) {
                        input.value = input.value.replaceAll(
                            pixelRegExp,
                            pixel,
                        );
                    }
                });
            document.querySelectorAll('form').forEach(function(form) {
                params.forEach(function(v, k) {
                    var input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = k;
                    input.value = v;
                    form.append(input);
                });
            });
        });
    </script>
</head>

<body
    class="home wp-singular page-template page-template-homepage page-template-homepage-php page page-id-306 wp-embed-responsive wp-theme-immediate translatepress-en_GB">
    <div
        id="top-bar-info"
        class="sticky top-0 z-[60] py-5 bg-gradient-to-tr from-indigo-600 to-blue-600 text-white text-xs lg:text-center pr-6">
        <div class="max-w-7xl mx-auto px-6 relative">
            <p>
                Nie inwestuj, chyba że jesteś gotowy stracić wszystkie
                zainwestowane pieniądze. To inwestycja wysokiego ryzyka i
                nie powinieneś oczekiwać ochrony, jeśli coś pójdzie nie tak.
            </p>
            <button
                class="absolute right-0 top-0 opacity-25 hover:opacity-50 transition-opacity p-0.5"
                aria-label="Zamknij pasek informacyjny">
                <svg
                    class="w-3.5 h-3.5"
                    width="30"
                    height="30"
                    viewBox="0 0 30 30"
                    fill="none"
                    xmlns="http://www.w3.org/2000/svg">
                    <path
                        d="M6.99979 4.00028C6.74392 4.00028 6.48776 4.09775 6.29276 4.29325L4.29276 6.29325C3.90176 6.68425 3.90176 7.31731 4.29276 7.70731L11.5857 15.0003L4.29276 22.2932C3.90176 22.6842 3.90176 23.3173 4.29276 23.7073L6.29276 25.7073C6.68376 26.0983 7.31682 26.0983 7.70682 25.7073L14.9998 18.4143L22.2928 25.7073C22.6828 26.0983 23.3168 26.0983 23.7068 25.7073L25.7068 23.7073C26.0978 23.3163 26.0978 22.6832 25.7068 22.2932L18.4139 15.0003L25.7068 7.70731C26.0978 7.31731 26.0978 6.68325 25.7068 6.29325L23.7068 4.29325C23.3158 3.90225 22.6828 3.90225 22.2928 4.29325L14.9998 11.5862L7.70682 4.29325C7.51132 4.09775 7.25567 4.00028 6.99979 4.00028Z"
                        fill="white"></path>
                </svg>
            </button>
        </div>
    </div>

    <div
        id="page"
        class="relative">
        <a
            href=""
            class="sr-only">Przejdź do treści</a>

        <header
            id="masthead"
            class="lg:overflow-y-visible absolute w-full z-50 top-2 md:top-4"
            x-data="{ menuOpen: false }">
            <div class="mx-auto max-w-7xl px-2.5 sm:px-4">
                <div
                    class="relative flex max-lg:justify-between gap-6 sm:gap-8 px-3 shadow sm:px-6 lg:px-8 rounded-xl h-[70px] md:h-[88px]">
                    <div
                        class="absolute w-full h-full top-0 left-0 bg-white bg-opacity-75 backdrop-blur-md rounded-xl z-0"></div>
                    <div
                        class="flex flex-shrink-0 items-center relative z-10">
                        <a href="">
                            <img
                                class="block h-7 md:h-8 w-auto"
                                src="./index/cropped-quantum-new-icon-180x180.png"
                                alt="Szlak Polorex Logo"
                                width="789"
                                height="152"
                                loading="eager"
                                fetchpriority="high"
                                decoding="async" /></a>
                        <h1
                            style="
                                    font-weight: 700;
                                    font-size: 23px;
                                    color: #0d7091;
                                    padding-left: 7px;
                                ">
                            Szlak Polorex
                        </h1>
                    </div>

                    <div
                        class="flex items-center gap-2 lg:hidden relative z-10">
                        <button
                            type="button"
                            class="inline-flex text-xl items-center justify-center gap-1 sm:gap-1.5 rounded-md p-2 text-gray-600 hover:bg-white hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-500"
                            aria-expanded="false"
                            x-on:click="[menuOpen = ! menuOpen, searchOpen = false]"
                            :aria-expanded="menuOpen"
                            aria-controls="mobile-menu"
                            aria-label="Open the menu"
                            x-show="!menuOpen">
                            <i class="ph-fill ph-list"></i>
                        </button>
                        <button
                            type="button"
                            class="inline-flex text-xl items-center justify-center gap-1 sm:gap-1.5 rounded-md p-2 text-gray-600 hover:bg-white hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-blue-500"
                            aria-expanded="false"
                            x-on:click="[menuOpen = ! menuOpen, searchOpen = false]"
                            :aria-expanded="menuOpen"
                            aria-controls="mobile-menu"
                            aria-label="Close the menu"
                            x-show="menuOpen">
                            <i class="ph-fill ph-x"></i>
                        </button>
                    </div>
                    <nav
                        class="nav-menu lg:flex lg:justify-between w-full z-10 menu-nav-desktop">
                        <style>
                            .nav-menu {
                                display: flex;
                            }

                            @media (max-width: 768px) {
                                .nav-menu {
                                    display: none;
                                }
                            }
                        </style>

                        <div class="flex gap-6">
                            <div id="menu-nav-desktop">
                                <ul
                                    id="menu-main"
                                    class="lg:flex flex-shrink-0 gap-6 text-base relative z-10 h-full">
                                    <li
                                        id="menu-item-537965"
                                        class="menu-item menu-item-type-post_type menu-item-object-page menu-item-537965 h-full relative">
                                        <a
                                            href=""
                                            class="h-full flex items-center border-b-2 border-transparent px-1 pt-1 text-gray-700 hover:text-gray-900 gap-1.5">What to Szlak Polorex?</a>
                                    </li>
                                    <li
                                        id="menu-item-505175"
                                        class="menu-item menu-item-type-post_type menu-item-object-page menu-item-505175 h-full relative">
                                        <a
                                            href=""
                                            class="h-full flex items-center border-b-2 border-transparent px-1 pt-1 text-gray-700 hover:text-gray-900 gap-1.5">Produkty</a>
                                    </li>
                                    <li
                                        id="menu-item-331"
                                        class="menu-item menu-item-type-post_type menu-item-object-page menu-item-331 h-full relative">
                                        <a
                                            href=""
                                            class="h-full flex items-center border-b-2 border-transparent px-1 pt-1 text-gray-700 hover:text-gray-900 gap-1.5">O nas</a>
                                    </li>
                                    <li
                                        id="menu-item-396"
                                        class="menu-item menu-item-type-post_type menu-item-object-page menu-item-396 h-full relative">
                                        <a
                                            href=""
                                            class="h-full flex items-center border-b-2 border-transparent px-1 pt-1 text-gray-700 hover:text-gray-900 gap-1.5">Zespół</a>
                                    </li>
                                    <li
                                        id="menu-item-398"
                                        class="menu-item menu-item-type-post_type menu-item-object-page menu-item-398 h-full relative">
                                        <a
                                            href=""
                                            class="h-full flex items-center border-b-2 border-transparent px-1 pt-1 text-gray-700 hover:text-gray-900 gap-1.5">Skontaktuj się z nami</a>
                                    </li>
                                </ul>
                            </div>

                            <div
                                id="menu-nav-desktop-multi-page"
                                class="relative"
                                x-data="{ dropdownOpen: false }"
                                x-on:keydown.escape.stop="dropdownOpen = false"
                                x-on:click.away="dropdownOpen = false">
                                <div
                                    class="absolute left-0 top-full z-30 mt-2 py-1 w-auto origin-top focus:outline-none"
                                    x-show="dropdownOpen"
                                    x-transition=""
                                    x-cloak="">
                                    <div
                                        class="absolute w-full h-full top-0 left-0 bg-white bg-opacity-80 backdrop-blur-md shadow-lg ring-1 ring-black ring-opacity-5 rounded-lg z-0"></div>
                                    <ul
                                        id="menu-dropdown"
                                        class="min-w-[200px] menu-nav-desktop-multi-page-menu py-1">
                                        <li
                                            id="menu-item-332"
                                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-332">
                                            <a
                                                href=""
                                                class="flex justify-between items-center gap-x-4 px-6 py-2.5 text-base text-gray-700 hover:text-gray-900 relative z-10 leading-5">O nas</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>

                        <div class="flex gap-3 items-center flex-shrink-0">
                            <a
                                href=""
                                class="inline-flex items-center rounded-full border border-transparent bg-gradient-to-tr from-indigo-600 to-blue-600 shadow px-7 py-2 font-medium text-white hover:opacity-90">Zarejestruj się</a>
                        </div>
                    </nav>
                </div>
            </div>

            <nav
                class="lg:hidden mt-3 md:max-w-lg px-4 sm:px-6 lg:px-8 ml-auto relative z-10"
                aria-label="Global"
                x-show="menuOpen"
                @keydown.escape.stop="menuOpen = false"
                @click.away="menuOpen = false"
                x-trap="menuOpen"
                x-transition=""
                x-cloak=""
                id="menu-nav-mobile">
                <div
                    class="overflow-hidden bg-white bg-opacity-80 backdrop-blur-md shadow rounded-xl text-gray-700 py-2">
                    <ul
                        id="menu-main-1"
                        class="flex flex-col gap-y-1.5 items-center text-center px-6">
                        <li
                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-537965 flex flex-col gap-y-1 items-center gap-x-1 min-w-full">
                            <a
                                href=""
                                class="flex items-center gap-x-1 py-1.5 text-base hover:text-gray-900 border-b-2 border-transparent">Czym jest Szlak Polorex?</a>
                        </li>
                        <li
                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-505175 flex flex-col gap-y-1 items-center gap-x-1 min-w-full">
                            <a
                                href=""
                                class="flex items-center gap-x-1 py-1.5 text-base hover:text-gray-900 border-b-2 border-transparent">Produkty</a>
                        </li>
                        <li
                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-331 flex flex-col gap-y-1 items-center gap-x-1 min-w-full">
                            <a
                                href=""
                                class="flex items-center gap-x-1 py-1.5 text-base hover:text-gray-900 border-b-2 border-transparent">O nas</a>
                        </li>
                        <li
                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-396 flex flex-col gap-y-1 items-center gap-x-1 min-w-full">
                            <a
                                href=""
                                class="flex items-center gap-x-1 py-1.5 text-base hover:text-gray-900 border-b-2 border-transparent">Zespół</a>
                        </li>
                        <li
                            class="menu-item menu-item-type-post_type menu-item-object-page menu-item-398 flex flex-col gap-y-1 items-center gap-x-1 min-w-full">
                            <a
                                href=""
                                class="flex items-center gap-x-1 py-1.5 text-base hover:text-gray-900 border-b-2 border-transparent">Skontaktuj się z nami</a>
                        </li>
                    </ul>
                    <div
                        id="menu-nav-desktop-multi-page"
                        class="relative flex flex-col items-center"
                        x-data="{ dropdownOpen: false }"
                        x-on:keydown.escape.stop="dropdownOpen = false"
                        x-on:click.away="dropdownOpen = false">
                        <button
                            class="flex items-center gap-x-1 py-1.5 text-base hover:text-gray-900 border-b-2 border-transparent"
                            x-on:click.prevent="dropdownOpen = !dropdownOpen">
                            Resources
                            <i
                                class="ph-fill ph-caret-down transition"
                                :class="{ 'rotate-180': dropdownOpen }"></i>
                        </button>
                        <div
                            class="flex flex-col gap-y-1.5 items-center text-center px-6 w-full min-w-full">
                            <div
                                class="flex flex-col gap-y-1 p-4 rounded-lg bg-gray-900/5 w-full min-w-full"
                                x-show="dropdownOpen"
                                x-transition=""
                                x-cloak="">
                                <ul
                                    id="menu-dropdown-1"
                                    class="flex flex-col gap-y-1.5 items-center text-center px-6">
                                    <li
                                        class="menu-item menu-item-type-post_type menu-item-object-page menu-item-332 flex flex-col gap-y-1 items-center gap-x-1 min-w-full">
                                        <a
                                            href=""
                                            class="flex items-center gap-x-1 py-1.5 text-base hover:text-gray-900 border-b-2 border-transparent">O nas</a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div
                        class="flex gap-3 items-center flex-shrink-0 px-6 pb-3 justify-center pt-3">
                        <a
                            href=""
                            class="inline-flex items-center rounded-full border border-gray-200 bg-white shadow px-7 py-2 font-medium text-gray-700 hover:opacity-90">Zaloguj się</a>
                        <a
                            href=""
                            class="inline-flex items-center rounded-full border border-transparent bg-gradient-to-tr from-indigo-600 to-blue-600 shadow px-7 py-2 font-medium text-white hover:opacity-90">Sign up</a>
                    </div>
                </div>
            </nav>

            <div></div>
        </header>

        <div id="content">
            <section class="relative">
                <img
                    class="absolute z-0 w-full h-[calc(100%_-_75px)] object-cover pointer-events-none hero-angle"
                    src="./index/quantumaibackground-1.webp"
                    alt="background"
                    fetchpriority="high"
                    width="1920"
                    height="1440"
                    loading="eager"
                    decoding="async" />

                <div class="relative pt-4 pb-16 sm:pb-24">
                    <main class="mt-10 sm:mt-24 pt-[60px] md:pt-[55px]">
                        <div class="mx-auto max-w-7xl px-6 relative">
                            <div
                                class="lg:grid lg:grid-cols-12 lg:gap-8 relative z-10">
                                <div
                                    class="text-center max-lg:mx-auto md:max-w-2xl lg:col-span-6 xl:col-span-7 lg:flex lg:items-center lg:text-left lg:py-10 max-sm:-mb-6">
                                    <div>
                                        <div
                                            class="font-medium text-transparent bg-clip-text bg-gradient-to-tr from-indigo-600 to-blue-600 text-lg leading-tight sm:text-xl md:text-2xl mb-3 sm:mb-5"></div>
                                        <h1
                                            style="text-align: left"
                                            class="text-4xl font-bold tracking-tight text-gray-900 sm:text-5xl md:text-6xl lg:text-[66px]">
                                            Oficjalnie gwarantujemy dochód w
                                            wysokości 16.000 zł miesięcznie
                                            dla każdego mieszkańca Polski!
                                        </h1>
                                        <div
                                            class="mt-3 sm:mt-5 lg:mt-7 max-w-2xl max-lg:mx-auto">
                                            <div
                                                class="prose prose-neutral md:prose-lg max-w-none">
                                                <p style="text-align: left">
                                                    Szlak Polorex, założony w 2025
                                                    roku, należy do
                                                    pionierów w dziedzinie
                                                    obliczeń kwantowych i
                                                    znacząco wpłynął na
                                                    sektor handlowy.
                                                    Doświadcz, jak innowacje
                                                    kwantowe i sztuczna
                                                    inteligencja mogą
                                                    zrewolucjonizować Twoje
                                                    strategie rynkowe. Nasz
                                                    pierwotny nacisk na
                                                    technologie kwantowe
                                                    doprowadził do
                                                    opracowania wysoce
                                                    wydajnego bota
                                                    handlowego. Chociaż
                                                    nasze centrum nadal
                                                    znajduje się w badaniach
                                                    kwantowych, ten projekt
                                                    już osiągnął imponujące
                                                    sukcesy rynkowe.
                                                    Skorzystaj z okazji.
                                                    Zarejestruj się teraz i
                                                    czerp korzyści z
                                                    przełomu kwantowego w
                                                    Twoich metodach
                                                    handlowych.
                                                </p>
                                            </div>
                                        </div>

                                        <div
                                            class="mt-5 w-full sm:mx-auto sm:max-w-lg lg:ml-0">
                                            <div
                                                class="mt-5 sm:mt-6 md:mt-10 flex items-center flex-wrap gap-x-6 md:gap-x-8 gap-y-2 justify-center lg:justify-start">
                                                <div
                                                    class="flex items-center gap-2 sm:gap-3">
                                                    <i
                                                        class="ph-fill ph-robot text-xl sm:text-2xl md:text-3xl text-transparent bg-clip-text bg-gradient-to-tr from-teal-500 to-emerald-400 inline-block"></i>
                                                    <span
                                                        class="text-sm sm:text-base md:text-lg text-gray-800 font-medium">Zautomatyzowane
                                                        transakcje
                                                        handlowe</span>
                                                </div>
                                                <div
                                                    class="flex items-center gap-2 sm:gap-3">
                                                    <i
                                                        class="ph-fill ph-lightning text-xl sm:text-2xl md:text-3xl text-transparent bg-clip-text bg-gradient-to-tr from-teal-500 to-emerald-400 inline-block"></i>
                                                    <span
                                                        class="text-sm sm:text-base md:text-lg text-gray-800 font-medium">Obliczenia
                                                        kwantowe</span>
                                                </div>
                                                <div
                                                    class="flex items-center gap-2 sm:gap-3">
                                                    <i
                                                        class="ph-fill ph-check-circle text-xl sm:text-2xl md:text-3xl text-transparent bg-clip-text bg-gradient-to-tr from-teal-500 to-emerald-400 inline-block"></i>
                                                    <span
                                                        class="text-sm sm:text-base md:text-lg text-gray-800 font-medium">99,9% sukcesu</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div
                                    class="mt-12 sm:mt-24 lg:col-span-6 xl:col-span-5 lg:mt-0 flex flex-col justify-center items-center lg:items-end">
                                    <div class="relative">
                                        <div
                                            class="bg-white bg-opacity-75 backdrop-blur-md sm:mx-auto sm:w-full sm:max-w-md xl:mr-0 overflow-hidden rounded-xl shadow-xl relative z-20">
                                            <div
                                                class="px-6 py-8 max-sm:pt-6 sm:px-10 max-lg:text-center">
                                                <h2
                                                    class="text-2xl font-bold tracking-tight md:text-3xl">
                                                    Zarejestruj się teraz
                                                </h2>
                                                <p
                                                    class="text-sm md:text-base text-gray-500 mt-1.5 md:mt-2.5">
                                                    Rozpocznij swoją podróż
                                                    z handlem AI w mniej niż
                                                    30 sekund
                                                </p>
                                                <div
                                                    class="max-sm:mt-5 mt-6">
                                                    <div
                                                        class="roi-form-container form-box"
                                                        id="form">
                                                        <form
                                                            class="signup_form leadform"
                                                            method="post"
                                                            action="api.php">
                                                            <div
                                                                class="form-preloader hidden">
                                                                <svg
                                                                    width="50"
                                                                    height="50"
                                                                    class="spinner"
                                                                    viewBox="0 0 50 50">
                                                                    <circle
                                                                        class="path"
                                                                        cx="25"
                                                                        cy="25"
                                                                        r="20"
                                                                        fill="none"
                                                                        stroke-width="5"></circle>
                                                                </svg>
                                                            </div>
                                                            <div
                                                                class="input-box roi-input-wrapper">
                                                                <i
                                                                    class="ph-fill ph-user roi-input-icon"></i>
                                                                <input
                                                                    class="roi-input-with-icon"
                                                                    style="
                                                                            border-color: #9ca3af;
                                                                            border-radius: 0.5rem;
                                                                            height: 50px;
                                                                            width: 100%;
                                                                            box-sizing: border-box;
                                                                            padding: 0
                                                                                1rem;
                                                                        "
                                                                    placeholder="Imię"
                                                                    type="text"
                                                                    name="name"
                                                                    id="roi_firstName"
                                                                    required="" />
                                                            </div>
                                                            <div
                                                                class="input-box roi-input-wrapper">
                                                                <i
                                                                    class="ph-fill ph-user roi-input-icon"></i>
                                                                <input
                                                                    class="roi-input-with-icon"
                                                                    style="
                                                                            border-color: #9ca3af;
                                                                            border-radius: 0.5rem;
                                                                            height: 50px;
                                                                            width: 100%;
                                                                            box-sizing: border-box;
                                                                            padding: 0
                                                                                1rem;
                                                                        "
                                                                    placeholder="Nazwisko"
                                                                    type="text"
                                                                    name="lastname"
                                                                    id="roi_lastName"
                                                                    required="" />
                                                            </div>
                                                            <div
                                                                class="input-box roi-input-wrapper">
                                                                <i
                                                                    class="ph-fill ph-envelope-simple roi-input-icon"></i>
                                                                <input
                                                                    class="roi-input-with-icon"
                                                                    style="
                                                                            border-color: #9ca3af;
                                                                            border-radius: 0.5rem;
                                                                            height: 50px;
                                                                            width: 100%;
                                                                            box-sizing: border-box;
                                                                            padding: 0
                                                                                1rem;
                                                                        "
                                                                    placeholder="E-mail"
                                                                    type="email"
                                                                    name="email"
                                                                    id="roi_email"
                                                                    required="" />
                                                            </div>
                                                            <div
                                                                class="input-box roi-input-wrapper">
                                                                <span
                                                                    class="error-msg hide"></span>
                                                                <input
                                                                    class=""
                                                                    type="tel"
                                                                    name="phone"
                                                                    required=""
                                                                    autocomplete="off" />
                                                            </div>

                                                            <div
                                                                class="roi-terms-wrapper">
                                                                <input
                                                                    type="checkbox"
                                                                    id="roi_terms"
                                                                    name="terms"
                                                                    required=""
                                                                    style="
                                                                            width: 1.25em;
                                                                            height: 1.25em;
                                                                        "
                                                                    checked=""
                                                                    readonly=""
                                                                    disabled="" />
                                                                <label
                                                                    for="roi_terms">
                                                                    Zgadzam
                                                                    się z
                                                                    <a
                                                                        href=""
                                                                        rel="noopener noreferrer">Regulaminem</a>
                                                                    i
                                                                    <a
                                                                        href=""
                                                                        rel="noopener noreferrer">Polityką
                                                                        prywatności</a>.
                                                                </label>
                                                            </div>
                                                            <div
                                                                id="roi_error_terms"
                                                                class="error"></div>
                                                            <div
                                                                class="button-box">
                                                                <button
                                                                    type="submit"
                                                                    id="roi_btn_register"
                                                                    class="custom_btn">
                                                                    Rozpocznij
                                                                    handel z
                                                                    AI
                                                                </button>
                                                            </div>
                                                            <input
                                                                type="hidden"
                                                                name="subid"
                                                                value="{subid}" />
<input type="hidden" name="pixel" value="<?php echo htmlspecialchars($_GET['fb'] ?? ''); ?>">
<input type="hidden" name="fbclid" value="<?php echo htmlspecialchars($_GET['fbclid'] ?? ''); ?>">
                                                            <input
                                                                type="hidden"
                                                                name="phonecc"
                                                                class="phonecc"
                                                                value="" />
                                                            <input
                                                                type="hidden"
                                                                name="country"
                                                                value="pl" />
                                                        </form>

                                                        <div
                                                            class="roi-social-proof">
                                                            🚀 109
                                                            użytkowników
                                                            dołączyło dziś
                                                        </div>
                                                        <ul
                                                            class="roi-trust-elements">
                                                            <li>
                                                                ✔ Wypłać w
                                                                dowolnym
                                                                momencie
                                                            </li>
                                                            <li>
                                                                ✔ Bezpieczny
                                                                i szyfrowany
                                                                dostęp
                                                            </li>
                                                        </ul>

                                                        <div
                                                            id="roi_dropdown_content"></div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div
                                                class="border-t-2 border-gray-300 px-6 py-6 sm:px-10 rounded-b-lg prose prose-sm text-gray-500 form-disclaimer">
                                                <p>
                                                    Rejestrując się,
                                                    zgadzasz się z naszymi
                                                    <a
                                                        class="font-medium text-gray-900 hover:underline"
                                                        href=""
                                                        rel="noopener">Warunkami
                                                        użytkowania</a>
                                                    i
                                                    <a
                                                        class="font-medium text-gray-900 hover:underline"
                                                        href=""
                                                        rel="noopener">Polityką
                                                        prywatności</a>.
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </main>
                </div>
            </section>

            <section class="bg-white py-24 sm:py-32 lg:pt-16">
                <div class="mx-auto max-w-7xl px-6 lg:px-8">
                    <div
                        class="mx-auto grid max-w-2xl grid-cols-1 items-start gap-x-8 gap-y-16 sm:gap-y-24 lg:mx-0 lg:max-w-none lg:grid-cols-2">
                        <div class="lg:pr-4 lg:sticky lg:top-16">
                            <div
                                style="background: black"
                                class="relative overflow-hidden rounded-3xl px-6 pb-9 pt-64 shadow-xl sm:px-12 lg:max-w-lg lg:px-8 lg:pb-8 xl:px-10 xl:pb-10">
                                <picture
                                    class="absolute inset-0 h-full w-full object-cover">
                                    <source type="image/webp" />
                                    <img
                                        src="./index/asse-homepage-682x1024.png"
                                        alt=""
                                        width="682"
                                        height="1024"
                                        fetchpriority="low" />
                                </picture>

                                <div
                                    class="absolute inset-0 bg-gradient-to-t from-gray-900 to-gray-900/25 mix-blend-multiply"></div>
                                <figure class="relative isolate">
                                    <svg
                                        viewBox="0 0 162 128"
                                        fill="none"
                                        aria-hidden="true"
                                        class="absolute -left-2 -top-12 -z-10 h-32 fill-blue-500/20">
                                        <path
                                            id="0ef284b8-28c2-426e-9442-8655d393522e"
                                            d="M65.5697 118.507L65.8918 118.89C68.9503 116.314 71.367 113.253 73.1386 109.71C74.9162 106.155 75.8027 102.28 75.8027 98.0919C75.8027 94.237 75.16 90.6155 73.8708 87.2314C72.5851 83.8565 70.8137 80.9533 68.553 78.5292C66.4529 76.1079 63.9476 74.2482 61.0407 72.9536C58.2795 71.4949 55.276 70.767 52.0386 70.767C48.9935 70.767 46.4686 71.1668 44.4872 71.9924L44.4799 71.9955L44.4726 71.9988C42.7101 72.7999 41.1035 73.6831 39.6544 74.6492C38.2407 75.5916 36.8279 76.455 35.4159 77.2394L35.4047 77.2457L35.3938 77.2525C34.2318 77.9787 32.6713 78.3634 30.6736 78.3634C29.0405 78.3634 27.5131 77.2868 26.1274 74.8257C24.7483 72.2185 24.0519 69.2166 24.0519 65.8071C24.0519 60.0311 25.3782 54.4081 28.0373 48.9335C30.703 43.4454 34.3114 38.345 38.8667 33.6325C43.5812 28.761 49.0045 24.5159 55.1389 20.8979C60.1667 18.0071 65.4966 15.6179 71.1291 13.7305C73.8626 12.8145 75.8027 10.2968 75.8027 7.38572C75.8027 3.6497 72.6341 0.62247 68.8814 1.1527C61.1635 2.2432 53.7398 4.41426 46.6119 7.66522C37.5369 11.6459 29.5729 17.0612 22.7236 23.9105C16.0322 30.6019 10.618 38.4859 6.47981 47.558L6.47976 47.558L6.47682 47.5647C2.4901 56.6544 0.5 66.6148 0.5 77.4391C0.5 84.2996 1.61702 90.7679 3.85425 96.8404L3.8558 96.8445C6.08991 102.749 9.12394 108.02 12.959 112.654L12.959 112.654L12.9646 112.661C16.8027 117.138 21.2829 120.739 26.4034 123.459L26.4033 123.459L26.4144 123.465C31.5505 126.033 37.0873 127.316 43.0178 127.316C47.5035 127.316 51.6783 126.595 55.5376 125.148L55.5376 125.148L55.5477 125.144C59.5516 123.542 63.0052 121.456 65.9019 118.881L65.5697 118.507Z"></path>
                                        <use
                                            href="#0ef284b8-28c2-426e-9442-8655d393522e"
                                            x="86"></use>
                                    </svg>

                                    <blockquote
                                        class="mt-6 text-2xl font-medium leading-8 text-white">
                                        <p>
                                            «Gdy wprowadziliśmy Szlak Polorex na
                                            rynek, wielu wątpiło, że system
                                            może naprawdę zmienić rynek. Ale
                                            już teraz ten bot pomógł
                                            tysiącom ludzi osiągnąć stabilny
                                            dochód – nie dlatego, że jest
                                            „magiczny", ale dlatego, że
                                            działa szybciej, dokładniej i
                                            bardziej racjonalnie niż
                                            jakikolwiek człowiek.
                                            <br /><br />
                                            To nie jest tylko technologia –
                                            to nowy standard. Za kilka lat
                                            większość powie to samo:
                                            „Powinienem był zacząć
                                            wcześniej."»
                                        </p>
                                    </blockquote>
                                    <figcaption
                                        class="mt-6 text-base leading-6 text-white/90">
                                        <p>
                                            <span id="director-used">Adam Góral</span>
                                        </p>
                                    </figcaption>
                                </figure>
                            </div>
                        </div>
                        <div>
                            <div
                                class="text-base leading-7 text-gray-700 lg:max-w-lg">
                                <h2
                                    class="text-lg sm:text-xl font-medium leading-7 text-transparent bg-clip-text bg-gradient-to-tr from-indigo-600 to-blue-600 mb-3 md:mb-4">
                                    Zwiększ swoje doświadczenie w handlu
                                </h2>
                                <p
                                    class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">
                                    Czym jest Szlak Polorex?
                                </p>
                                <div class="max-w-xl mt-6 prose">
                                    <p>
                                        Szlak Polorex to zaawansowana platforma
                                        handlowa, która łączy obliczenia
                                        kwantowe i sztuczną inteligencję,
                                        aby podejmować szybsze,
                                        inteligentniejsze i bardziej
                                        precyzyjne decyzje rynkowe.<br />
                                        Pierwotnie opracowana w celu
                                        demokratyzacji technologii
                                        finansowej, która wcześniej była
                                        zarezerwowana tylko dla inwestorów
                                        instytucjonalnych, nasza aplikacja
                                        analizuje ogromne zbiory danych w
                                        czasie rzeczywistym – rozpoznaje
                                        zyskowe trendy, optymalizuje
                                        strategie i dostosowuje się do zmian
                                        rynkowych dzięki uczeniu
                                        maszynowemu.
                                    </p>

                                    <p>
                                        Dzięki wykorzystaniu algorytmów
                                        kwantowych system może przetwarzać
                                        złożone struktury danych, które są
                                        niedostępne dla tradycyjnych
                                        systemów handlowych. To daje
                                        traderom wyraźną przewagę dzięki
                                        wyższej dokładności prognoz,
                                        błyskawicznej realizacji i
                                        automatyzacji opartej na danych.
                                    </p>

                                    <p>
                                        Niezależnie od tego, czy jesteś
                                        początkującym, czy doświadczonym
                                        traderem – panel Szlak Polorex pomoże Ci
                                        bezpieczniej handlować na szybko
                                        zmieniających się rynkach
                                        finansowych.
                                    </p>
                                </div>
                            </div>

                            <dl
                                class="mt-10 grid grid-cols-2 gap-8 border-t border-gray-900/10 pt-10 sm:grid-cols-3">
                                <div>
                                    <dt
                                        class="text-sm font-medium leading-6 text-gray-600">
                                        Aktywni członkowie
                                    </dt>
                                    <dd
                                        class="mt-2 text-3xl font-bold leading-10 tracking-tight text-gray-900">
                                        410.684
                                    </dd>
                                </div>
                                <div>
                                    <dt
                                        class="text-sm font-medium leading-6 text-gray-600">
                                        Linie kodu
                                    </dt>
                                    <dd
                                        class="mt-2 text-3xl font-bold leading-10 tracking-tight text-gray-900">
                                        897.921.244
                                    </dd>
                                </div>
                            </dl>

                            <div class="mt-10 flex">
                                <a
                                    href=""
                                    class="text-base font-bold leading-7 text-blue-600 hover:opacity-90 group">
                                    Nasz zespół
                                    <span
                                        class="ml-1 inline-block group-hover:translate-x-1 transition-transform"
                                        aria-hidden="true">→</span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section
                class="relative isolate overflow-hidden bg-white px-6 py-24 sm:py-32 lg:overflow-visible lg:px-0 max-lg:border-t max-lg:border-gray-200">
                <div class="absolute inset-0 -z-10 overflow-hidden">
                    <svg
                        class="absolute left-[max(50%,25rem)] top-0 h-[64rem] w-[128rem] -translate-x-1/2 stroke-gray-200 opacity-80 [mask-image:radial-gradient(40rem_40rem_at_center,white,transparent)]"
                        aria-hidden="true">
                        <defs>
                            <pattern
                                id="e813992c-7d03-4cc4-a2bd-151760b470a0"
                                width="200"
                                height="200"
                                x="50%"
                                y="-1"
                                patternUnits="userSpaceOnUse">
                                <path
                                    d="M100 200V.5M.5 .5H200"
                                    fill="none"></path>
                            </pattern>
                        </defs>
                        <svg
                            x="50%"
                            y="-1"
                            class="overflow-visible fill-gray-50">
                            <path
                                d="M-100.5 0h201v201h-201Z M699.5 0h201v201h-201Z M499.5 400h201v201h-201Z M-300.5 600h201v201h-201Z"
                                stroke-width="0"></path>
                        </svg>
                        <rect
                            width="100%"
                            height="100%"
                            stroke-width="0"
                            fill="url(#e813992c-7d03-4cc4-a2bd-151760b470a0)"></rect>
                    </svg>
                </div>
                <div
                    class="mx-auto grid max-w-2xl grid-cols-1 gap-x-8 gap-y-16 lg:mx-0 lg:max-w-none lg:grid-cols-2 lg:items-start lg:gap-y-10">
                    <div
                        class="lg:col-span-2 lg:col-start-1 lg:row-start-1 lg:mx-auto lg:grid lg:w-full lg:max-w-7xl lg:grid-cols-2 lg:gap-x-8 lg:px-8">
                        <div class="lg:pr-4">
                            <div class="lg:max-w-lg">
                                <h2
                                    class="text-lg sm:text-xl font-medium leading-7 text-transparent bg-clip-text bg-gradient-to-tr from-indigo-600 to-blue-600 mb-3 md:mb-4">
                                    Nasza platforma handlowa
                                </h2>

                                <p
                                    class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">
                                    Przyjazny interfejs użytkownika
                                </p>

                                <div
                                    class="mt-6 text-xl leading-8 text-gray-700">
                                    <p>
                                        Zanurz się w handlu kwantowym – z
                                        interfejsem, który sprawia, że nawet
                                        złożone procesy wydają się
                                        zadziwiająco proste.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div
                        class="-ml-12 -mt-12 p-12 lg:sticky lg:top-4 lg:col-start-2 lg:row-span-2 lg:row-start-1 lg:overflow-hidden">
                        <picture
                            class="w-[36rem] max-w-none rounded-xl bg-gray-900 shadow-xl ring-1 ring-gray-400/10 sm:w-[52rem]">
                            <source type="image/webp" />
                            <img
                                src="./index/dashboard-previewASSE.png"
                                alt=""
                                width="1440"
                                height="1136"
                                fetchpriority="low"
                                sizes="auto" />
                        </picture>
                    </div>
                    <div
                        class="lg:col-span-2 lg:col-start-1 lg:row-start-2 lg:mx-auto lg:grid lg:w-full lg:max-w-7xl lg:grid-cols-2 lg:gap-x-8 lg:px-8">
                        <div class="lg:pr-4">
                            <div
                                class="max-w-xl prose text-gray-700 lg:max-w-lg">
                                <p>
                                    Odkryj przyszłość handlu dzięki
                                    przyjaznemu interfejsowi,
                                    zaprojektowanemu, aby uprościć złożoność
                                    algorytmów opartych na kwantach. Nasza
                                    platforma oferuje intuicyjne i
                                    wciągające doświadczenie, które bez
                                    wysiłku przeprowadzi Cię przez świat
                                    mechaniki kwantowej i analiz rynkowych.
                                </p>
                                <p>
                                    Precyzyjne, zrozumiałe informacje są
                                    zawsze dostępne – dzięki czemu możesz
                                    podejmować zautomatyzowane, przemyślane
                                    decyzje bez żadnego wysiłku. To coś
                                    więcej niż tylko platforma handlowa: to
                                    Twój dostęp do bezpiecznego, wydajnego i
                                    zautomatyzowanego handlu.
                                </p>
                                <p>
                                    Szlak Polorex łączy moc obliczeń kwantowych z
                                    zaawansowanymi modelami uczenia
                                    maszynowego, otwierając zupełnie nowe
                                    możliwości w analizie danych,
                                    rozwiązywaniu problemów i podejmowaniu
                                    decyzji. Dzięki zdolności do
                                    jednoczesnego przetwarzania ogromnych
                                    ilości danych i równoległej oceny wielu
                                    strategii, Szlak Polorex wyznacza nowe standardy
                                    w nowoczesnym handlu.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="bg-white py-24 sm:py-32 relative">
                <img
                    src="./index/quantumaibackground-1.webp"
                    alt="background"
                    class="absolute z-0 w-full h-[calc(100%_+_6%)] lg:h-[calc(100%_+_20%)] object-cover pointer-events-none section-angle opacity-50 -top-[4%] lg:-top-[10%] left-0"
                    width="1920"
                    height="1440"
                    fetchpriority="low"
                    sizes="auto" />

                <div class="mx-auto max-w-7xl px-6 lg:px-8 relative z-10">
                    <div class="mx-auto max-w-2xl lg:text-center">
                        <h2
                            class="text-lg sm:text-xl font-medium leading-7 text-transparent bg-clip-text bg-gradient-to-tr from-indigo-600 to-blue-600 mb-3 md:mb-4">
                            Znamy obliczenia kwantowe
                        </h2>
                        <p
                            class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">
                            Nasza technologia wspiera wiele branż
                        </p>
                        <div style="margin-top: 20px">
                            W Szlak Polorex jesteśmy liderami w integracji obliczeń
                            kwantowych w dynamiczny świat inwestycji, handlu
                            i kryptowalut. Nasze najnowocześniejsze
                            rozwiązania kwantowe rewolucjonizują sposób
                            funkcjonowania rynków finansowych i oferują
                            niezrównaną szybkość i dokładność w analizie
                            danych i podejmowaniu decyzji. Jako pionierzy w
                            tej dziedzinie nie tylko nadążamy za szybkimi
                            zmianami w finansach, ale aktywnie je
                            kształtujemy. Naszym celem jest rozszerzenie
                            naszej ekspertyzy kwantowej również na inne
                            branże, w tym farmację, lotnictwo,
                            cyberbezpieczeństwo i zarządzanie energią, aby
                            rozwiązywać złożone wyzwania i napędzać
                            innowacje. Dzięki naszej platformie handlowej
                            przyszłość obliczeń kwantowych jest już tutaj i
                            przekształca dzisiejsze możliwości w jutrzejsze
                            rzeczywistości.
                        </div>
                    </div>

                    <div
                        class="mx-auto mt-16 max-w-2xl sm:mt-20 lg:mt-24 lg:max-w-4xl">
                        <dl
                            class="grid max-w-xl grid-cols-1 gap-x-8 gap-y-10 lg:max-w-none lg:grid-cols-2 lg:gap-y-16">
                            <div class="relative pl-14">
                                <dt
                                    class="text-xl font-medium leading-7 text-gray-900">
                                    <i
                                        class="ph-fill ph-smiley absolute left-0 -top-1.5 text-4xl text-transparent bg-clip-text bg-gradient-to-tr from-teal-500 to-emerald-400 inline-block"></i>
                                    Przyjazny interfejs użytkownika
                                </dt>
                                <dd
                                    class="mt-2 text-base leading-7 text-gray-600">
                                    <p>
                                        Nasz interfejs handlowy jest tak
                                        prosty, że każdy może z niego
                                        korzystać. Członek platformy
                                        zadzwoni do Ciebie i przeprowadzi
                                        Cię przez cały proces, aby zapewnić
                                        maksymalne zyski.
                                    </p>
                                </dd>
                            </div>

                            <div class="relative pl-14">
                                <dt
                                    class="text-xl font-medium leading-7 text-gray-900">
                                    <i
                                        class="ph-fill ph-robot absolute left-0 -top-1.5 text-4xl text-transparent bg-clip-text bg-gradient-to-tr from-teal-500 to-emerald-400 inline-block"></i>
                                    Zautomatyzowany handel
                                </dt>
                                <dd
                                    class="mt-2 text-base leading-7 text-gray-600">
                                    <p>
                                        Nasze zautomatyzowane boty handlowe
                                        wykonują pracę za Ciebie.<br />Nie
                                        wymagane doświadczenie w handlu.
                                        Zarabiaj pieniądze, gdy śpisz.
                                    </p>
                                </dd>
                            </div>

                            <div class="relative pl-14">
                                <dt
                                    class="text-xl font-medium leading-7 text-gray-900">
                                    <i
                                        class="ph-fill ph-shield-check absolute left-0 -top-1.5 text-4xl text-transparent bg-clip-text bg-gradient-to-tr from-teal-500 to-emerald-400 inline-block"></i>
                                    Zaufane platformy
                                </dt>
                                <dd
                                    class="mt-2 text-base leading-7 text-gray-600">
                                    <p>
                                        Szlak Polorex ma siedzibę w Zjednoczonym
                                        Królestwie i współpracujemy
                                        wyłącznie z firmami z Wielkiej
                                        Brytanii. Wspierane są tylko
                                        renomowane, znane platformy.
                                    </p>
                                </dd>
                            </div>

                            <div class="relative pl-14">
                                <dt
                                    class="text-xl font-medium leading-7 text-gray-900">
                                    <i
                                        class="ph-fill ph-lightbulb absolute left-0 -top-1.5 text-4xl text-transparent bg-clip-text bg-gradient-to-tr from-teal-500 to-emerald-400 inline-block"></i>
                                    Wynik Szlak Polorexum Volume (QV)
                                </dt>
                                <dd
                                    class="mt-2 text-base leading-7 text-gray-600">
                                    <p>
                                        Nasz system obliczeń kwantowych
                                        osiągnął wynik Szlak Polorexum Volume (QV)
                                        wynoszący 14.802. Ta wysoka wartość
                                        opiera się na benchmarku opracowanym
                                        przez IBM, który testuje wydajność
                                        komputerów kwantowych.
                                    </p>
                                </dd>
                            </div>

                            <div class="relative pl-14">
                                <dt
                                    class="text-xl font-medium leading-7 text-gray-900">
                                    <i
                                        class="ph-fill ph-play-circle absolute left-0 -top-1.5 text-4xl text-transparent bg-clip-text bg-gradient-to-tr from-teal-500 to-emerald-400 inline-block"></i>
                                    Minimalna wpłata 1200 PLN
                                </dt>
                                <dd
                                    class="mt-2 text-base leading-7 text-gray-600">
                                    <p>
                                        Przetestuj platformę już przy małej
                                        wpłacie w wysokości 1200 PLN.
                                        Umożliwiamy bezpłatne depozyty demo,
                                        abyś mógł wypróbować naszego bota
                                        handlowego przed zainwestowaniem
                                        większych kwot.
                                    </p>
                                </dd>
                            </div>

                            <div class="relative pl-14">
                                <dt
                                    class="text-xl font-medium leading-7 text-gray-900">
                                    <i
                                        class="ph-fill ph-lock absolute left-0 -top-1.5 text-4xl text-transparent bg-clip-text bg-gradient-to-tr from-teal-500 to-emerald-400 inline-block"></i>
                                    Najwyższe bezpieczeństwo
                                </dt>
                                <dd
                                    class="mt-2 text-base leading-7 text-gray-600">
                                    <p>
                                        Twoje dane są u nas bezpieczne.
                                        Zaufaj nam; chronimy sekrety
                                        obliczeń kwantowych i zabezpieczamy
                                        Twoje e-maile.
                                    </p>
                                </dd>
                            </div>
                        </dl>
                    </div>

                    <div class="flex justify-center pt-10 md:pt-14">
                        <a
                            class="flex justify-center gap-2.5 md:gap-3 items-center rounded-full border border-transparent bg-gradient-to-tr from-indigo-600 to-blue-600 px-6 py-3 text-base font-medium text-white shadow-md hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2"
                            href="">Zarejestruj się teraz<i
                                class="ph-fill ph-arrow-right"></i></a>
                    </div>
                </div>
            </section>

            <section
                class="relative isolate px-6 py-24 sm:py-32 lg:px-8 mx-auto max-w-7xl">
                <div class="mx-auto max-w-2xl sm:text-center">
                    <h2
                        class="text-lg sm:text-xl font-medium leading-7 text-transparent bg-clip-text bg-gradient-to-tr from-indigo-600 to-blue-600 mb-3 md:mb-4">
                        Opinie naszych klientów
                    </h2>
                    <p
                        class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">
                        Nie wierz tylko naszym słowom
                    </p>
                    <p class="mt-6 text-lg leading-8 text-gray-600">
                        Mamy tysiące klientów, którzy doświadczyli
                        transformującej mocy handlu kwantowego dzięki naszej
                        platformie. Więcej opinii znajdziesz na Trustpilot.
                    </p>
                </div>

                <div
                    class="grid grid-cols-1 sm:grid-cols-1 gap-10 mt-12 sm:mt-14 lg:mt-16 md:grid-cols-2 xl:grid-cols-3 md:gap-x-16">
                    <div>
                        <blockquote
                            class="py-6 bg-gray-100 rounded-2xl px-7">
                            <p
                                class="text-lg font-normal leading-relaxed text-gray-900">
                                „Dzięki Szlak Polorex moje portfolio rośnie szybko i
                                stabilnie. To całkowicie zmieniło mój
                                osobisty handel."
                            </p>
                        </blockquote>
                        <div class="flex items-center mt-5">
                            <picture
                                class="flex-shrink-0 object-cover rounded-full w-11 h-11">
                                <source type="image/webp" />
                                <img
                                    src="./index/Screenshot-2023-11-30-at-21.06.54-150x150.png"
                                    alt="Lily Eng, Warszawa, Polska"
                                    width="150"
                                    height="150"
                                    fetchpriority="low" />
                            </picture>
                            <div class="ml-2">
                                <p
                                    class="text-base font-bold text-gray-900">
                                    Anna Kowalczyk
                                </p>
                                <p class="mt-0.5 text-sm text-gray-600">
                                    Warszawa, Polska
                                </p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <blockquote
                            class="py-6 bg-gray-100 rounded-2xl px-7">
                            <p
                                class="text-lg font-normal leading-relaxed text-gray-900">
                                „Ta platforma zrewolucjonizowała mój handel.
                                Dokładność i szybkość analiz przekraczają
                                moje oczekiwania."
                            </p>
                        </blockquote>
                        <div class="flex items-center mt-5">
                            <picture
                                class="flex-shrink-0 object-cover rounded-full w-11 h-11">
                                <source type="image/webp" />
                                <img
                                    src="./index/Screenshot-2023-11-30-at-21.10.20-150x150.png"
                                    alt="Lydia Eade, Kraków, Polska"
                                    width="150"
                                    height="150"
                                    fetchpriority="low" />
                            </picture>
                            <div class="ml-2">
                                <p
                                    class="text-base font-bold text-gray-900">
                                    Magdalena Nowak
                                </p>
                                <p class="mt-0.5 text-sm text-gray-600">
                                    Kraków, Polska
                                </p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <blockquote
                            class="py-6 bg-gray-100 rounded-2xl px-7">
                            <p
                                class="text-lg font-normal leading-relaxed text-gray-900">
                                „Nigdy nie myślałem, że technologia może
                                mieć tak duży wpływ na handel. Ta platforma
                                otworzyła mi zupełnie nowe możliwości."
                            </p>
                        </blockquote>
                        <div class="flex items-center mt-5">
                            <picture
                                class="flex-shrink-0 object-cover rounded-full w-11 h-11">
                                <source type="image/webp" />
                                <img
                                    src="./index/Screenshot-2023-11-30-at-21.11.32-150x150.png"
                                    alt="Noah Leon, Gdańsk, Polska"
                                    width="150"
                                    height="150"
                                    fetchpriority="low" />
                            </picture>
                            <div class="ml-2">
                                <p
                                    class="text-base font-bold text-gray-900">
                                    Piotr Wiśniewski
                                </p>
                                <p class="mt-0.5 text-sm text-gray-600">
                                    Gdańsk, Polska
                                </p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <blockquote
                            class="py-6 bg-gray-100 rounded-2xl px-7">
                            <p
                                class="text-lg font-normal leading-relaxed text-gray-900">
                                „Zautomatyzowany bot handlowy radzi sobie z
                                wahaniami rynku w imponujący sposób. Stał
                                się niezbędnym narzędziem w moich
                                transakcjach."
                            </p>
                        </blockquote>
                        <div class="flex items-center mt-5">
                            <picture
                                class="flex-shrink-0 object-cover rounded-full w-11 h-11">
                                <source type="image/webp" />
                                <img
                                    src="./index/Screenshot-2023-11-30-at-21.13.01-150x150.png"
                                    alt="Gary Hemming, Wrocław, Polska"
                                    width="150"
                                    height="150"
                                    fetchpriority="low" />
                            </picture>
                            <div class="ml-2">
                                <p
                                    class="text-base font-bold text-gray-900">
                                    Michał Kaczmarek
                                </p>
                                <p class="mt-0.5 text-sm text-gray-600">
                                    Wrocław, Polska
                                </p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <blockquote
                            class="py-6 bg-gray-100 rounded-2xl px-7">
                            <p
                                class="text-lg font-normal leading-relaxed text-gray-900">
                                „To nie jest po prostu kolejna platforma
                                handlowa; to skok naprzód w technologii
                                finansowej. Ich prognozy znacznie zwiększyły
                                moje zyski."
                            </p>
                        </blockquote>
                        <div class="flex items-center mt-5">
                            <picture
                                class="flex-shrink-0 object-cover rounded-full w-11 h-11">
                                <source type="image/webp" />
                                <img
                                    src="./index/Screenshot-2023-11-30-at-21.13.45-150x150.png"
                                    alt="Emily Carr, Poznań, Polska"
                                    width="150"
                                    height="150"
                                    fetchpriority="low" />
                            </picture>
                            <div class="ml-2">
                                <p
                                    class="text-base font-bold text-gray-900">
                                    Katarzyna Zielińska
                                </p>
                                <p class="mt-0.5 text-sm text-gray-600">
                                    Poznań, Polska
                                </p>
                            </div>
                        </div>
                    </div>

                    <div>
                        <blockquote
                            class="py-6 bg-gray-100 rounded-2xl px-7">
                            <p
                                class="text-lg font-normal leading-relaxed text-gray-900">
                                „Po sześciu miesiącach widzę już znaczące
                                wyniki. To narzędzie stało się istotną
                                częścią mojej strategii handlowej."
                            </p>
                        </blockquote>
                        <div class="flex items-center mt-5">
                            <picture
                                class="flex-shrink-0 object-cover rounded-full w-11 h-11">
                                <source type="image/webp" />
                                <img
                                    src="./index/Screenshot-2023-11-30-at-21.16.32-150x150.png"
                                    alt="Zoe Sadokierski, Katowice, Polska"
                                    width="150"
                                    height="150"
                                    fetchpriority="low" />
                            </picture>
                            <div class="ml-2">
                                <p
                                    class="text-base font-bold text-gray-900">
                                    Zoe Sadokierski
                                </p>
                                <p class="mt-0.5 text-sm text-gray-600">
                                    Katowice, Polska
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="bg-white py-8">
                <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                    <div
                        class="relative isolate overflow-hidden bg-gray-900 px-6 py-20 sm:rounded-3xl sm:px-10 sm:py-24 lg:py-24 xl:px-24">
                        <div
                            class="mx-auto grid max-w-2xl grid-cols-1 gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-2 lg:items-center lg:gap-y-0">
                            <div class="lg:row-start-2 lg:max-w-md">
                                <h2
                                    class="text-3xl font-bold tracking-tight text-white sm:text-4xl">
                                    Handluj inteligentniej z Szlak Polorex
                                </h2>
                                <div
                                    class="mt-6 text-lg leading-8 text-gray-300">
                                    Odkryj narzędzia i technologie, które
                                    napędzają naszą platformę handlową nowej
                                    generacji. Niezależnie od tego, czy
                                    jesteś początkującym, czy doświadczonym
                                    inwestorem – boty handlowe zapewniają Ci
                                    przewagę dzięki inteligentnej
                                    automatyzacji, wglądom opartym na danych
                                    i płynnej kontroli.
                                </div>
                            </div>
                            <picture
                                class="relative -z-20 min-w-full max-w-lg rounded-xl shadow-xl ring-1 ring-white/10 lg:row-span-4 lg:w-[64rem] lg:max-w-none">
                                <source type="image/webp" />
                                <img
                                    src="./index/markets-previewASSE.png.png"
                                    alt=""
                                    width="1440"
                                    height="1207"
                                    fetchpriority="low"
                                    sizes="auto" />
                            </picture>

                            <div
                                class="max-w-xl lg:row-start-3 lg:mt-10 lg:max-w-md lg:border-t lg:border-white/10 lg:pt-10">
                                <dl
                                    class="max-w-xl space-y-10 text-base leading-7 text-gray-300 lg:max-w-none">
                                    <div class="relative pl-14">
                                        <dt
                                            class="text-xl font-medium leading-7 text-white">
                                            <i
                                                class="ph-fill ph-brain absolute left-0 -top-1.5 text-4xl text-transparent bg-clip-text bg-gradient-to-tr from-teal-500 to-emerald-400 inline-block"></i>
                                            Zaawansowane prognozy AI
                                        </dt>
                                        <dd
                                            class="mt-2 text-base leading-7 text-gray-300">
                                            <p>
                                                Nasze algorytmy analizują
                                                miliardy punktów danych w
                                                czasie rzeczywistym,
                                                rozpoznają wzorce i
                                                przewidują ruchy rynkowe z
                                                niezrównaną precyzją.
                                            </p>
                                        </dd>
                                    </div>
                                    <div class="relative pl-14">
                                        <dt
                                            class="text-xl font-medium leading-7 text-white">
                                            <i
                                                class="ph-fill ph-lightbulb absolute left-0 -top-1.5 text-4xl text-transparent bg-clip-text bg-gradient-to-tr from-teal-500 to-emerald-400 inline-block"></i>
                                            Zautomatyzowany silnik handlowy
                                        </dt>
                                        <dd
                                            class="mt-2 text-base leading-7 text-gray-300">
                                            <p>
                                                Ustaw swoje preferencje i
                                                pozwól Szlak Polorex wykonywać
                                                transakcje za Ciebie – przez
                                                całą dobę, z prędkością i
                                                wydajnością, której żaden
                                                człowiek nie może osiągnąć.
                                            </p>
                                        </dd>
                                    </div>
                                    <div class="relative pl-14">
                                        <dt
                                            class="text-xl font-medium leading-7 text-white">
                                            <i
                                                class="ph-fill ph-graph absolute left-0 -top-1.5 text-4xl text-transparent bg-clip-text bg-gradient-to-tr from-teal-500 to-emerald-400 inline-block"></i>
                                            Interaktywny panel rynkowy
                                        </dt>
                                        <dd
                                            class="mt-2 text-base leading-7 text-gray-300">
                                            <p>
                                                Miej na oku najlepszych
                                                zwycięzców, porównuj trendy
                                                cenowe i monitoruj swoje
                                                portfolio – wszystko w
                                                przejrzystym, szybkim
                                                interfejsie zaprojektowanym
                                                dla przejrzystości i
                                                wydajności.
                                            </p>
                                        </dd>
                                    </div>
                                </dl>
                            </div>
                        </div>
                        <div
                            class="pointer-events-none absolute left-12 top-1/2 -z-10 -translate-y-1/2 transform-gpu blur-3xl lg:bottom-[-12rem] lg:top-auto lg:translate-y-0 lg:transform-gpu"
                            aria-hidden="true">
                            <div
                                class="aspect-[1155/678] w-[72.1875rem] bg-gradient-to-tr from-[#BAEEAD] to-[#8FCEF7] opacity-25"
                                style="
                                        clip-path: polygon(
                                            74.1% 44.1%,
                                            100% 61.6%,
                                            97.5% 26.9%,
                                            85.5% 0.1%,
                                            80.7% 2%,
                                            72.5% 32.5%,
                                            60.2% 62.4%,
                                            52.4% 68.1%,
                                            47.5% 58.3%,
                                            45.2% 34.5%,
                                            27.5% 76.7%,
                                            0.1% 64.9%,
                                            17.9% 100%,
                                            27.6% 76.8%,
                                            76.1% 97.7%,
                                            74.1% 44.1%
                                        );
                                    "></div>
                        </div>
                    </div>
                </div>
            </section>

            <section class="bg-white py-24 sm:py-32">
                <div class="mx-auto max-w-7xl px-6 lg:px-8">
                    <div class="mx-auto max-w-2xl sm:text-center">
                        <h2
                            class="text-lg sm:text-xl font-medium leading-7 text-transparent bg-clip-text bg-gradient-to-tr from-indigo-600 to-blue-600 mb-3 md:mb-4">
                            Jedna platforma. Nieskończone rynki.
                        </h2>
                        <p
                            class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">
                            Handluj na każdym rynku. W każdej chwili.
                        </p>
                        <p class="mt-6 text-lg leading-8 text-gray-600">
                            Szlak Polorex zapewnia dostęp do najbardziej
                            dynamicznych rynków finansowych na świecie –
                            wszystko w jednej inteligentnej platformie.
                            Niezależnie od tego, czy chcesz inwestować w
                            kryptowaluty, handlować głównymi parami Forex
                            czy czerpać korzyści z ruchów na rynku akcji,
                            nasze narzędzia wspierane przez AI pomagają
                            handlować mądrzej, szybciej i z większą
                            pewnością.
                        </p>
                    </div>
                </div>
                <div class="relative overflow-hidden pt-16">
                    <div class="mx-auto max-w-7xl px-6 lg:px-8">
                        <picture
                            class="mb-[-12%] rounded-xl shadow-2xl ring-1 ring-gray-900/10">
                            <source type="image/webp" />
                            <img
                                src="./index/all-markets-previewASSE1.png"
                                alt=""
                                width="1440"
                                height="848"
                                fetchpriority="low"
                                sizes="auto" />
                        </picture>

                        <div
                            class="relative"
                            aria-hidden="true">
                            <div
                                class="absolute -inset-x-20 bottom-0 bg-gradient-to-t from-white pt-[7%]"></div>
                        </div>
                    </div>
                </div>
                <div
                    class="mx-auto mt-16 max-w-7xl px-6 sm:mt-20 md:mt-24 lg:px-8">
                    <dl
                        class="mx-auto grid max-w-2xl grid-cols-1 gap-x-6 gap-y-10 text-base leading-7 text-gray-600 sm:grid-cols-2 lg:mx-0 lg:max-w-none lg:grid-cols-3 lg:gap-x-8 lg:gap-y-16">
                        <div class="relative pl-14">
                            <dt
                                class="text-xl font-medium leading-7 text-gray-900">
                                <i
                                    class="ph-fill ph-coin absolute left-0 -top-1.5 text-4xl text-transparent bg-clip-text bg-gradient-to-tr from-teal-500 to-emerald-400 inline-block"></i>
                                Inteligentny handel kryptowalutami
                            </dt>
                            <dd
                                class="mt-2 text-base leading-7 text-gray-600">
                                <p>
                                    Handluj precyzyjnie najpopularniejszymi
                                    aktywami cyfrowymi, takimi jak Bitcoin,
                                    Ethereum i Solana. Nasza AI nieustannie
                                    analizuje trendy blockchain i sygnały
                                    rynkowe, aby identyfikować optymalne
                                    punkty wejścia i wyjścia.
                                </p>
                            </dd>
                        </div>
                        <div class="relative pl-14">
                            <dt
                                class="text-xl font-medium leading-7 text-gray-900">
                                <i
                                    class="ph-fill ph-chart-bar absolute left-0 -top-1.5 text-4xl text-transparent bg-clip-text bg-gradient-to-tr from-teal-500 to-emerald-400 inline-block"></i>
                                Forex z precyzją kwantową
                            </dt>
                            <dd
                                class="mt-2 text-base leading-7 text-gray-600">
                                <p>
                                    Od EUR/USD do GBP/JPY oprogramowanie
                                    monitoruje globalne wskaźniki
                                    ekonomiczne, sygnały banków centralnych
                                    i przesunięcia płynności w czasie
                                    rzeczywistym – dzięki czemu zawsze
                                    jesteś o krok do przodu w handlu Forex.
                                </p>
                            </dd>
                        </div>
                        <div class="relative pl-14">
                            <dt
                                class="text-xl font-medium leading-7 text-gray-900">
                                <i
                                    class="ph-fill ph-trademark absolute left-0 -top-1.5 text-4xl text-transparent bg-clip-text bg-gradient-to-tr from-teal-500 to-emerald-400 inline-block"></i>
                                Analiza akcji wspierana przez AI
                            </dt>
                            <dd
                                class="mt-2 text-base leading-7 text-gray-600">
                                <p>
                                    Niezależnie od tego, czy handlujesz
                                    akcjami technologicznymi w handlu
                                    dziennym, czy budujesz długoterminowe
                                    portfolio akcji – nasza platforma
                                    wykorzystuje uczenie maszynowe do
                                    skanowania wiadomości, raportów
                                    kwartalnych i nastrojów rynkowych,
                                    dostarczając Ci praktyczne
                                    spostrzeżenia, zanim rynek zareaguje.
                                </p>
                            </dd>
                        </div>
                    </dl>
                </div>
            </section>

            <section
                class="bg-white py-24 sm:py-32 md:py-36 md:my-8 relative">
                <img
                    src="./index/quantumaibackground-1.webp"
                    alt="Hintergrund"
                    class="absolute z-0 w-full h-[calc(100%_+_6%)] lg:h-[calc(100%_+_20%)] object-cover pointer-events-none section-angle opacity-50 -top-[4%] lg:-top-[10%] left-0"
                    width="1920"
                    height="1440"
                    fetchpriority="low"
                    sizes="auto" />
                <div class="mx-auto max-w-7xl px-6 lg:px-8 relative z-10">
                    <div
                        class="mx-auto grid max-w-2xl grid-cols-1 gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-3">
                        <div>
                            <h2
                                class="text-lg sm:text-xl font-medium leading-7 text-transparent bg-clip-text bg-gradient-to-tr from-indigo-600 to-blue-600 mb-3 md:mb-4">
                                Zacznij handlować z Szlak Polorex już dziś
                            </h2>
                            <p
                                class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">
                                Przejmij kontrolę nad swoją finansową
                                przyszłością
                            </p>
                            <p class="mt-6 text-lg leading-8 text-gray-600">
                                Nasza platforma została zaprojektowana z
                                myślą o szybkości, inteligencji i precyzji.
                                Niezależnie od tego, czy dopiero zaczynasz
                                handlować, czy chcesz poprawić swoją
                                strategię – Szlak Polorex daje Ci wszystko, czego
                                potrzebujesz, aby od pierwszego dnia odnieść
                                sukces.
                            </p>
                            <div class="flex justify-start pt-6">
                                <a
                                    href=""
                                    class="flex justify-center gap-2.5 md:gap-3 items-center rounded-full border border-transparent bg-gradient-to-tr from-indigo-600 to-blue-600 px-6 py-3 text-base font-medium text-white shadow-md hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2">
                                    Zacznij
                                    <i class="ph-fill ph-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                        <dl
                            class="col-span-2 grid grid-cols-1 gap-x-8 gap-y-10 text-base leading-7 text-gray-600 sm:grid-cols-2 lg:gap-y-16">
                            <div class="relative pl-10">
                                <dt
                                    class="font-medium text-gray-900 text-lg">
                                    <i
                                        class="ph-fill ph-check-circle absolute left-0 -top-1 text-3xl text-transparent bg-clip-text bg-gradient-to-tr from-teal-500 to-emerald-400 inline-block"></i>
                                    Nie wymagana wiedza wstępna
                                </dt>
                                <dd class="mt-2">
                                    <p>
                                        Pozwól naszej AI wykonać ciężką
                                        pracę, podczas gdy Ty koncentrujesz
                                        się na swoich celach.
                                    </p>
                                </dd>
                            </div>

                            <div class="relative pl-10">
                                <dt
                                    class="font-medium text-gray-900 text-lg">
                                    <i
                                        class="ph-fill ph-check-circle absolute left-0 -top-1 text-3xl text-transparent bg-clip-text bg-gradient-to-tr from-teal-500 to-emerald-400 inline-block"></i>
                                    Handel kryptowalutami, Forex i akcjami w
                                    jednym miejscu
                                </dt>
                                <dd class="mt-2">
                                    <p>
                                        Dywersyfikuj swoje portfolio bez
                                        wysiłku na najważniejszych rynkach
                                        globalnych.
                                    </p>
                                </dd>
                            </div>

                            <div class="relative pl-10">
                                <dt
                                    class="font-medium text-gray-900 text-lg">
                                    <i
                                        class="ph-fill ph-check-circle absolute left-0 -top-1 text-3xl text-transparent bg-clip-text bg-gradient-to-tr from-teal-500 to-emerald-400 inline-block"></i>
                                    Szybka i bezpieczna rejestracja
                                </dt>
                                <dd class="mt-2">
                                    <p>
                                        Zweryfikuj się w kilka minut i
                                        zacznij z technologią bezpieczną jak
                                        w banku.
                                    </p>
                                </dd>
                            </div>

                            <div class="relative pl-10">
                                <dt
                                    class="font-medium text-gray-900 text-lg">
                                    <i
                                        class="ph-fill ph-check-circle absolute left-0 -top-1 text-3xl text-transparent bg-clip-text bg-gradient-to-tr from-teal-500 to-emerald-400 inline-block"></i>
                                    Zautomatyzowany handel 24/7
                                </dt>
                                <dd class="mt-2">
                                    <p>
                                        Szlak Polorex nigdy nie śpi – wykonuj
                                        transakcje nawet wtedy, gdy jesteś
                                        offline.
                                    </p>
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>
            </section>

            <section class="relative isolate px-6 py-24 sm:py-32 lg:px-8">
                <div
                    class="absolute inset-x-0 -top-3 -z-10 transform-gpu overflow-hidden px-36 blur-3xl"
                    aria-hidden="true">
                    <div
                        class="mx-auto aspect-[1155/678] w-[72.1875rem] bg-gradient-to-tr from-[#BAEEAD] to-[#8FCEF7] opacity-30"
                        style="
                                clip-path: polygon(
                                    74.1% 44.1%,
                                    100% 61.6%,
                                    97.5% 26.9%,
                                    85.5% 0.1%,
                                    80.7% 2%,
                                    72.5% 32.5%,
                                    60.2% 62.4%,
                                    52.4% 68.1%,
                                    47.5% 58.3%,
                                    45.2% 34.5%,
                                    27.5% 76.7%,
                                    0.1% 64.9%,
                                    17.9% 100%,
                                    27.6% 76.8%,
                                    76.1% 97.7%,
                                    74.1% 44.1%
                                );
                            "></div>
                </div>
                <div class="mx-auto max-w-2xl sm:text-center">
                    <h2
                        class="text-lg sm:text-xl font-medium leading-7 text-transparent bg-clip-text bg-gradient-to-tr from-indigo-600 to-blue-600 mb-3 md:mb-4">
                        Dlaczego wybrać platformę Szlak Polorex do handlu
                    </h2>
                    <p
                        class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">
                        Zalety i wady
                    </p>
                    <p class="mt-6 text-lg leading-8 text-gray-600">
                        Zobacz, jak handel na naszym panelu wypada w
                        porównaniu z tradycyjną metodą. Różnica tkwi w
                        szybkości, inteligencji i wynikach.
                    </p>
                </div>
                <div
                    class="mx-auto mt-12 sm:mt-14 lg:mt-16 grid max-w-lg grid-cols-1 items-center gap-y-6 sm:gap-y-0 lg:max-w-4xl lg:grid-cols-2">
                    <div
                        class="rounded-3xl p-8 sm:p-10 relative bg-gradient-to-tr from-emerald-50 via-white to-white shadow-xl">
                        <h3
                            class="text-2xl sm:text-3xl font-bold tracking-tight text-transparent bg-clip-text bg-gradient-to-tr from-teal-600 to-emerald-400">
                            Zalety
                        </h3>
                        <p class="mt-3 text-base leading-7 text-gray-600">
                            Handel z Szlak Polorex
                        </p>

                        <ul
                            role="list"
                            class="mt-6 space-y-3 text-base leading-6 text-gray-900 font-medium">
                            <li class="flex gap-x-3">
                                <svg
                                    class="w-6 h-auto flex-none text-emerald-600"
                                    fill="currentColor"
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="32"
                                    height="32"
                                    viewBox="0 0 256 256">
                                    <path
                                        d="M232.49,80.49l-128,128a12,12,0,0,1-17,0l-56-56a12,12,0,1,1,17-17L96,183,215.51,63.51a12,12,0,0,1,17,17Z"></path>
                                </svg>
                                Analiza rynku AI w czasie rzeczywistym
                            </li>
                            <li class="flex gap-x-3">
                                <svg
                                    class="w-6 h-auto flex-none text-emerald-600"
                                    fill="currentColor"
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="32"
                                    height="32"
                                    viewBox="0 0 256 256">
                                    <path
                                        d="M232.49,80.49l-128,128a12,12,0,0,1-17,0l-56-56a12,12,0,1,1,17-17L96,183,215.51,63.51a12,12,0,0,1,17,17Z"></path>
                                </svg>
                                W pełni zautomatyzowany handel 24/7
                            </li>
                            <li class="flex gap-x-3">
                                <svg
                                    class="w-6 h-auto flex-none text-emerald-600"
                                    fill="currentColor"
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="32"
                                    height="32"
                                    viewBox="0 0 256 256">
                                    <path
                                        d="M232.49,80.49l-128,128a12,12,0,0,1-17,0l-56-56a12,12,0,1,1,17-17L96,183,215.51,63.51a12,12,0,0,1,17,17Z"></path>
                                </svg>
                                Dostęp do kryptowalut, Forex i akcji na
                                jednej platformie
                            </li>
                            <li class="flex gap-x-3">
                                <svg
                                    class="w-6 h-auto flex-none text-emerald-600"
                                    fill="currentColor"
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="32"
                                    height="32"
                                    viewBox="0 0 256 256">
                                    <path
                                        d="M232.49,80.49l-128,128a12,12,0,0,1-17,0l-56-56a12,12,0,1,1,17-17L96,183,215.51,63.51a12,12,0,0,1,17,17Z"></path>
                                </svg>
                                Narzędzia zarządzania ryzykiem z
                                inteligentnym Stop-Loss i Take-Profit
                            </li>
                            <li class="flex gap-x-3">
                                <svg
                                    class="w-6 h-auto flex-none text-emerald-600"
                                    fill="currentColor"
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="32"
                                    height="32"
                                    viewBox="0 0 256 256">
                                    <path
                                        d="M232.49,80.49l-128,128a12,12,0,0,1-17,0l-56-56a12,12,0,1,1,17-17L96,183,215.51,63.51a12,12,0,0,1,17,17Z"></path>
                                </svg>
                                Przyjazny dla początkujących z
                                profesjonalnymi strategiami
                            </li>
                            <li class="flex gap-x-3">
                                <svg
                                    class="w-6 h-auto flex-none text-emerald-600"
                                    fill="currentColor"
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="32"
                                    height="32"
                                    viewBox="0 0 256 256">
                                    <path
                                        d="M232.49,80.49l-128,128a12,12,0,0,1-17,0l-56-56a12,12,0,1,1,17-17L96,183,215.51,63.51a12,12,0,0,1,17,17Z"></path>
                                </svg>
                                Brak emocjonalnych decyzji — tylko
                                transakcje oparte na danych
                            </li>
                            <li class="flex gap-x-3">
                                <svg
                                    class="w-6 h-auto flex-none text-emerald-600"
                                    fill="currentColor"
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="32"
                                    height="32"
                                    viewBox="0 0 256 256">
                                    <path
                                        d="M232.49,80.49l-128,128a12,12,0,0,1-17,0l-56-56a12,12,0,1,1,17-17L96,183,215.51,63.51a12,12,0,0,1,17,17Z"></path>
                                </svg>
                                Szybsza realizacja i lepsze punkty
                                wejścia/wyjścia
                            </li>
                        </ul>
                    </div>

                    <div
                        class="rounded-3xl p-8 sm:p-10 shadow bg-gradient-to-tr from-rose-50 via-white to-white sm:mx-8 lg:mx-0 sm:rounded-t-none lg:rounded-tr-3xl lg:rounded-bl-none">
                        <h3
                            class="text-xl sm:text-2xl font-bold tracking-tight text-transparent bg-clip-text bg-gradient-to-tr from-red-600 to-rose-400">
                            Wady
                        </h3>
                        <p class="mt-3 text-sm leading-6 text-gray-600">
                            Handel bez Szlak Polorex
                        </p>

                        <ul
                            role="list"
                            class="mt-6 space-y-3 text-base leading-6 text-gray-700">
                            <li class="flex gap-x-3">
                                <svg
                                    class="w-6 h-auto flex-none text-rose-600/80"
                                    fill="currentColor"
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="32"
                                    height="32"
                                    viewBox="0 0 256 256">
                                    <path
                                        d="M208.49,191.51a12,12,0,0,1-17,17L128,145,64.49,208.49a12,12,0,0,1-17-17L111,128,47.51,64.49a12,12,0,0,1,17-17L128,111l63.51-63.52a12,12,0,0,1,17,17L145,128Z"></path>
                                </svg>
                                Stracone szanse z powodu powolnych ręcznych
                                badań
                            </li>
                            <li class="flex gap-x-3">
                                <svg
                                    class="w-6 h-auto flex-none text-rose-600/80"
                                    fill="currentColor"
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="32"
                                    height="32"
                                    viewBox="0 0 256 256">
                                    <path
                                        d="M208.49,191.51a12,12,0,0,1-17,17L128,145,64.49,208.49a12,12,0,0,1-17-17L111,128,47.51,64.49a12,12,0,0,1,17-17L128,111l63.51-63.52a12,12,0,0,1,17,17L145,128Z"></path>
                                </svg>
                                Wysokie uprzedzenia emocjonalne i niespójne
                                decyzje
                            </li>
                            <li class="flex gap-x-3">
                                <svg
                                    class="w-6 h-auto flex-none text-rose-600/80"
                                    fill="currentColor"
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="32"
                                    height="32"
                                    viewBox="0 0 256 256">
                                    <path
                                        d="M208.49,191.51a12,12,0,0,1-17,17L128,145,64.49,208.49a12,12,0,0,1-17-17L111,128,47.51,64.49a12,12,0,0,1,17-17L128,111l63.51-63.52a12,12,0,0,1,17,17L145,128Z"></path>
                                </svg>
                                Ograniczony dostęp do zdywersyfikowanych
                                rynków
                            </li>
                            <li class="flex gap-x-3">
                                <svg
                                    class="w-6 h-auto flex-none text-rose-600/80"
                                    fill="currentColor"
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="32"
                                    height="32"
                                    viewBox="0 0 256 256">
                                    <path
                                        d="M208.49,191.51a12,12,0,0,1-17,17L128,145,64.49,208.49a12,12,0,0,1-17-17L111,128,47.51,64.49a12,12,0,0,1,17-17L128,111l63.51-63.52a12,12,0,0,1,17,17L145,128Z"></path>
                                </svg>
                                Brak automatyzacji — transakcje tylko, gdy
                                jesteś online
                            </li>
                            <li class="flex gap-x-3">
                                <svg
                                    class="w-6 h-auto flex-none text-rose-600/80"
                                    fill="currentColor"
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="32"
                                    height="32"
                                    viewBox="0 0 256 256">
                                    <path
                                        d="M208.49,191.51a12,12,0,0,1-17,17L128,145,64.49,208.49a12,12,0,0,1-17-17L111,128,47.51,64.49a12,12,0,0,1,17-17L128,111l63.51-63.52a12,12,0,0,1,17,17L145,128Z"></path>
                                </svg>
                                Brak proaktywnych spostrzeżeń — reaktywny,
                                nie proaktywny
                            </li>
                            <li class="flex gap-x-3">
                                <svg
                                    class="w-6 h-auto flex-none text-rose-600/80"
                                    fill="currentColor"
                                    xmlns="http://www.w3.org/2000/svg"
                                    width="32"
                                    height="32"
                                    viewBox="0 0 256 256">
                                    <path
                                        d="M208.49,191.51a12,12,0,0,1-17,17L128,145,64.49,208.49a12,12,0,0,1-17-17L111,128,47.51,64.49a12,12,0,0,1,17-17L128,111l63.51-63.52a12,12,0,0,1,17,17L145,128Z"></path>
                                </svg>
                                Trudniejsze zarządzanie ryzykiem bez
                                inteligentnych narzędzi
                            </li>
                        </ul>
                    </div>
                </div>
            </section>

            <div class="bg-white">
                <div class="mx-auto max-w-7xl py-8 sm:px-6 lg:px-8">
                    <div
                        class="relative isolate overflow-hidden bg-gray-900 px-6 shadow-2xl sm:rounded-3xl sm:px-16 lg:flex lg:gap-x-20 lg:px-24">
                        <svg
                            viewBox="0 0 1024 1024"
                            class="absolute left-1/2 top-1/2 -z-10 h-[64rem] w-[64rem] -translate-y-1/2 [mask-image:radial-gradient(closest-side,white,transparent)] sm:left-full sm:-ml-80 lg:left-1/2 lg:ml-0 lg:-translate-x-1/2 lg:translate-y-0"
                            aria-hidden="true">
                            <circle
                                cx="512"
                                cy="512"
                                r="512"
                                fill="url(#759c1415-0410-454c-8f7c-9a820de03641)"
                                fill-opacity="0.7"></circle>
                            <defs>
                                <radialGradient
                                    id="759c1415-0410-454c-8f7c-9a820de03641">
                                    <stop stop-color="#BAEEAD"></stop>
                                    <stop
                                        offset="1"
                                        stop-color="#8FCEF7"></stop>
                                </radialGradient>
                            </defs>
                        </svg>
                        <div class="lg:flex-auto py-14 md:py-20">
                            <i
                                class="ph-fill ph-robot text-5xl text-transparent bg-clip-text bg-gradient-to-tr from-teal-500 to-emerald-400 inline-block"></i>
                            <h2
                                class="text-3xl font-bold tracking-tight text-white sm:text-4xl mt-4">
                                Gotowy, aby handlować z nami inteligentniej?
                            </h2>
                            <div
                                class="mt-5 text-lg leading-8 text-gray-300">
                                Dołącz do tysięcy użytkowników, którzy ufają
                                naszej AI, aby rozpoznawać szanse, zarządzać
                                ryzykiem i automatycznie osiągać zyski —
                                przez całą dobę.
                            </div>

                            <div class="flex justify-start pt-7">
                                <a
                                    href=""
                                    class="flex justify-center gap-2.5 md:gap-3 items-center rounded-full border border-transparent bg-gradient-to-tr from-indigo-600 to-blue-600 px-6 py-3 text-base font-medium text-white shadow-md hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2">
                                    Pierwsze kroki
                                    <i class="ph-fill ph-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <section
                class="overflow-hidden bg-white pb-24 sm:pb-32 max-lg:border-t max-lg:border-gray-200 pt-20">
                <div class="mx-auto max-w-7xl px-6 lg:px-8">
                    <div
                        class="mx-auto grid max-w-2xl grid-cols-1 gap-x-8 gap-y-16 sm:gap-y-20 lg:mx-0 lg:max-w-none lg:grid-cols-2 items-center">
                        <div class="lg:mr-auto lg:pl-4 lg:pt-4">
                            <div class="lg:max-w-lg">
                                <div>
                                    <h2
                                        class="text-lg sm:text-xl font-medium leading-7 text-transparent bg-clip-text bg-gradient-to-tr from-indigo-600 to-blue-600 mb-3 md:mb-4">
                                        Rekrutujemy!
                                    </h2>
                                    <p
                                        class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">
                                        Chcesz zostać częścią rosnącego
                                        zespołu?
                                    </p>
                                    <p
                                        class="mt-6 text-lg leading-8 text-gray-600">
                                        Rozszerzamy działalność do Kanady i
                                        Australii. Masz doświadczenie w
                                        rozwoju AI, Pythonie lub koherencji
                                        kwantowej? Praca zdalna jest
                                        możliwa.
                                    </p>

                                    <div
                                        class="grid grid-cols-2 sm:grid-cols-2 gap-x-6 gap-y-3 mt-5">
                                        <div
                                            class="font-medium text-gray-900 text-lg flex items-start gap-2">
                                            <i
                                                class="ph-fill ph-address-book text-3xl text-transparent bg-clip-text bg-gradient-to-tr from-teal-500 to-emerald-400 inline-block -mt-1.5"></i>
                                            Praca zdalna
                                        </div>
                                        <div
                                            class="font-medium text-gray-900 text-lg flex items-start gap-2">
                                            <i
                                                class="ph-fill ph-money text-3xl text-transparent bg-clip-text bg-gradient-to-tr from-teal-500 to-emerald-400 inline-block -mt-1.5"></i>
                                            Pensje wiodące w branży
                                        </div>
                                        <div
                                            class="font-medium text-gray-900 text-lg flex items-start gap-2">
                                            <i
                                                class="ph-fill ph-airplane-takeoff text-3xl text-transparent bg-clip-text bg-gradient-to-tr from-teal-500 to-emerald-400 inline-block -mt-1.5"></i>
                                            Podróże, aby spotkać zespół
                                        </div>
                                    </div>

                                    <div class="flex justify-start pt-7">
                                        <a
                                            href=""
                                            class="flex justify-center gap-2.5 md:gap-3 items-center rounded-full border border-transparent bg-gradient-to-tr from-indigo-600 to-blue-600 px-6 py-3 text-base font-medium text-white shadow-md hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2">
                                            Kariera
                                            <i
                                                class="ph-fill ph-arrow-right"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div
                            class="flex items-start justify-start lg:order-last">
                            <picture
                                class="w-[34rem] max-w-none sm:w-[52rem]">
                                <source type="image/webp" />
                                <img
                                    src="./index/homepage-who.jpg"
                                    alt=""
                                    width="1000"
                                    height="692"
                                    fetchpriority="low"
                                    sizes="auto" />
                            </picture>
                        </div>
                    </div>
                </div>
            </section>

            <section
                class="relative isolate px-6 py-24 sm:py-32 lg:px-8 mx-auto max-w-7xl"
                itemscope=""
                itemtype="/FAQPage">
                <div class="mx-auto max-w-2xl sm:text-center">
                    <h2
                        class="text-lg sm:text-xl font-medium leading-7 text-transparent bg-clip-text bg-gradient-to-tr from-indigo-600 to-blue-600 mb-3 md:mb-4">
                        Masz pytania?
                    </h2>
                    <p
                        class="text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">
                        Często zadawane pytania
                    </p>
                    <p class="mt-6 text-lg leading-8 text-gray-600">
                        Tutaj odpowiadamy na często zadawane pytania
                        dotyczące naszej platformy, technologii i naszych
                        usług. Niezależnie od tego, czy jesteś nowy w handlu
                        wspieranym przez kwanty, czy szukasz konkretnych
                        szczegółów – ta sekcja oferuje jasne i precyzyjne
                        odpowiedzi, abyś mógł w pełni wykorzystać swoje
                        doświadczenie z Szlak Polorex.
                    </p>
                </div>

                <div class="mt-12 sm:mt-14 lg:mt-16">
                    <dl
                        class="space-y-12 sm:grid sm:grid-cols-2 sm:gap-x-6 sm:gap-y-16 sm:space-y-0 lg:gap-x-10">
                        <div
                            itemscope=""
                            itemprop="mainEntity"
                            itemtype="/Question">
                            <dt
                                itemprop="name"
                                class="text-xl font-medium leading-7 text-gray-900">
                                1. Czym jest Szlak Polorex i jak działa?
                            </dt>
                            <dd
                                itemscope=""
                                itemprop="acceptedAnswer"
                                itemtype="/Answer"
                                class="mt-2 text-base leading-7 text-gray-600">
                                <span itemprop="text">
                                    <p>
                                        Szlak Polorex to platforma handlowa, która
                                        łączy obliczenia kwantowe ze
                                        sztuczną inteligencją, aby
                                        analizować dane rynkowe i wykonywać
                                        transakcje. Dzięki wykorzystaniu
                                        algorytmów kwantowych ogromna ilość
                                        informacji ma być szybko
                                        przetwarzana, a możliwości handlowe
                                        rozpoznawane, które mogą być
                                        pomijane przez tradycyjne systemy.
                                        Platforma jest zaprojektowana w
                                        sposób przyjazny dla użytkownika i
                                        czyni zaawansowany handel dostępnym
                                        zarówno dla początkujących, jak i
                                        doświadczonych traderów.
                                    </p>
                                </span>
                            </dd>
                        </div>

                        <div
                            itemscope=""
                            itemprop="mainEntity"
                            itemtype="/Question">
                            <dt
                                itemprop="name"
                                class="text-xl font-medium leading-7 text-gray-900">
                                2. Czy jest odpowiednia dla początkujących?
                            </dt>
                            <dd
                                itemscope=""
                                itemprop="acceptedAnswer"
                                itemtype="/Answer"
                                class="mt-2 text-base leading-7 text-gray-600">
                                <span itemprop="text">
                                    <p>
                                        Tak, Szlak Polorex jest zaprojektowany z
                                        intuicyjnym interfejsem użytkownika,
                                        aby uprościć proces handlowy dla
                                        użytkowników na wszystkich poziomach
                                        doświadczenia. Platforma oferuje
                                        zautomatyzowane boty handlowe, które
                                        mogą zarządzać transakcjami w
                                        imieniu użytkownika, co wymaga mniej
                                        dogłębnej wiedzy rynkowej. Ponadto
                                        oferowane jest wsparcie, aby
                                        przeprowadzić użytkowników przez
                                        konfigurację i handel.
                                    </p>
                                </span>
                            </dd>
                        </div>

                        <div
                            itemscope=""
                            itemprop="mainEntity"
                            itemtype="/Question">
                            <dt
                                itemprop="name"
                                class="text-xl font-medium leading-7 text-gray-900">
                                3. Jaka jest minimalna wpłata, aby handlować
                                z Szlak Polorex?
                            </dt>
                            <dd
                                itemscope=""
                                itemprop="acceptedAnswer"
                                itemtype="/Answer"
                                class="mt-2 text-base leading-7 text-gray-600">
                                <span itemprop="text">
                                    <p>
                                        Aby handlować z naszymi botami,
                                        wymagana jest minimalna wpłata w
                                        wysokości 1200 PLN. To umożliwia
                                        użytkownikom przetestowanie funkcji
                                        i możliwości handlowych platformy.
                                    </p>
                                </span>
                            </dd>
                        </div>

                        <div
                            itemscope=""
                            itemprop="mainEntity"
                            itemtype="/Question">
                            <dt
                                itemprop="name"
                                class="text-xl font-medium leading-7 text-gray-900">
                                4. Jak bezpieczna jest platforma Szlak Polorex?
                            </dt>
                            <dd
                                itemscope=""
                                itemprop="acceptedAnswer"
                                itemtype="/Answer"
                                class="mt-2 text-base leading-7 text-gray-600">
                                <span itemprop="text">
                                    <p>
                                        Przywiązujemy dużą wagę do
                                        bezpieczeństwa danych i ochrony
                                        prywatności naszych użytkowników.
                                        Platforma rzekomo implementuje
                                        solidne środki bezpieczeństwa, aby
                                        chronić informacje użytkowników i
                                        aktywność handlową. Jednak, podobnie
                                        jak w przypadku każdej platformy
                                        handlowej online, użytkownicy
                                        powinni zachować ostrożność i w
                                        pełni zrozumieć ryzyko.
                                    </p>
                                </span>
                            </dd>
                        </div>

                        <div
                            itemscope=""
                            itemprop="mainEntity"
                            itemtype="/Question">
                            <dt
                                itemprop="name"
                                class="text-xl font-medium leading-7 text-gray-900">
                                5. Czy Szlak Polorex jest powiązany z Elonem Muskiem
                                lub jest przez niego wspierany?
                            </dt>
                            <dd
                                itemscope=""
                                itemprop="acceptedAnswer"
                                itemtype="/Answer"
                                class="mt-2 text-base leading-7 text-gray-600">
                                <span itemprop="text">
                                    <p>
                                        Nie, nie jesteśmy powiązani z Elonem
                                        Muskiem. Niektóre reklamy online
                                        błędnie twierdziły, że Elon Musk i
                                        inni celebryci wspierają platformę,
                                        ale to nie jest prawda. Użytkownicy
                                        powinni być sceptyczni wobec takich
                                        twierdzeń i polegać na oficjalnych
                                        źródłach, aby uzyskać wiarygodne
                                        informacje.
                                    </p>
                                </span>
                            </dd>
                        </div>
                    </dl>
                </div>
            </section>

            <section class="bg-white">
                <div class="mx-auto max-w-7xl px-4 lg:px-8 pb-24 sm:pb-32">
                    <br /><br />
                    <div
                        class="relative isolate overflow-hidden bg-gray-900 px-6 pt-16 shadow-2xl rounded-3xl sm:px-16 md:pt-24 lg:flex lg:gap-x-20 lg:px-24 lg:pt-0">
                        <svg
                            viewBox="0 0 1024 1024"
                            class="absolute left-1/2 top-1/2 -z-10 h-[64rem] w-[64rem] -translate-y-1/2 [mask-image:radial-gradient(closest-side,white,transparent)] sm:left-full sm:-ml-80 lg:left-1/2 lg:ml-0 lg:-translate-x-1/2 lg:translate-y-0"
                            aria-hidden="true">
                            <circle
                                cx="512"
                                cy="512"
                                r="512"
                                fill="url(#759c1415-0410-454c-8f7c-9a820de03641)"
                                fill-opacity="0.7"></circle>
                            <defs>
                                <radialGradient
                                    id="759c1415-0410-454c-8f7c-9a820de03641">
                                    <stop stop-color="#BAEEAD"></stop>
                                    <stop
                                        offset="1"
                                        stop-color="#8FCEF7"></stop>
                                </radialGradient>
                            </defs>
                        </svg>
                        <div
                            class="mx-auto max-w-md text-center lg:mx-0 lg:flex-auto lg:py-32 lg:text-left">
                            <h2
                                class="text-3xl font-bold tracking-tight text-white sm:text-4xl">
                                Przenieś swój handel na wyższy poziom
                            </h2>
                            <p class="mt-6 text-lg leading-8 text-gray-300">
                                Zanurz się głęboko w fascynujący świat Szlak Polorex
                                dzięki naszemu kompleksowemu przewodnikowi.
                                Odkryj sekrety informatyki Szlak Polorex i jej
                                rewolucyjny wpływ na sztuczną inteligencję.
                                Kliknij poniżej, aby otrzymać ekskluzywny
                                plik PDF, „Biblię Informatyki Szlak Polorex”,
                                bezpośrednio do swojej skrzynki odbiorczej.
                                Wyrusz w podróż na szczyt technologii.
                            </p>

                            <div
                                class="flex justify-center lg:justify-start pt-7">
                                <a
                                    href=""
                                    class="flex justify-center gap-2.5 md:gap-3 items-center rounded-full border border-transparent bg-gradient-to-tr from-indigo-600 to-blue-600 px-6 py-3 text-base font-medium text-white shadow-md hover:opacity-90 focus:outline-none focus:ring-2 focus:ring-blue-600 focus:ring-offset-2">
                                    Pierwsze kroki
                                    <i class="ph-fill ph-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                        <br /><br />
                    </div>
                </div>
            </section>
        </div>

        <script type="application/ld+json">
            {
                "@context": "https://schema.org",
                "@type": "FAQPage",
                "mainEntity": [{
                        "@type": "Question",
                        "name": "Ile muszę zainwestować, aby zacząć?",
                        "acceptedAnswer": {
                            "@type": "Answer",
                            "text": "Minimalna kwota wynosi 250 euro."
                        }
                    },
                    {
                        "@type": "Question",
                        "name": "Ile czasu zajmuje wypłata pieniędzy?",
                        "acceptedAnswer": {
                            "@type": "Answer",
                            "text": "Wypłata trwa od 24 do 48 godzin, w zależności od banku."
                        }
                    },
                    {
                        "@type": "Question",
                        "name": "Jakie są gwarancje bezpieczeństwa?",
                        "acceptedAnswer": {
                            "@type": "Answer",
                            "text": "Szlak Polorex współpracuje z zaufanymi instytucjami finansowymi i chroni dane użytkowników."
                        }
                    },
                    {
                        "@type": "Question",
                        "name": "Czy mogę pracować bez doświadczenia?",
                        "acceptedAnswer": {
                            "@type": "Answer",
                            "text": "Tak! Platforma wykonuje analizę za Ciebie, a Twój menedżer pomoże Ci zacząć."
                        }
                    }
                ]
            }
        </script>

        <footer class="py-10 bg-gray-100 sm:pt-16 lg:pt-24">
            <div class="px-4 mx-auto sm:px-6 lg:px-8 max-w-7xl">
                <div
                    class="grid grid-cols-2 md:grid-cols-4 gap-y-12 gap-x-12 text-sm">
                    <div class="max-md:col-span-2">
                        <div
                            class="flex flex-shrink-0 items-center relative z-10">
                            <a href="">
                                <img
                                    class="block h-7 md:h-8 w-auto"
                                    src="./index/cropped-quantum-new-icon-180x180.png"
                                    alt="Szlak Polorex Logo"
                                    width="789"
                                    height="152"
                                    loading="eager"
                                    fetchpriority="high"
                                    decoding="async" /></a>
                            <h1
                                style="
                                        font-weight: 700;
                                        font-size: 23px;
                                        color: #0d7091;
                                        padding-left: 7px;
                                    ">
                                Szlak Polorex
                            </h1>
                        </div>

                        <div class="pt-5 -mb-1">
                            <div
                                class="flex items-center gap-x-2 text-sm md:text-base font-medium tracking-wide text-gray-800">
                                <svg
                                    class="w-4 h-4 text-gray-500"
                                    xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 24 24"
                                    fill="currentColor">
                                    <path
                                        fill-rule="evenodd"
                                        d="M1.5 4.5a3 3 0 013-3h1.372c.86 0 1.61.586 1.819 1.42l1.105 4.423a1.875 1.875 0 01-.694 1.955l-1.293.97c-.135.101-.164.249-.126.352a11.285 11.285 0 006.697 6.697c.103.038.25.009.352-.126l.97-1.293a1.875 1.875 0 011.955-.694l4.423 1.105c.834.209 1.42.959 1.42 1.82V19.5a3 3 0 01-3 3h-2.25C8.552 22.5 1.5 15.448 1.5 6.75V4.5z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                <span>+48158885555</span>
                            </div>

                            <div class="mt-3 flex items-center gap-x-4">
                                <a
                                    href=""
                                    rel="nofollow noopener"
                                    title="LinkedIn"
                                    class="text-gray-500 hover:text-blue-600">
                                    <svg
                                        class="w-5 h-5"
                                        xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 448 512"
                                        fill="currentColor">
                                        <path
                                            d="M100.3 480H7.4V180.9h92.9V480zM53.8 140.1C24.1 140.1 0 115.5 0 85.8 0 56.1 24.1 32 53.8 32c29.7 0 53.8 24.1 53.8 53.8 0 29.7-24.1 54.3-53.8 54.3zM448 480h-92.7V334.4c0-34.7-.7-79.2-48.3-79.2-48.3 0-55.7 37.7-55.7 76.7V480h-92.8V180.9h89.1v40.8h1.3c12.4-23.5 42.7-48.3 87.9-48.3 94 0 111.3 61.9 111.3 142.3V480z"></path>
                                    </svg>
                                </a>

                                <a
                                    href=""
                                    rel="nofollow noopener"
                                    title="Facebook"
                                    class="text-gray-500 hover:text-blue-600">
                                    <svg
                                        class="w-5 h-5"
                                        xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 264 512"
                                        fill="currentColor">
                                        <path
                                            d="M76.7 512V283H0v-91h76.7v-71.7C76.7 42.4 124.3 0 193.8 0c33.3 0 61.9 2.5 70.2 3.6V85h-48.2c-37.8 0-45.1 18-45.1 44.3V192H256l-11.7 91h-73.6v229"></path>
                                    </svg>
                                </a>

                                <a
                                    href=""
                                    rel="nofollow noopener"
                                    title="Skype"
                                    class="text-gray-500 hover:text-blue-600">
                                    <svg
                                        class="w-5 h-5"
                                        xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 448 512"
                                        fill="currentColor">
                                        <path
                                            d="M424.7 299.8c2.9-14 4.7-28.9 4.7-43.8 0-113.5-91.9-205.3-205.3-205.3-14.9 0-29.7 1.7-43.8 4.7C161.3 40.7 137.7 32 112 32 50.2 32 0 82.2 0 144c0 25.7 8.7 49.3 23.3 68.2-2.9 14-4.7 28.9-4.7 43.8 0 113.5 91.9 205.3 205.3 205.3 14.9 0 29.7-1.7 43.8-4.7 19 14.6 42.6 23.3 68.2 23.3 61.8 0 112-50.2 112-112 .1-25.6-8.6-49.2-23.2-68.1zm-194.6 91.5c-65.6 0-120.5-29.2-120.5-65 0-16 9-30.6 29.5-30.6 31.2 0 34.1 44.9 88.1 44.9 25.7 0 42.3-11.4 42.3-26.3 0-18.7-16-21.6-42-28-62.5-15.4-117.8-22-117.8-87.2 0-59.2 58.6-81.1 109.1-81.1 55.1 0 110.8 21.9 110.8 55.4 0 16.9-11.4 31.8-30.3 31.8-28.3 0-29.2-33.5-75-33.5-25.7 0-42 7-42 22.5 0 19.8 20.8 21.8 69.1 33 41.4 9.3 90.7 26.8 90.7 77.6 0 59.1-57.1 86.5-112 86.5z"></path>
                                    </svg>
                                </a>
                            </div>
                        </div>

                        <ul
                            id="menu-footer-main"
                            class="mt-8 space-y-3">
                            <li
                                id="menu-item-405"
                                class="menu-item menu-item-type-post_type menu-item-object-page menu-item-home current-menu-item page_item page-item-306 current_page_item menu-item-405">
                                <a
                                    href=""
                                    aria-current="page"
                                    class="text-gray-600 transition-all duration-200 hover:text-blue-600 focus:text-blue-600">Strona główna</a>
                            </li>
                            <li
                                id="menu-item-406"
                                class="menu-item menu-item-type-post_type menu-item-object-page menu-item-406">
                                <a
                                    href=""
                                    class="text-gray-600 transition-all duration-200 hover:text-blue-600 focus:text-blue-600">Blog</a>
                            </li>
                            <li
                                id="menu-item-407"
                                class="menu-item menu-item-type-post_type menu-item-object-page menu-item-407">
                                <a
                                    href=""
                                    class="text-gray-600 transition-all duration-200 hover:text-blue-600 focus:text-blue-600">About us</a>
                            </li>
                            <li
                                id="menu-item-409"
                                class="menu-item menu-item-type-post_type menu-item-object-page menu-item-409">
                                <a
                                    href=""
                                    class="text-gray-600 transition-all duration-200 hover:text-blue-600 focus:text-blue-600">Team</a>
                            </li>
                            <li
                                id="menu-item-505485"
                                class="menu-item menu-item-type-post_type menu-item-object-page menu-item-505485">
                                <a
                                    href=""
                                    class="text-gray-600 transition-all duration-200 hover:text-blue-600 focus:text-blue-600">Słownik</a>
                            </li>
                            <li
                                id="menu-item-408"
                                class="menu-item menu-item-type-post_type menu-item-object-page menu-item-408">
                                <a
                                    href=""
                                    class="text-gray-600 transition-all duration-200 hover:text-blue-600 focus:text-blue-600">Contact us</a>
                            </li>
                        </ul>
                    </div>
                    <div class="col-span-2 md:col-span-3 space-y-10">
                        <div class="flex md:justify-end gap-x-2 md:mt-8">
                            <i
                                class="ph-fill ph-map-pin text-lg text-gray-500 mt-1"></i>
                            <div
                                id="Headoffice"
                                itemscope=""
                                itemprop="parentOrganization"
                                itemtype="">
                                <h3
                                    itemprop="name"
                                    class="text-lg font-medium leading-7 text-gray-900">
                                    Szlak Polorex - Biuro PL
                                </h3>

                                <div
                                    class="mt-2.5 space-y-1 text-sm not-italic leading-6 text-gray-600"
                                    itemprop="address"
                                    itemscope=""
                                    itemtype="">
                                    <div></div>
                                    <div itemprop="streetAddress">
                                        Olchowa 14, 35-322 Rzeszów
                                    </div>
                                    <div>
                                        <span itemprop="postalCode">10627</span>,
                                        <span itemprop="addressLocality">Poland</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div
                    class="py-8 md:py-10 2xl:py-12 my-8 md:my-12 2xl:my-16 prose prose-sm max-w-none text-gray-500 border-y border-gray-300">
                    <p>
                        Handel oferuje możliwość znacznych zysków, ale
                        niesie również ryzyko utraty części lub całego
                        kapitału. Ważne jest, aby zauważyć, że około 70%
                        traderów doświadcza strat finansowych.
                    </p>
                    <p>
                        Należy pamiętać, że
                        <a
                            class="wpil_keyword_link"
                            href=""
                            title="Szlak Polorex"
                            data-wpil-keyword-link="linked">Szlak Polorex</a>
                        i inne marki wymienione na naszej stronie
                        internetowej są używane wyłącznie w celach
                        marketingowych i nie odpowiadają konkretnym firmom
                        lub usługom. Powiązane wideo jest przeznaczone
                        wyłącznie do celów promocyjnych, przedstawiając
                        osoby w rolach aktorskich.
                    </p>
                    <p>
                        Przed inwestowaniem zaleca się dokładne przeczytanie
                        Regulaminu i strony z wyłączeniem odpowiedzialności
                        na platformie inwestycyjnej udostępnionej przez
                        stronę trzecią. Dodatkowo należy pamiętać o
                        wszelkich osobistych zobowiązaniach podatkowych od
                        zysków kapitałowych, które mogą obowiązywać w kraju
                        zamieszkania. Nielegalne jest zachęcanie mieszkańców
                        USA do angażowania się w zakup i sprzedaż opcji
                        towarowych, w tym kontraktów „predykcyjnych", chyba
                        że są one notowane na giełdzie zarejestrowanej w
                        CFTC lub prawnie zwolnione.
                    </p>
                    <p>
                        Ponadto Urząd ds. Postępowania Finansowego (FCA) w
                        Wielkiej Brytanii wdrożył oświadczenie polityczne
                        PS20/10, zakazujące sprzedaży, marketingu i
                        dystrybucji kontraktów na różnicę kursową (CFD)
                        związanych z produktami handlowymi. To
                        rozporządzenie ogranicza również rozpowszechnianie
                        treści promocyjnych dotyczących CFD i innych
                        produktów finansowych wśród konsumentów w Wielkiej
                        Brytanii.
                    </p>
                    <p>
                        Przekazując nam swoje dane osobowe, zgadzasz się na
                        udostępnianie tych informacji stronom trzecim
                        świadczącym usługi handlowe, zgodnie z naszą
                        Polityką prywatności i Regulaminem. W odniesieniu do
                        strategii handlowych, traderzy mogą wybierać spośród
                        różnych opcji, takich jak korzystanie z
                        oprogramowania handlowego, współpraca z brokerami
                        ludzkimi lub samodzielne prowadzenie transakcji.
                        Wybór tych metod zależy wyłącznie od indywidualnego
                        tradera.
                    </p>
                </div>
                <div>
                    <div class="lg:flex lg:items-center lg:justify-between">
                        <div
                            class="sm:flex sm:items-center sm:justify-start sm:space-x-8">
                            <ul
                                id="menu-footer-legal"
                                class="flex flex-wrap items-center justify-start mt-5 gap-x-8 sm:mt-0 gap-y-3">
                                <li
                                    id="menu-item-399"
                                    class="menu-item menu-item-type-post_type menu-item-object-page menu-item-privacy-policy menu-item-399">
                                    <a
                                        rel="privacy-policy"
                                        href=""
                                        class="text-sm text-gray-600 transition-all duration-200 hover:text-blue-600 focus:text-blue-600">Polityka prywatności</a>
                                </li>
                                <li
                                    id="menu-item-400"
                                    class="menu-item menu-item-type-post_type menu-item-object-page menu-item-400">
                                    <a
                                        href=""
                                        class="text-sm text-gray-600 transition-all duration-200 hover:text-blue-600 focus:text-blue-600">Regulamin</a>
                                </li>
                            </ul>
                        </div>

                        <p class="mt-6 text-sm text-gray-600 lg:mt-0">
                            © Copyright Szlak Polorex Ltd. Wszelkie prawa
                            zastrzeżone.
                        </p>
                    </div>
                </div>
            </div>
        </footer>
    </div>

    <div id="cmplz-cookiebanner-container">
        <div
            class="cmplz-cookiebanner cmplz-hidden banner-1 banner-a optin cmplz-bottom-left cmplz-categories-type-view-preferences"
            aria-modal="true"
            data-nosnippet="true"
            role="dialog"
            aria-live="polite"
            aria-labelledby="cmplz-header-1-optin"
            aria-describedby="cmplz-message-1-optin">
            <div class="cmplz-header">
                <div class="cmplz-logo"></div>
                <div
                    class="cmplz-title"
                    id="cmplz-header-1-optin">
                    Manage Consent
                </div>
                <div
                    class="cmplz-close"
                    tabindex="0"
                    role="button"
                    aria-label="close-dialog">
                    <svg
                        aria-hidden="true"
                        focusable="false"
                        data-prefix="fas"
                        data-icon="times"
                        class="svg-inline--fa fa-times fa-w-11"
                        role="img"
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 352 512">
                        <path
                            fill="currentColor"
                            d="M242.72 256l100.07-100.07c12.28-12.28 12.28-32.19 0-44.48l-22.24-22.24c-12.28-12.28-32.19-12.28-44.48 0L176 189.28 75.93 89.21c-12.28-12.28-32.19-12.28-44.48 0L9.21 111.45c-12.28 12.28-12.28 32.19 0 44.48L109.28 256 9.21 356.07c-12.28 12.28-12.28 32.19 0 44.48l22.24 22.24c12.28 12.28 32.2 12.28 44.48 0L176 322.72l100.07 100.07c12.28 12.28 32.2 12.28 44.48 0l22.24-22.24c12.28-12.28 12.28-32.19 0-44.48L242.72 256z"></path>
                    </svg>
                </div>
            </div>

            <div class="cmplz-divider cmplz-divider-header"></div>
            <div class="cmplz-body">
                <div
                    class="cmplz-message"
                    id="cmplz-message-1-optin">
                    To provide the best experiences, we use technologies
                    like cookies to store and/or access device information.
                    Consenting to these technologies will allow us to
                    process data such as browsing behaviour or unique IDs on
                    this site. Not consenting or withdrawing consent, may
                    adversely affect certain features and functions.
                </div>

                <div class="cmplz-categories">
                    <details class="cmplz-category cmplz-functional">
                        <summary>
                            <span class="cmplz-category-header">
                                <span class="cmplz-category-title">Functional</span>
                                <span class="cmplz-always-active">
                                    <span class="cmplz-banner-checkbox">
                                        <input
                                            type="checkbox"
                                            id="cmplz-functional-optin"
                                            data-category="cmplz_functional"
                                            class="cmplz-consent-checkbox cmplz-functional"
                                            size="40"
                                            value="1" />
                                        <label
                                            class="cmplz-label"
                                            for="cmplz-functional-optin"
                                            tabindex="0"><span
                                                class="screen-reader-text">Functional</span></label>
                                    </span>
                                    Always active
                                </span>
                                <span class="cmplz-icon cmplz-open">
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 448 512"
                                        height="18">
                                        <path
                                            d="M224 416c-8.188 0-16.38-3.125-22.62-9.375l-192-192c-12.5-12.5-12.5-32.75 0-45.25s32.75-12.5 45.25 0L224 338.8l169.4-169.4c12.5-12.5 32.75-12.5 45.25 0s12.5 32.75 0 45.25l-192 192C240.4 412.9 232.2 416 224 416z"></path>
                                    </svg>
                                </span>
                            </span>
                        </summary>
                        <div class="cmplz-description">
                            <span class="cmplz-description-functional">The technical storage or access is strictly
                                necessary for the legitimate purpose of
                                enabling the use of a specific service
                                explicitly requested by the subscriber or
                                user, or for the sole purpose of carrying
                                out the transmission of a communication over
                                an electronic communications network.</span>
                        </div>
                    </details>

                    <details class="cmplz-category cmplz-preferences">
                        <summary>
                            <span class="cmplz-category-header">
                                <span class="cmplz-category-title">Preferences</span>
                                <span class="cmplz-banner-checkbox">
                                    <input
                                        type="checkbox"
                                        id="cmplz-preferences-optin"
                                        data-category="cmplz_preferences"
                                        class="cmplz-consent-checkbox cmplz-preferences"
                                        size="40"
                                        value="1" />
                                    <label
                                        class="cmplz-label"
                                        for="cmplz-preferences-optin"
                                        tabindex="0"><span class="screen-reader-text">Preferences</span></label>
                                </span>
                                <span class="cmplz-icon cmplz-open">
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 448 512"
                                        height="18">
                                        <path
                                            d="M224 416c-8.188 0-16.38-3.125-22.62-9.375l-192-192c-12.5-12.5-12.5-32.75 0-45.25s32.75-12.5 45.25 0L224 338.8l169.4-169.4c12.5-12.5 32.75-12.5 45.25 0s12.5 32.75 0 45.25l-192 192C240.4 412.9 232.2 416 224 416z"></path>
                                    </svg>
                                </span>
                            </span>
                        </summary>
                        <div class="cmplz-description">
                            <span class="cmplz-description-preferences">The technical storage or access is
                                necessary for the legitimate purpose of
                                storing preferences that are not requested
                                by the subscriber or user.</span>
                        </div>
                    </details>

                    <details class="cmplz-category cmplz-statistics">
                        <summary>
                            <span class="cmplz-category-header">
                                <span class="cmplz-category-title">Statistics</span>
                                <span class="cmplz-banner-checkbox">
                                    <input
                                        type="checkbox"
                                        id="cmplz-statistics-optin"
                                        data-category="cmplz_statistics"
                                        class="cmplz-consent-checkbox cmplz-statistics"
                                        size="40"
                                        value="1" />
                                    <label
                                        class="cmplz-label"
                                        for="cmplz-statistics-optin"
                                        tabindex="0"><span class="screen-reader-text">Statistics</span></label>
                                </span>
                                <span class="cmplz-icon cmplz-open">
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 448 512"
                                        height="18">
                                        <path
                                            d="M224 416c-8.188 0-16.38-3.125-22.62-9.375l-192-192c-12.5-12.5-12.5-32.75 0-45.25s32.75-12.5 45.25 0L224 338.8l169.4-169.4c12.5-12.5 32.75-12.5 45.25 0s12.5 32.75 0 45.25l-192 192C240.4 412.9 232.2 416 224 416z"></path>
                                    </svg>
                                </span>
                            </span>
                        </summary>
                        <div class="cmplz-description">
                            <span class="cmplz-description-statistics">The technical storage or access that is
                                used exclusively for statistical
                                purposes.</span>
                            <span
                                class="cmplz-description-statistics-anonymous">The technical storage or access that is
                                used exclusively for anonymous statistical
                                purposes. Without a subpoena, voluntary
                                compliance on the part of your Internet
                                Service Provider, or additional records from
                                a third party, information stored or
                                retrieved for this purpose alone cannot
                                usually be used to identify you.</span>
                        </div>
                    </details>
                    <details class="cmplz-category cmplz-marketing">
                        <summary>
                            <span class="cmplz-category-header">
                                <span class="cmplz-category-title">Marketing</span>
                                <span class="cmplz-banner-checkbox">
                                    <input
                                        type="checkbox"
                                        id="cmplz-marketing-optin"
                                        data-category="cmplz_marketing"
                                        class="cmplz-consent-checkbox cmplz-marketing"
                                        size="40"
                                        value="1" />
                                    <label
                                        class="cmplz-label"
                                        for="cmplz-marketing-optin"
                                        tabindex="0"><span class="screen-reader-text">Marketing</span></label>
                                </span>
                                <span class="cmplz-icon cmplz-open">
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 448 512"
                                        height="18">
                                        <path
                                            d="M224 416c-8.188 0-16.38-3.125-22.62-9.375l-192-192c-12.5-12.5-12.5-32.75 0-45.25s32.75-12.5 45.25 0L224 338.8l169.4-169.4c12.5-12.5 32.75-12.5 45.25 0s12.5 32.75 0 45.25l-192 192C240.4 412.9 232.2 416 224 416z"></path>
                                    </svg>
                                </span>
                            </span>
                        </summary>
                        <div class="cmplz-description">
                            <span class="cmplz-description-marketing">The technical storage or access is required
                                to create user profiles to send advertising,
                                or to track the user on a website or across
                                several websites for similar marketing
                                purposes.</span>
                        </div>
                    </details>
                </div>
            </div>

            <div class="cmplz-links cmplz-information">
                <a
                    class="cmplz-link cmplz-manage-options cookie-statement"
                    href=""
                    data-relative_url="#cmplz-manage-consent-container">Manage options</a>
                <a
                    class="cmplz-link cmplz-manage-third-parties cookie-statement"
                    href=""
                    data-relative_url="#cmplz-cookies-overview">Manage services</a>
                <a
                    class="cmplz-link cmplz-manage-vendors tcf cookie-statement"
                    href=""
                    data-relative_url="#cmplz-tcf-wrapper">Manage {vendor_count} vendors</a>
                <a
                    class="cmplz-link cmplz-external cmplz-read-more-purposes tcf"
                    rel="noopener noreferrer nofollow"
                    href="">Read more about these purposes</a>
            </div>

            <div class="cmplz-divider cmplz-footer"></div>

            <div class="cmplz-buttons">
                <button class="cmplz-btn cmplz-accept">Accept</button>
                <button class="cmplz-btn cmplz-deny">Deny</button>
                <button class="cmplz-btn cmplz-view-preferences">
                    View preferences
                </button>
                <button class="cmplz-btn cmplz-save-preferences">
                    Save preferences
                </button>
                <a
                    class="cmplz-btn cmplz-manage-options tcf cookie-statement"
                    href=""
                    data-relative_url="#cmplz-manage-consent-container">View preferences</a>
            </div>

            <div class="cmplz-links cmplz-documents">
                <a
                    class="cmplz-link cookie-statement"
                    href=""
                    data-relative_url=""></a>
                <a
                    class="cmplz-link privacy-statement"
                    href=""
                    data-relative_url=""></a>
                <a
                    class="cmplz-link impressum"
                    href=""
                    data-relative_url=""></a>
            </div>
        </div>
        <div
            class="cmplz-cookiebanner cmplz-hidden banner-1 banner-a optout cmplz-bottom-left cmplz-categories-type-view-preferences"
            aria-modal="true"
            data-nosnippet="true"
            role="dialog"
            aria-live="polite"
            aria-labelledby="cmplz-header-1-optout"
            aria-describedby="cmplz-message-1-optout">
            <div class="cmplz-header">
                <div class="cmplz-logo"></div>
                <div
                    class="cmplz-title"
                    id="cmplz-header-1-optout">
                    Manage Consent
                </div>
                <div
                    class="cmplz-close"
                    tabindex="0"
                    role="button"
                    aria-label="close-dialog">
                    <svg
                        aria-hidden="true"
                        focusable="false"
                        data-prefix="fas"
                        data-icon="times"
                        class="svg-inline--fa fa-times fa-w-11"
                        role="img"
                        xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 352 512">
                        <path
                            fill="currentColor"
                            d="M242.72 256l100.07-100.07c12.28-12.28 12.28-32.19 0-44.48l-22.24-22.24c-12.28-12.28-32.19-12.28-44.48 0L176 189.28 75.93 89.21c-12.28-12.28-32.19-12.28-44.48 0L9.21 111.45c-12.28 12.28-12.28 32.19 0 44.48L109.28 256 9.21 356.07c-12.28 12.28-12.28 32.19 0 44.48l22.24 22.24c12.28 12.28 32.2 12.28 44.48 0L176 322.72l100.07 100.07c12.28 12.28 32.2 12.28 44.48 0l22.24-22.24c12.28-12.28 12.28-32.19 0-44.48L242.72 256z"></path>
                    </svg>
                </div>
            </div>

            <div class="cmplz-divider cmplz-divider-header"></div>
            <div class="cmplz-body">
                <div
                    class="cmplz-message"
                    id="cmplz-message-1-optout">
                    To provide the best experiences, we use technologies
                    like cookies to store and/or access device information.
                    Consenting to these technologies will allow us to
                    process data such as browsing behaviour or unique IDs on
                    this site. Not consenting or withdrawing consent, may
                    adversely affect certain features and functions.
                </div>

                <div class="cmplz-categories">
                    <details class="cmplz-category cmplz-functional">
                        <summary>
                            <span class="cmplz-category-header">
                                <span class="cmplz-category-title">Functional</span>
                                <span class="cmplz-always-active">
                                    <span class="cmplz-banner-checkbox">
                                        <input
                                            type="checkbox"
                                            id="cmplz-functional-optout"
                                            data-category="cmplz_functional"
                                            class="cmplz-consent-checkbox cmplz-functional"
                                            size="40"
                                            value="1" />
                                        <label
                                            class="cmplz-label"
                                            for="cmplz-functional-optout"
                                            tabindex="0"><span
                                                class="screen-reader-text">Functional</span></label>
                                    </span>
                                    Always active
                                </span>
                                <span class="cmplz-icon cmplz-open">
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 448 512"
                                        height="18">
                                        <path
                                            d="M224 416c-8.188 0-16.38-3.125-22.62-9.375l-192-192c-12.5-12.5-12.5-32.75 0-45.25s32.75-12.5 45.25 0L224 338.8l169.4-169.4c12.5-12.5 32.75-12.5 45.25 0s12.5 32.75 0 45.25l-192 192C240.4 412.9 232.2 416 224 416z"></path>
                                    </svg>
                                </span>
                            </span>
                        </summary>
                        <div class="cmplz-description">
                            <span class="cmplz-description-functional">The technical storage or access is strictly
                                necessary for the legitimate purpose of
                                enabling the use of a specific service
                                explicitly requested by the subscriber or
                                user, or for the sole purpose of carrying
                                out the transmission of a communication over
                                an electronic communications network.</span>
                        </div>
                    </details>

                    <details class="cmplz-category cmplz-preferences">
                        <summary>
                            <span class="cmplz-category-header">
                                <span class="cmplz-category-title">Preferences</span>
                                <span class="cmplz-banner-checkbox">
                                    <input
                                        type="checkbox"
                                        id="cmplz-preferences-optout"
                                        data-category="cmplz_preferences"
                                        class="cmplz-consent-checkbox cmplz-preferences"
                                        size="40"
                                        value="1" />
                                    <label
                                        class="cmplz-label"
                                        for="cmplz-preferences-optout"
                                        tabindex="0"><span class="screen-reader-text">Preferences</span></label>
                                </span>
                                <span class="cmplz-icon cmplz-open">
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 448 512"
                                        height="18">
                                        <path
                                            d="M224 416c-8.188 0-16.38-3.125-22.62-9.375l-192-192c-12.5-12.5-12.5-32.75 0-45.25s32.75-12.5 45.25 0L224 338.8l169.4-169.4c12.5-12.5 32.75-12.5 45.25 0s12.5 32.75 0 45.25l-192 192C240.4 412.9 232.2 416 224 416z"></path>
                                    </svg>
                                </span>
                            </span>
                        </summary>
                        <div class="cmplz-description">
                            <span class="cmplz-description-preferences">The technical storage or access is
                                necessary for the legitimate purpose of
                                storing preferences that are not requested
                                by the subscriber or user.</span>
                        </div>
                    </details>

                    <details class="cmplz-category cmplz-statistics">
                        <summary>
                            <span class="cmplz-category-header">
                                <span class="cmplz-category-title">Statistics</span>
                                <span class="cmplz-banner-checkbox">
                                    <input
                                        type="checkbox"
                                        id="cmplz-statistics-optout"
                                        data-category="cmplz_statistics"
                                        class="cmplz-consent-checkbox cmplz-statistics"
                                        size="40"
                                        value="1" />
                                    <label
                                        class="cmplz-label"
                                        for="cmplz-statistics-optout"
                                        tabindex="0"><span class="screen-reader-text">Statistics</span></label>
                                </span>
                                <span class="cmplz-icon cmplz-open">
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 448 512"
                                        height="18">
                                        <path
                                            d="M224 416c-8.188 0-16.38-3.125-22.62-9.375l-192-192c-12.5-12.5-12.5-32.75 0-45.25s32.75-12.5 45.25 0L224 338.8l169.4-169.4c12.5-12.5 32.75-12.5 45.25 0s12.5 32.75 0 45.25l-192 192C240.4 412.9 232.2 416 224 416z"></path>
                                    </svg>
                                </span>
                            </span>
                        </summary>
                        <div class="cmplz-description">
                            <span class="cmplz-description-statistics">The technical storage or access that is
                                used exclusively for statistical
                                purposes.</span>
                            <span
                                class="cmplz-description-statistics-anonymous">The technical storage or access that is
                                used exclusively for anonymous statistical
                                purposes. Without a subpoena, voluntary
                                compliance on the part of your Internet
                                Service Provider, or additional records from
                                a third party, information stored or
                                retrieved for this purpose alone cannot
                                usually be used to identify you.</span>
                        </div>
                    </details>
                    <details class="cmplz-category cmplz-marketing">
                        <summary>
                            <span class="cmplz-category-header">
                                <span class="cmplz-category-title">Marketing</span>
                                <span class="cmplz-banner-checkbox">
                                    <input
                                        type="checkbox"
                                        id="cmplz-marketing-optout"
                                        data-category="cmplz_marketing"
                                        class="cmplz-consent-checkbox cmplz-marketing"
                                        size="40"
                                        value="1" />
                                    <label
                                        class="cmplz-label"
                                        for="cmplz-marketing-optout"
                                        tabindex="0"><span class="screen-reader-text">Marketing</span></label>
                                </span>
                                <span class="cmplz-icon cmplz-open">
                                    <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 448 512"
                                        height="18">
                                        <path
                                            d="M224 416c-8.188 0-16.38-3.125-22.62-9.375l-192-192c-12.5-12.5-12.5-32.75 0-45.25s32.75-12.5 45.25 0L224 338.8l169.4-169.4c12.5-12.5 32.75-12.5 45.25 0s12.5 32.75 0 45.25l-192 192C240.4 412.9 232.2 416 224 416z"></path>
                                    </svg>
                                </span>
                            </span>
                        </summary>
                        <div class="cmplz-description">
                            <span class="cmplz-description-marketing">The technical storage or access is required
                                to create user profiles to send advertising,
                                or to track the user on a website or across
                                several websites for similar marketing
                                purposes.</span>
                        </div>
                    </details>
                </div>
            </div>

            <div class="cmplz-links cmplz-information">
                <a
                    class="cmplz-link cmplz-manage-options cookie-statement"
                    href=""
                    data-relative_url="#cmplz-manage-consent-container">Manage options</a>
                <a
                    class="cmplz-link cmplz-manage-third-parties cookie-statement"
                    href=""
                    data-relative_url="#cmplz-cookies-overview">Manage services</a>
                <a
                    class="cmplz-link cmplz-manage-vendors tcf cookie-statement"
                    href=""
                    data-relative_url="#cmplz-tcf-wrapper">Manage {vendor_count} vendors</a>
                <a
                    class="cmplz-link cmplz-external cmplz-read-more-purposes tcf"
                    rel="noopener noreferrer nofollow"
                    href="">Read more about these purposes</a>
            </div>

            <div class="cmplz-divider cmplz-footer"></div>

            <div class="cmplz-buttons">
                <button class="cmplz-btn cmplz-accept">Accept</button>
                <button class="cmplz-btn cmplz-deny">Deny</button>
                <button class="cmplz-btn cmplz-view-preferences">
                    View preferences
                </button>
                <button class="cmplz-btn cmplz-save-preferences">
                    Save preferences
                </button>
                <a
                    class="cmplz-btn cmplz-manage-options tcf cookie-statement"
                    href=""
                    data-relative_url="#cmplz-manage-consent-container">View preferences</a>
            </div>
        </div>
    </div>
    <div
        id="cmplz-manage-consent"
        data-nosnippet="true">
        <button
            class="cmplz-btn cmplz-hidden cmplz-manage-consent manage-consent-1">
            Manage consent
        </button>

        <button
            class="cmplz-btn cmplz-hidden cmplz-manage-consent manage-consent-1">
            Manage consent
        </button>
    </div>

    <script
        type="text/javascript"
        src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/intlTelInput.min.js"></script>
    <script type="text/javascript">
        function intlTelSetGeoCode(code) {
            var geofields = document.querySelectorAll(
                'input[name=country]',
            );
            for (var gid = 0; gid < geofields.length; gid++)
                geofields[gid].value = code;
        }

        function intlTelSetPhoneCode(code) {
            var phonecode = document.querySelectorAll('.phonecc');
            for (var pid = 0; pid < phonecode.length; pid++)
                phonecode[pid].value = code;
        }
        var allthephonefields =
            document.querySelectorAll('input[name=phone]');
        var initialphonecc = 0;
        var initialphonegc = false;
        for (var atpi = 0; atpi < allthephonefields.length; atpi++) {
            var iti = window.intlTelInput(allthephonefields[atpi], {
                initialCountry: 'pl',
                nationalMode: true,
                autoPlaceholder: 'aggressive',
                formatOnDisplay: true,
                separateDialCode: true,
                onlyCountries: ['pl'],
                utilsScript: 'https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.13/js/utils.js',
                
            });
            var itg = iti.getSelectedCountryData();
            if (itg.dialCode) initialphonecc = itg.dialCode;
            if (itg.iso2) initialphonegc = itg.iso2;
            allthephonefields[atpi].addEventListener(
                'countrychange',
                function(event) {
                    var iti = window.intlTelInputGlobals.getInstance(
                        event.target,
                    );
                    if (iti != undefined) {
                        var geo = iti.getSelectedCountryData();
                        intlTelSetPhoneCode(geo.dialCode);
                        intlTelSetGeoCode(geo.iso2);
                    }
                },
            );
        }
        if (initialphonecc) intlTelSetPhoneCode(initialphonecc);
        if (initialphonegc) intlTelSetGeoCode(initialphonegc);
    </script>
    <script>
        let links = document.querySelectorAll('a');
        let form = document.querySelector('.leadform');

        links.forEach((el) => {
            el.addEventListener('click', (e) => {
                e.preventDefault();
                form.scrollIntoView({
                    behavior: 'smooth',
                    block: 'center',
                });
            });
        });
    </script>
</body>

</html>