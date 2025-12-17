<!DOCTYPE html>
<html lang="en">
@php
  $settingsdata = App\Models\SiteSettings::where('id', 1)->first();
@endphp
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Farmojo | Login</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset($settingsdata->fav_icon) }}">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&amp;display=fallback">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/icheck-bootstrap/3.0.1/icheck-bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('admin/css/adminlte.min2167.css?v=3.2.0') }}">
    <script data-cfasync="false" nonce="76495cdc-4086-48cf-99a1-fad49cc80e1f">
        try {
            (function(w, d) {
                ! function(bz, bA, bB, bC) {
                    if (bz.zaraz) console.error("zaraz is loaded twice");
                    else {
                        bz[bB] = bz[bB] || {};
                        bz[bB].executed = [];
                        bz.zaraz = {
                            deferred: [],
                            listeners: []
                        };
                        bz.zaraz._v = "5853";
                        bz.zaraz._n = "76495cdc-4086-48cf-99a1-fad49cc80e1f";
                        bz.zaraz.q = [];
                        bz.zaraz._f = function(bD) {
                            return async function() {
                                var bE = Array.prototype.slice.call(arguments);
                                bz.zaraz.q.push({
                                    m: bD,
                                    a: bE
                                })
                            }
                        };
                        for (const bF of ["track", "set", "debug"]) bz.zaraz[bF] = bz.zaraz._f(bF);
                        bz.zaraz.init = () => {
                            var bG = bA.getElementsByTagName(bC)[0],
                                bH = bA.createElement(bC),
                                bI = bA.getElementsByTagName("title")[0];
                            bI && (bz[bB].t = bA.getElementsByTagName("title")[0].text);
                            bz[bB].x = Math.random();
                            bz[bB].w = bz.screen.width;
                            bz[bB].h = bz.screen.height;
                            bz[bB].j = bz.innerHeight;
                            bz[bB].e = bz.innerWidth;
                            bz[bB].l = bz.location.href;
                            bz[bB].r = bA.referrer;
                            bz[bB].k = bz.screen.colorDepth;
                            bz[bB].n = bA.characterSet;
                            bz[bB].o = (new Date).getTimezoneOffset();
                            if (bz.dataLayer)
                                for (const bJ of Object.entries(Object.entries(dataLayer).reduce(((bK, bL) => ({
                                        ...bK[1],
                                        ...bL[1]
                                    })), {}))) zaraz.set(bJ[0], bJ[1], {
                                    scope: "page"
                                });
                            bz[bB].q = [];
                            for (; bz.zaraz.q.length;) {
                                const bM = bz.zaraz.q.shift();
                                bz[bB].q.push(bM)
                            }
                            bH.defer = !0;
                            for (const bN of [localStorage, sessionStorage]) Object.keys(bN || {}).filter((bP => bP
                                .startsWith("_zaraz_"))).forEach((bO => {
                                try {
                                    bz[bB]["z_" + bO.slice(7)] = JSON.parse(bN.getItem(bO))
                                } catch {
                                    bz[bB]["z_" + bO.slice(7)] = bN.getItem(bO)
                                }
                            }));
                            bH.referrerPolicy = "origin";
                            bH.src = "../../../../cdn-cgi/zaraz/sd0d9.js?z=" + btoa(encodeURIComponent(JSON
                                .stringify(bz[bB])));
                            bG.parentNode.insertBefore(bH, bG)
                        };
                        ["complete", "interactive"].includes(bA.readyState) ? zaraz.init() : bz.addEventListener(
                            "DOMContentLoaded", zaraz.init)
                    }
                }(w, d, "zarazData", "script");
                window.zaraz._p = async dq => new Promise((dr => {
                    if (dq) {
                        dq.e && dq.e.forEach((ds => {
                            try {
                                const dt = d.querySelector("script[nonce]"),
                                    du = dt?.nonce || dt?.getAttribute("nonce"),
                                    dv = d.createElement("script");
                                du && (dv.nonce = du);
                                dv.innerHTML = ds;
                                dv.onload = () => {
                                    d.head.removeChild(dv)
                                };
                                d.head.appendChild(dv)
                            } catch (dw) {
                                console.error(`Error executing script: ${ds}\n`, dw)
                            }
                        }));
                        Promise.allSettled((dq.f || []).map((dx => fetch(dx[0], dx[1]))))
                    }
                    dr()
                }));
                zaraz._p({
                    "e": ["(function(w,d){})(window,document)"]
                });
            })(window, document)
        } catch (e) {
            throw fetch("/cdn-cgi/zaraz/t"), e;
        };
    </script>
    <style>
        /* Custom CSS for SweetAlert2 */
        .swal-popup {
            background-color: #f8f9fa;
            /* Light background color */
            border-radius: 10px;
            /* Rounded corners */
            padding: 20px;
            /* Padding for better spacing */
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.2);
            /* Soft shadow */
        }

        .swal-title {
            font-size: 24px;
            /* Larger title font */
            color: #333;
            /* Darker title color */
            font-weight: bold;
            /* Bold title */
        }

        .swal-text {
            font-size: 16px;
            /* Slightly larger text */
            color: #555;
            /* Softer text color */
        }

        .swal-confirm-btn {
            background-color: #28a745;
            /* Green button for confirmation */
            border: none;
            /* Remove border */
            padding: 10px 20px;
            /* Padding for the button */
            border-radius: 5px;
            /* Rounded corners */
            font-size: 16px;
            /* Larger font size for the button text */
            color: #fff;
            /* White text */
        }

        .swal-confirm-btn:hover {
            background-color: #218838;
            /* Darker green on hover */
        }

        .swal-cancel-btn {
            background-color: #dc3545;
            /* Red button for cancel */
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 16px;
            color: #fff;
        }

        .swal-cancel-btn:hover {
            background-color: #c82333;
            /* Darker red on hover */
        }

        .colored-toast.swal2-icon-success {
            background-color: #468422FF !important;
        }

        .colored-toast.swal2-icon-error {
            background-color: #f27474 !important;
        }

        .colored-toast.swal2-icon-warning {
            background-color: #f8bb86 !important;
        }

        .colored-toast.swal2-icon-info {
            background-color: #3fc3ee !important;
        }

        .colored-toast.swal2-icon-question {
            background-color: #87adbd !important;
        }

        .colored-toast .swal2-title {
            color: white;
        }

        .colored-toast .swal2-close {
            color: white;
        }

        .colored-toast .swal2-html-container {
            color: white;
        }
    </style>
