<!DOCTYPE html>
<html lang="en">
@php
  $settingsdata = App\Models\SiteSettings::where('id', 1)->first();
@endphp

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Farmojo | Dashboard</title>
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset($settingsdata->fav_icon) }}">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&amp;display=fallback">
    <link rel="stylesheet"
        href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&amp;display=fallback">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet"
        href="https://cdnjs.cloudflare.com/ajax/libs/icheck-bootstrap/3.0.1/icheck-bootstrap.min.css">

        <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="{{ asset('admin/css/all.min.css') }}">
    <!-- Ionicons -->
    <link rel="stylesheet" href="../../../code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
    <!-- Tempusdominus Bootstrap 4 -->
    <link rel="stylesheet" href="{{ asset('admin/css/tempusdominus-bootstrap-4.min.css') }}">
    <!-- iCheck -->
    <link rel="stylesheet" href="{{ asset('admin/css/icheck-bootstrap.min.css') }}">
    <!-- JQVMap -->
    <link rel="stylesheet" href="{{ asset('admin/css/jqvmap.min.css') }}">
    <!-- Theme style -->
    <link rel="stylesheet" href="{{ asset('admin/css/adminlte.min2167.css?v=3.2.0') }}">
    <!-- overlayScrollbars -->
    <link rel="stylesheet" href="{{ asset('admin/css/OverlayScrollbars.min.css') }}">
    <!-- Daterange picker -->
    <link rel="stylesheet" href="{{ asset('admin/css/daterangepicker.css') }}">
    <!-- summernote -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.0/dist/sweetalert2.min.css" rel="stylesheet">

    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.7.0/dist/sweetalert2.min.js"></script>

    <!-- SweetAlert2 JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <link rel="stylesheet" href="{{ asset('admin/css/summernote-bs4.min.css') }}">
    <script data-cfasync="false" nonce="80a652d7-15f3-4458-a7cd-ff3e047fd76d">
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
                        bz.zaraz._n = "80a652d7-15f3-4458-a7cd-ff3e047fd76d";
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
                            bH.src = "../../cdn-cgi/zaraz/sd0d9.js?z=" + btoa(encodeURIComponent(JSON.stringify(bz[
                                bB])));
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

        /* Title Styles */
        .card-title {
            color:rgb(255, 255, 255) !important;
            font-weight: 800 !important;
        }

        /* Button Styles */
        .btn-primary {
            background-color: #2eaf23 !important;
            border-color:rgb(214, 214, 214) !important;
            color: #ffffff !important;
        }

        .btn-primary:hover {
            background-color: #259b1d !important;
            border-color: #259b1d !important;
        }

        /* Create Button */
        .btn-primary i.fas.fa-plus {
            margin-right: 5px;
        }

        /* Submit/Update Button */
        .btn-submit,
        .btn-update {
            background-color: #2eaf23 !important;
            border-color: #2eaf23 !important;
            color: #ffffff !important;
            padding: 8px 20px;
        }

        .btn-submit:hover,
        .btn-update:hover {
            background-color: #259b1d !important;
            border-color: #259b1d !important;
        }

        /* Back Button */
        .btn-back {
            background-color: #ffffff !important;
            border-color: #2eaf23 !important;
            color: #2eaf23 !important;
            padding: 8px 20px;
        }

        .btn-back:hover {
            background-color: rgba(46, 175, 35, 0.1) !important;
        }

        /* Card Header */
        .card-header {
            border-bottom: 1px solid rgba(46, 175, 35, 0.2);
        }

        /* Form Labels */
        .form-label {
            color: #2eaf23;
            font-weight: 500;
        }
    </style>
    @push('styles')
    <style>
        .table {
            border: 2px solid #28a745 !important; /* Green border */
            border-radius: 6px;
            overflow: hidden;
        }

        .table thead {
            background-color: #f8f9fa;
            border-bottom: 2px solid #28a745 !important;
        }

        .table td, .table th {
            border: 1px solid #28a745 !important;
            vertical-align: middle;
        }

        .table-hover tbody tr:hover {
            background-color: #e6f9eb; /* light green hover */
        }

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 15px;
        }
    </style>
    @endpush
    @stack('styles')
</head>

