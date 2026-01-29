<!DOCTYPE html>
<html lang="en">

<!-- Mirrored from html.themehour.net/edmate/index-2.html by HTTrack Website Copier/3.x [XR&CO'2014], Wed, 14 Jan 2026 10:44:19 GMT -->
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Title -->
    <title> Edmate Learning Dashboard HTML Template</title>
    <!-- Favicon -->
    <link rel="shortcut icon" href="{{asset('public/admin/assets/images/logo/favicon.png')}}">
    <!-- Bootstrap -->
    <link rel="stylesheet" href="{{asset('public/admin/assets/css/bootstrap.min.css')}}">
    <!-- file upload -->
    <link rel="stylesheet" href="{{asset('public/admin/assets/css/file-upload.css')}}">
    <!-- file upload -->
    <link rel="stylesheet" href="{{asset('public/admin/assets/css/plyr.css')}}">
    <!-- DataTables -->
    <link rel="stylesheet" href="{{asset('public/assets/css/dataTables.dataTables.min.css')}}">
    <!-- full calendar -->
    <link rel="stylesheet" href="{{asset('public/admin/assets/css/full-calendar.css')}}">
    <!-- jquery Ui -->
    <link rel="stylesheet" href="{{asset('public/admin/assets/css/jquery-ui.css')}}">
    <!-- editor quill Ui -->
    <link rel="stylesheet" href="{{asset('public/admin/assets/css/editor-quill.css')}}">
    <!-- apex charts Css -->
    <link rel="stylesheet" href="{{asset('public/admin/assets/css/apexcharts.css')}}">
    <!-- calendar Css -->
    <link rel="stylesheet" href="{{asset('public/admin/assets/css/calendar.css')}}">
    <!-- jvector map Css -->
    <link rel="stylesheet" href="{{asset('public/admin/assets/css/jquery-jvectormap-2.0.5.css')}}">
    <!-- Main css -->
    <link rel="stylesheet" href="{{asset('public/admin/assets/css/main.css')}}">

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">


</head> 
<body>
    
<!--==================== Preloader Start ====================-->
  <div class="preloader">
    <div class="loader"></div>
  </div>
<!--==================== Preloader End ====================-->

<!--==================== Sidebar Overlay End ====================-->
<div class="side-overlay"></div>
<!--==================== Sidebar Overlay End ====================-->


    <!-- ============================ Sidebar Start ============================ -->

    @include('admin.layouts.sidebar')
<!-- ============================ Sidebar End  ============================ -->


    <div class="dashboard-main-wrapper">

        @include('admin.layouts.admin_header')

        @yield('content')
            <div class="dashboard-footer">
                <div class="flex-between flex-wrap gap-16">
                    <p class="text-gray-300 text-13 fw-normal"> &copy; Copyright Edmate 2024, All Right Reserverd</p>
                    <div class="flex-align flex-wrap gap-16">
                        <a href="#" class="text-gray-300 text-13 fw-normal hover-text-main-600 hover-text-decoration-underline">License</a>
                        <a href="#" class="text-gray-300 text-13 fw-normal hover-text-main-600 hover-text-decoration-underline">More Themes</a>
                        <a href="#" class="text-gray-300 text-13 fw-normal hover-text-main-600 hover-text-decoration-underline">Documentation</a>
                        <a href="#" class="text-gray-300 text-13 fw-normal hover-text-main-600 hover-text-decoration-underline">Support</a>
                    </div>
                </div>
            </div>
    </div>
    
        <!-- Jquery js -->
    <script src="{{asset('public/admin/assets/js/jquery-3.7.1.min.js')}}"></script>
    <!-- Bootstrap Bundle Js -->
    <script src="{{asset('public/admin/assets/js/boostrap.bundle.min.js')}}"></script>
    <!-- Phosphor Js -->
    <script src="{{asset('public/admin/assets/js/phosphor-icon.js')}}"></script>
    <!-- file upload -->
    <script src="{{asset('public/admin/assets/js/file-upload.js')}}"></script>
    <!-- file upload -->
    <script src="{{asset('public/admin/assets/js/plyr.js')}}"></script>
    <!-- dataTables -->
    <script src="{{asset('public/assets/js/dataTables.min.js')}}"></script> 
    <!-- full calendar -->
    <script src="{{asset('public/admin/assets/js/full-calendar.js')}}"></script>
    <!-- jQuery UI -->
    <script src="{{asset('public/admin/assets/js/jquery-ui.js')}}"></script>
    <!-- jQuery UI -->
    <script src="{{asset('public/admin/assets/js/editor-quill.js')}}"></script>
    <!-- apex charts -->
    <script src="{{asset('public/admin/assets/js/apexcharts.min.js')}}"></script>
    <!-- jvectormap Js -->
    <script src="{{asset('public/admin/assets/js/jquery-jvectormap-2.0.5.min.js')}}"></script>
    <!-- jvectormap world Js -->
    <script src="{{asset('public/admin/assets/js/jquery-jvectormap-world-mill-en.js')}}"></script>

    <!-- main js -->
    <script src="{{asset('public/admin/assets/js/main.js')}}"></script>


    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>

    <script>
        
        // ============================ Donut Chart Start ==========================
        var options = {
            series: [65.2, 25, 9.8],
            chart: {
                height: 200,
                type: 'donut',
            },
            colors: ['#3D7FF9', '#27CFA7', '#FA902F'],
            enabled: true, // Enable data labels
            formatter: function (val, opts) {
                return opts.w.config.series[opts.seriesIndex] + '%';
            },
            dropShadow: {
                enabled: false
            },
            plotOptions: {
                pie: {
                    donut: {
                        size: '55%' // Fixed slice width
                    }
                }
            },
            responsive: [{
                breakpoint: 480,
                options: {
                    chart: {
                        width: 200
                    },
                    legend: {
                        show: false
                    }
                }
            }],
            legend: {
                position: 'right',
                offsetY: 0,
                height: 230,
                show: false
            }
        };

        var chart = new ApexCharts(document.querySelector("#activityDonutChart"), options);
        chart.render();
        // ============================ Donut Chart End ==========================

        // ============================ Hour Spent Chart Start ==========================
        var options = {
            series: [{
                name: 'Study',
                data: [44, 55, 41, 50, 36, 43, 50, 44, 55, 41, 50, 36]
            }, {
                name: 'Exam',
                data: [26, 23, 20, 40, 32, 27, 30, 26, 23, 20, 40, 32]
            }],
            colors: ['#27CFA7', '#A9ECDC'],
            chart: {
                type: 'bar',
                height: 400,
                stacked: true,
                toolbar: {
                    show: false
                },
                zoom: {
                    enabled: true
                }
            },
            plotOptions: {
                bar: {
                    columnWidth: "35%",
                    horizontal: false,
                    borderRadius: 10,
                    borderRadiusApplication: 'end', // 'around', 'end'
                    borderRadiusWhenStacked: 'last', // 'all', 'last'
                    dataLabels: {
                        total: {
                            enabled: false,
                            style: {
                                fontSize: '13px',
                                fontWeight: 900,
                            }
                        }
                    }
                },
            },
            dataLabels: {
                enabled: false // Disable bar labels globally
            },
            grid: {
                show: true,
                borderColor: '#d5dbe7',
                strokeDashArray: 3,
                position: 'back', 
            },
            xaxis: {
                categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            },
            yaxis: {
                labels: {
                    formatter: function (value) {
                        return "$" + value + "Hr";
                    },
                    style: {
                        fontSize: "14px"
                    }
                },
            },
            legend: {
                show: false,
                position: 'top',
                offsetY: 0,
                horizontalAlign: 'start',
                markers: {
                    // shape: 'circle'
                    radius: 50,
                }
            },
            fill: {
                opacity: 1
            }
        };

        var chart = new ApexCharts(document.querySelector("#stackedColumnChart"), options);
        chart.render(); 
        $('.delete-btn').on('click', function () {
            $(this).closest('.event-item').addClass('d-none')
        });  
        let display = document.querySelector(".display");
        let days = document.querySelector(".days");
        let previous = document.querySelector(".left");
        let next = document.querySelector(".right");

        let date = new Date();

        let year = date.getFullYear();
        let month = date.getMonth();

        function displayCalendar() {
        const firstDay = new Date(year, month, 1);

        const lastDay = new Date(year, month + 1, 0);

        const firstDayIndex = firstDay.getDay(); //4

        const numberOfDays = lastDay.getDate(); //31

        let formattedDate = date.toLocaleString("en-US", {
            month: "long",
            year: "numeric"
        });

        display.innerHTML = `${formattedDate}`;

        for (let x = 1; x <= firstDayIndex; x++) {
            const div = document.createElement("div");
            div.innerHTML += "";

            days.appendChild(div);
        }

        for (let i = 1; i <= numberOfDays; i++) {
            let div = document.createElement("div");
            let currentDate = new Date(year, month, i);

            div.dataset.date = currentDate.toDateString();

            div.innerHTML += i;
            days.appendChild(div);
            if (
                currentDate.getFullYear() === new Date().getFullYear() &&
                currentDate.getMonth() === new Date().getMonth() &&
                currentDate.getDate() === new Date().getDate()
            ) {
                div.classList.add("current-date");
            }
        }
        } 
        displayCalendar();

        previous.addEventListener("click", () => {
            days.innerHTML = "";

            if (month < 0) {
                month = 11;
                year = year - 1;
            }
            month = month - 1;
            date.setMonth(month);
            displayCalendar();
        });

        next.addEventListener("click", () => {
            days.innerHTML = "";

            if (month > 11) {
                month = 0;
                year = year + 1;
            }

            month = month + 1;
            date.setMonth(month);

            displayCalendar();
        }); 

        



    </script>
    {{-- <script>
        $(document).ready(function () {

            $(document).on('keydown', '.translate', function (e) { 
                // Enter key
                if (e.keyCode === 13) {
                    e.preventDefault();

                    let inputText  = $(this).val().trim();
                    let targetLang = $(this).data('lang_key');
                    let currentEl  = $(this);

                    if (inputText === '' || !targetLang) return;

                    // English me hi chhodna ho to
                    if (targetLang === 'en') {
                        currentEl.val(inputText);
                        return;
                    }

                    $.ajax({
                    url: `https://translate.googleapis.com/translate_a/single?client=gtx&sl=en&tl=${targetLang}&dt=t&q=${encodeURIComponent(inputText)}`,
                        type: "GET",
                        dataType: "json",
                        data: {
                            client: "gtx",
                            sl: "en",
                            tl: targetLang,
                            dt: "t",
                            q: inputText
                        },
                        success: function (result) {
                            if (result && result[0] && result[0][0]) {
                                let translatedText = result[0][0][0];
                                currentEl.val(translatedText);
                            }
                        },
                        error: function () {
                            console.log('Translation failed');
                        }
                    });
                }

            });

        });
        </script> --}}
<script>
$(document).ready(function () {

    $(document).on('keydown', '.translate', function (e) {
        // ENTER key only
        if (e.keyCode !== 13) return;

        e.preventDefault();

        let inputText = $(this).val().trim();
        let currentEl = $(this);

        // selected language from dropdown
        let targetLang = $('#languageSelect').val(); 
        if (!inputText || !targetLang) return;

        // English selected → as it is
        if (targetLang === 'en') {
            currentEl.val(inputText);
            return;
        }
 
        $.ajax({
            url: `https://translate.googleapis.com/translate_a/single?client=gtx&sl=en&tl=${targetLang}&dt=t&q=${encodeURIComponent(inputText)}`,
            type: "GET",
            success: function (result) {
                if (result && result[0] && result[0][0]) {
                    currentEl.val(result[0][0][0]);
                }
            },
            error: function () {
                console.log('Translation failed');
            }
        });

    });

});
</script>

    @yield('scripts')
    
    </body> 
</html>