</head>

<body class="hold-transition login-page">
    @yield('content')

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('admin/js/adminlte.min2167.js?v=3.2.0') }}"></script>
    <script defer src="https://static.cloudflareinsights.com/beacon.min.js/vcd15cbe7772f49c399c6a5babf22c1241717689176015"
        integrity="sha512-ZpsOmlRQV6y907TI0dKBHq9Md29nnaEIPlkf84rnaERnq6zvWvPUqr2ft8M1aS28oN72PdrCzSjY4U6VaAw1EQ=="
        data-cf-beacon='{"rayId":"94ad4d60dd6ca6da","version":"2025.5.0","serverTiming":{"name":{"cfExtPri":true,"cfEdge":true,"cfOrigin":true,"cfL4":true,"cfSpeedBrain":true,"cfCacheStatus":true}},"token":"2437d112162f4ec4b63c3ca0eb38fb20","b":1}'
        crossorigin="anonymous"></script>
    <script type="text/javascript">
        document.addEventListener('DOMContentLoaded', function() {
            // Select all elements with class 'choices-single'
            const singleSelectElements = document.querySelectorAll(".choices-single");

            // Loop through each element and apply Choices.js
            singleSelectElements.forEach(function(element) {
                new Choices(element);
            });
            new Choices(document.querySelector(".choices-multiple"));
        });
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Check if there's a success message
            const successMessageElement = document.getElementById('success-message');

            if (successMessageElement) {
                const successMessage = successMessageElement.getAttribute('data-message');

                // Display SweetAlert2 toast
                Swal.fire({
                    icon: 'success',
                    title: successMessage,
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000,
                    timerProgressBar: true,
                    didOpen: (toast) => {
                        toast.addEventListener('mouseenter', Swal.stopTimer);
                        toast.addEventListener('mouseleave', Swal.resumeTimer);
                    }
                });
            }
        });
    </script>

    <script type="text/javascript">
        const Toast = Swal.mixin({
            toast: true,
            position: "top-end",
            iconColor: 'white',
            showConfirmButton: false,
            customClass: {
                popup: 'colored-toast',
            },

            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.onmouseenter = Swal.stopTimer;
                toast.onmouseleave = Swal.resumeTimer;
            }
        });
        @if (Session::has('error'))
            Toast.fire({
                icon: "error",
                title: "{{ Session::get('error') }}"
            });
        @endif
        @if (Session::has('success'))
            Toast.fire({
                icon: "success",
                title: "{{ Session::get('success') }}"
            });
        @endif
    </script>
</body>



</html>