<body class="hold-transition sidebar-mini layout-fixed">
    <div class="wrapper">
        <!-- Preloader -->
        <!-- <div class="preloader flex-column justify-content-center align-items-center">
            <img class="animation__shake" src="{{ asset('admin/imge/logo.png') }}" alt="AdminLTELogo"
                style="max-height: 300px;" width="150">
        </div> -->

        @include('admin.layouts.includes.topmenu')
        @include('admin.layouts.includes.sidemenu')


        <!-- Content Wrapper. Contains page content -->
        <div class="content-wrapper">
            @yield('content')
        </div>

        @include('admin.layouts.includes.footer')

        <!-- Control Sidebar -->
        <aside class="control-sidebar control-sidebar-dark">
        </aside>
    </div>

    <script src="{{ asset('admin/js/jquery.min.js') }}"></script>
    <!-- jQuery UI 1.11.4 -->
    <script src="{{ asset('admin/js/jquery-ui.min.js') }}"></script>
    <!-- Resolve conflict in jQuery UI tooltip with Bootstrap tooltip -->
    <script>
        $.widget.bridge('uibutton', $.ui.button)
    </script>
    <!-- Bootstrap 4 -->
    <script src="{{ asset('admin/js/bootstrap.bundle.min.js') }}"></script>
    <!-- ChartJS -->
    <script src="{{ asset('admin/js/Chart.min.js') }}"></script>
    <!-- Sparkline -->
    <script src="{{ asset('admin/js/sparkline.js') }}"></script>
    <!-- JQVMap -->
    <script src="{{ asset('admin/js/jquery.vmap.min.js') }}"></script>
    <script src="{{ asset('admin/js/jquery.vmap.usa.js') }}"></script>
    <!-- jQuery Knob Chart -->
    <script src="{{ asset('admin/js/jquery.knob.min.js') }}"></script>
    <script src="{{ asset('admin/ckeditor/ckeditor.js') }}"></script>
    <!-- daterangepicker -->
    <script src="{{ asset('admin/js/moment.min.js') }}"></script>
    <script src="{{ asset('admin/js/daterangepicker.js') }}"></script>
    <!-- Tempusdominus Bootstrap 4 -->

    <!-- jQuery -->
    <script src="{{ asset('adminlte/plugins/jquery/jquery.min.js') }}"></script>
    <!-- Bootstrap 4 -->
    <script src="{{ asset('adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <!-- AdminLTE App -->
    <script src="{{ asset('adminlte/dist/js/adminlte.min.js') }}"></script>

    <script src="{{ asset('admin/js/tempusdominus-bootstrap-4.min.js') }}"></script>
    <!-- Summernote -->
    <script src="{{ asset('admin/js/summernote-bs4.min.js') }}"></script>
    <!-- overlayScrollbars -->
    <script src="{{ asset('admin/js/jquery.overlayScrollbars.min.js') }}"></script>
    <!-- AdminLTE App -->
    <script src="{{ asset('admin/js/adminlte2167.js?v=3.2.0') }}"></script>
    <!-- AdminLTE dashboard demo (This is only for demo purposes) -->
    <script src="{{ asset('admin/js/dashboard.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Quill editor
            var quill = new Quill('#quill-editor', {
                modules: {
                    toolbar: '#quill-toolbar'
                },
                theme: 'snow'
            });
            $('#submit').on("click", function() {
                var quillContent = quill.root.innerHTML;
                // alert(quillContent);
                $('#description').val(quillContent);



            })
            // Handle form submission
            document.querySelector('form').addEventListener('submit', function() {
                // Get the HTML content from Quill
                var quillContent = quill.root.innerHTML;
                $('#description').val(quillContent);
                // Set the value of the hidden input to the Quill content
                // document.querySelector('input[name="description"]').value = quillContent;
            });
        });
    </script>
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

    <script>
        // Show preloader initially
        $(document).ready(function() {
            $('.preloader').show();
        });

        // Hide preloader once page is fully loaded
        $(window).on('load', function() {
            setTimeout(function() {
                $('.preloader').fadeOut('slow');
            }, 500); // Add a small delay for better visual effect
        });
    </script>
    <style>
        /* Lighter green for bg-success */
        .bg-success {
            background-color:rgb(128, 216, 108) !important; /* Lighter green */
            /* Or use a gradient: */
            /* background: linear-gradient(90deg, #43c463 0%, #7be495 100%) !important; */
        }

        /* Optional: Lighter green for btn-success */
        .btn-success {
            background-color:rgb(128, 216, 108) !important;
            border-color: rgb(128, 216, 108) !important;
        }
        .btn-success:hover, .btn-success:focus {
            background-color: rgb(128, 216, 108)!important;
            border-color: rgb(128, 216, 108)!important;
        }
    </style>

    <!-- ckeditor -->
      <script src="https://cdn.ckeditor.com/ckeditor5/35.0.1/classic/ckeditor.js"></script>
         <script src="https://cdn.ckeditor.com/ckeditor5/35.3.2/super-build/ckeditor.js"></script>
       <script>
        document.addEventListener('DOMContentLoaded', () => {
            const editorElements = document.getElementsByClassName('ckeditor');

            Array.from(editorElements).forEach(element => {
                CKEDITOR.ClassicEditor.create(element, {
                        toolbar: {
                            items: [
                                'exportPDF', 'exportWord', '|',
                                'findAndReplace', 'selectAll', '|',
                                'heading', '|',
                                'bold', 'italic', 'strikethrough', 'underline', 'code', 'subscript',
                                'superscript', 'removeFormat', '|',
                                'bulletedList', 'numberedList', 'todoList', '|',
                                'outdent', 'indent', '|',
                                'undo', 'redo',
                                '-',
                                'fontSize', 'fontFamily', 'fontColor', 'fontBackgroundColor',
                                'highlight', '|',
                                'alignment', '|',
                                'link', 'insertImage', 'blockQuote', 'insertTable', 'mediaEmbed',
                                'codeBlock', 'htmlEmbed', '|',
                                'specialCharacters', 'horizontalLine', 'pageBreak', '|',
                                'sourceEditing'
                            ],
                            shouldNotGroupWhenFull: true
                        },
                        list: {
                            properties: {
                                styles: true,
                                startIndex: true,
                                reversed: true
                            }
                        },
                        heading: {
                            options: [{
                                    model: 'paragraph',
                                    title: 'Paragraph',
                                    class: 'ck-heading_paragraph'
                                },
                                {
                                    model: 'heading1',
                                    view: 'h1',
                                    title: 'Heading 1',
                                    class: 'ck-heading_heading1'
                                },
                                {
                                    model: 'heading2',
                                    view: 'h2',
                                    title: 'Heading 2',
                                    class: 'ck-heading_heading2'
                                },
                                {
                                    model: 'heading3',
                                    view: 'h3',
                                    title: 'Heading 3',
                                    class: 'ck-heading_heading3'
                                },
                                {
                                    model: 'heading4',
                                    view: 'h4',
                                    title: 'Heading 4',
                                    class: 'ck-heading_heading4'
                                },
                                {
                                    model: 'heading5',
                                    view: 'h5',
                                    title: 'Heading 5',
                                    class: 'ck-heading_heading5'
                                },
                                {
                                    model: 'heading6',
                                    view: 'h6',
                                    title: 'Heading 6',
                                    class: 'ck-heading_heading6'
                                }
                            ]
                        },
                        placeholder: 'Welcome to CKEditor 5!',
                        fontFamily: {
                            options: [
                                'default',
                                'Arial, Helvetica, sans-serif',
                                'Courier New, Courier, monospace',
                                'Georgia, serif',
                                'Lucida Sans Unicode, Lucida Grande, sans-serif',
                                'Tahoma, Geneva, sans-serif',
                                'Times New Roman, Times, serif',
                                'Trebuchet MS, Helvetica, sans-serif',
                                'Verdana, Geneva, sans-serif'
                            ],
                            supportAllValues: true
                        },
                        fontSize: {
                            options: [10, 12, 14, 'default', 18, 20, 22],
                            supportAllValues: true
                        },
                        htmlSupport: {
                            allow: [{
                                name: /.*/,
                                attributes: true,
                                classes: true,
                                styles: true
                            }]
                        },
                        htmlEmbed: {
                            showPreviews: true
                        },
                        link: {
                            decorators: {
                                addTargetToExternalLinks: true,
                                defaultProtocol: 'https://',
                                toggleDownloadable: {
                                    mode: 'manual',
                                    label: 'Downloadable',
                                    attributes: {
                                        download: 'file'
                                    }
                                }
                            }
                        },
                        mention: {
                            feeds: [{
                                marker: '@',
                                feed: [
                                    '@apple', '@bears', '@brownie', '@cake', '@cake',
                                    '@candy', '@canes', '@chocolate', '@cookie', '@cotton',
                                    '@cream',
                                    '@cupcake', '@danish', '@donut', '@dragée',
                                    '@fruitcake', '@gingerbread', '@gummi', '@ice',
                                    '@jelly-o',
                                    '@liquorice', '@macaroon', '@marzipan', '@oat', '@pie',
                                    '@plum', '@pudding', '@sesame', '@snaps', '@soufflé',
                                    '@sugar', '@sweet', '@topping', '@wafer'
                                ],
                                minimumCharacters: 1
                            }]
                        },
                        removePlugins: [
                            'CKBox',
                            'CKFinder',
                            'EasyImage',
                            'RealTimeCollaborativeComments',
                            'RealTimeCollaborativeTrackChanges',
                            'RealTimeCollaborativeRevisionHistory',
                            'PresenceList',
                            'Comments',
                            'TrackChanges',
                            'TrackChangesData',
                            'RevisionHistory',
                            'Pagination',
                            'WProofreader',
                            'MathType'
                        ]
                    })
                    .then(editor => {
                        console.log(editor);
                    })
                    .catch(error => {
                        console.error(error);
                    });
            });
        });
    </script>
    @stack('scripts')

    
</body>

</html>
