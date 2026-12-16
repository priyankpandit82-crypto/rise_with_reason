@extends('admin.layouts.main')
@section('title', 'Dashboard')
@section('content')
    <!-- push external head elements to head -->
    @push('head')
        <link rel="stylesheet" href="{{ asset('adm_assets/assets/plugins/weather-icons/css/weather-icons.min.css') }}">
        <link rel="stylesheet" href="{{ asset('adm_assets/assets/plugins/owl.carousel/dist/assets/owl.carousel.min.css') }}">
        <link rel="stylesheet" href="{{ asset('adm_assets/assets/plugins/owl.carousel/dist/assets/owl.theme.default.min.css') }}">
        <link rel="stylesheet" href="{{ asset('adm_assets/assets/plugins/chartist/dist/chartist.min.css') }}">
    @endpush
        <div class="container-fluid">
            <div class="row">
                <!-- page statustic chart start -->

                <div class="col-xl-3 col-md-6">
                    <div class="card card-red text-white">
                        <div class="card-block">
                            <div class="row align-items-center">
                                <div class="col-8">
                                    <h4 class="mb-0">{{ totalMembersadmin() }}</h4>
                                    <p class="mb-0">Total Members</p>
                                </div>
                                <div class="col-4 text-right">
                                    <i class="ik ik-shopping-cart f-30"></i>
                                </div>
                            </div>
                            <div id="Widget-line-chart1" class="chart-line chart-shadow"></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card card-blue text-white">
                        <div class="card-block">
                            <div class="row align-items-center">
                                <div class="col-8">
                                    <h4 class="mb-0">{{ totalActiveMembers() }}</h4>
                                    <p class="mb-0">Total Active </p>
                                </div>
                                <div class="col-4 text-right">
                                    <i class="ik ik-shopping-cart f-30"></i>
                                </div>
                            </div>
                            <div id="Widget-line-chart2" class="chart-line chart-shadow"></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card card-green text-white">
                        <div class="card-block">
                            <div class="row align-items-center">
                                <div class="col-8">
                                    <h4 class="mb-0">{{ totalTempMembers() }}</h4>
                                    <p class="mb-0">Total Inactive </p>
                                </div>
                                <div class="col-4 text-right">
                                    <i class="fas fa-cube f-30"></i>
                                </div>
                            </div>
                            <div id="Widget-line-chart3" class="chart-line chart-shadow"></div>
                        </div>
                    </div>
                </div>
                <div class="col-xl-3 col-md-6">
                    <div class="card card-yellow text-white">
                        <div class="card-block">
                            <div class="row align-items-center">
                                <div class="col-9">
                                    <h4 class="mb-0">{{ totalblockedMembers() }}</h4>
                                    <p class="mb-0">Total Blocked</p>
                                </div>
                                <div class="col-3 text-right">
                                    <i class="fas fa-cube f-30"></i>
                                </div>
                            </div>
                            <div id="Widget-line-chart4" class="chart-line chart-shadow"></div>
                        </div>
                    </div>
                </div>
                <!-------White Section-------->

                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="widget">
                        <div class="widget-body">
                            <h6>Today's Withdrawal</h6>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="state">
                                    <h4>${{ number_format(todaysWithdrawal(), 2) }}</h4>
                                </div>
                                <div class="icon">
                                    <i class="ik ik-mail"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="widget">
                        <div class="widget-body">
                            <h6>Total Withdrawal</h6>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="state">
                                    <h4>${{ number_format(totalWithdrawal(), 2) }}</h4>
                                </div>
                                <div class="icon">
                                    <i class="ik ik-zap"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="widget">
                        <div class="widget-body">
                            <h6>Todays Import Fund</h6>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="state">
                                    <h4>${{ number_format(todaysFundImported(), 2) }}</h4>
                                </div>
                                <div class="icon">
                                    <i class="ik ik-zap"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-3 col-md-6 col-sm-12">
                    <div class="widget">
                        <div class="widget-body">
                            <h6>Total Import Fund</h6>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="state">
                                    <h4>${{ number_format(totalFundImported(), 2) }}</h4>
                                </div>
                                <div class="icon">
                                    <i class="ik ik-zap"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-------White Section-------->
                <div class="col-lg-6 col-md-6 col-sm-12">
                    <div class="widget">
                        <div class="widget-body">
                            <h6>Total In Wallet</h6>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="state">
                                    <h4>${{ number_format(totalinWallet(), 2) }}</h4>
                                </div>
                                <div class="icon">
                                    <i class="ik ik-award"></i>
                                </div>
                            </div>
                            <small class="text-small mt-10 d-block">Total In Wallet Balance</small>
                        </div>
                        <div class="progress progress-sm">
                            <div class="progress-bar bg-danger" role="progressbar" aria-valuenow="62" aria-valuemin="0"
                                aria-valuemax="100" style="width: 62%;"></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-12">
                    <div class="widget">
                        <div class="widget-body">
                            <h6>Total In Deposit Wallet</h6>
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="state">
                                    <h4>${{ number_format(totalinFundWallet(), 2) }}</h4>
                                </div>
                                <div class="icon">
                                    <i class="ik ik-thumbs-up"></i>
                                </div>
                            </div>
                            <small class="text-small mt-10 d-block">Total In Deposit Wallet Balance</small>
                        </div>
                        <div class="progress progress-sm">
                            <div class="progress-bar bg-success" role="progressbar" aria-valuenow="78" aria-valuemin="0"
                                aria-valuemax="100" style="width: 78%;"></div>
                        </div>
                    </div>
                </div>

                @php
                    $totalIncomeAmount = (float) totalInc();
                    $incomeCards = [
                        [
                            'title' => 'Total Income',
                            'subtitle' => 'All Active Income Streams',
                            'value' => $totalIncomeAmount,
                            'accent' => '#007bff',
                            'text_class' => 'text-primary',
                            'bar_class' => 'bg-primary',
                            'icon' => 'ik ik-dollar-sign',
                            'is_total' => true,
                        ],
                        [
                            'title' => 'Global Single Leg Income',
                            'subtitle' => 'Total Global Single Leg Income',
                            'value' => (float) totalGlobalSingleLegInc(),
                            'accent' => '#2dce89',
                            'text_class' => 'text-success',
                            'bar_class' => 'bg-success',
                            'icon' => 'ik ik-trending-up',
                            'is_total' => false,
                        ],
                        [
                            'title' => 'Binary Income',
                            'subtitle' => 'Total Binary Income',
                            'value' => (float) totalBinaryInc(),
                            'accent' => '#19B5FE',
                            'text_class' => 'text-blue',
                            'bar_class' => 'bg-blue',
                            'icon' => 'ik ik-git-branch',
                            'is_total' => false,
                        ],
                        [
                            'title' => 'DAO Income',
                            'subtitle' => 'Total DAO Income',
                            'value' => (float) totalDaoInc(),
                            'accent' => '#17a2b8',
                            'text_class' => 'text-info',
                            'bar_class' => 'bg-info',
                            'icon' => 'ik ik-layers',
                            'is_total' => false,
                        ],
                        [
                            'title' => 'Recovery Income',
                            'subtitle' => 'Total Recovery Income',
                            'value' => (float) totalRecoveryInc(),
                            'accent' => '#f5365c',
                            'text_class' => 'text-danger',
                            'bar_class' => 'bg-danger',
                            'icon' => 'ik ik-refresh-cw',
                            'is_total' => false,
                        ],
                        [
                            'title' => 'Reward Income',
                            'subtitle' => 'Total Reward Income',
                            'value' => (float) totalRewardInc(),
                            'accent' => '#BF55EC',
                            'text_class' => 'text-purple',
                            'bar_class' => 'bg-purple',
                            'icon' => 'ik ik-star',
                            'is_total' => false,
                        ],
                        [
                            'title' => 'Level Income',
                            'subtitle' => 'Total Level Income',
                            'value' => (float) totalLevelInc(),
                            'accent' => '#3ec5d6',
                            'text_class' => 'text-aqua',
                            'bar_class' => 'bg-aqua',
                            'icon' => 'ik ik-layers',
                            'is_total' => false,
                        ],
                    ];
                @endphp

                @foreach ($incomeCards as $incomeCard)
                    @php
                        $incomePercent = $totalIncomeAmount > 0
                            ? ($incomeCard['is_total'] ? 100 : min(100, round(($incomeCard['value'] / $totalIncomeAmount) * 100, 1)))
                            : 0;
                    @endphp
                    <div class="{{ $incomeCard['is_total'] ? 'col-12' : 'col-12 col-md-6 col-xl-4' }} mb-4 d-flex">
                        <div class="widget mb-0 w-100 d-flex flex-column justify-content-between" style="border-top: 3px solid {{ $incomeCard['accent'] }};">
                            <div class="widget-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="pr-2">
                                        <h6 class="text-muted text-uppercase mb-2" style="font-size: 12px; letter-spacing: 0.4px; font-weight: 700;">{{ $incomeCard['title'] }}</h6>
                                        <h4 class="font-weight-bold mb-1 {{ $incomeCard['text_class'] }}">${{ number_format($incomeCard['value'], 2) }}</h4>
                                    </div>
                                    <div class="icon">
                                        <i class="{{ $incomeCard['icon'] }} {{ $incomeCard['text_class'] }}" style="font-size: 28px;"></i>
                                    </div>
                                </div>
                                <div class="d-flex justify-content-between align-items-center mt-3">
                                    <small class="text-muted">{{ $incomeCard['subtitle'] }}</small>
                                    <small class="font-weight-bold {{ $incomeCard['text_class'] }}">{{ number_format($incomePercent, $incomePercent == floor($incomePercent) ? 0 : 1) }}%</small>
                                </div>
                            </div>
                            <div class="progress progress-sm">
                                <div class="progress-bar {{ $incomeCard['bar_class'] }}" role="progressbar"
                                    aria-valuenow="{{ $incomePercent }}" aria-valuemin="0" aria-valuemax="100"
                                    style="width: {{ $incomePercent }}%;"></div>
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="col-12 col-md-6 col-lg-4 col-xl-4 mb-4 d-flex">
                    <div class="card card-red text-white w-100 mb-0">
                        <div class="card-block">
                            <div class="row align-items-center">
                                <div class="col-9">
                                    <h4 class="mb-0">$ {{ totalgrossAmount() }}</h4>
                                    <p class="mb-0">Withdrawal Gross Amount</p>
                                </div>
                                <div class="col-3 text-right">
                                    <i class="ik ik-user f-30"></i>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4 col-xl-4 mb-4 d-flex">
                    <div class="card card-blue text-white w-100 mb-0">
                        <div class="card-block">
                            <div class="row align-items-center">
                                <div class="col-9">
                                    <h4 class="mb-0">$ {{ totalnetAmount() }}</h4>
                                    <p class="mb-0">Withdrawal Net Amount</p>
                                </div>
                                <div class="col-3 text-right">
                                    <i class="ik ik-user f-30"></i>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-12 col-lg-4 col-xl-4 mb-4 d-flex">
                    <div class="card card-green text-white w-100 mb-0">
                        <div class="card-block">
                            <div class="row align-items-center">
                                <div class="col-9">
                                    <h4 class="mb-0">$ {{ totaldeductions() }}</h4>
                                    <p class="mb-0">Deduction on Withdrawal</p>
                                </div>
                                <div class="col-3 text-right">
                                    <i class="ik ik-user f-30"></i>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-xl-6 mb-4 d-flex">
                    <div class="card card-yellow text-white w-100 mb-0">
                        <div class="card-block">
                            <div class="row align-items-center">
                                <div class="col-9">
                                    <h4 class="mb-0">$ {{ number_format(totalDaoAmount(), 2) }}</h4>
                                    <p class="mb-0">Total DAO Activation ({{ totalDaoActiveCount() }} Active)</p>
                                </div>
                                <div class="col-3 text-right">
                                    <i class="ik ik-award f-30"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-xl-6 mb-4 d-flex">
                    <div class="card card-blue text-white w-100 mb-0">
                        <div class="card-block">
                            <div class="row align-items-center">
                                <div class="col-9">
                                    <h4 class="mb-0">{{ totalPoolEntries() }} Entries</h4>
                                    <p class="mb-0">Pool Members ({{ totalPoolQualified() }} Qualified · {{ totalPoolRebirths() }} Rebirths)</p>
                                </div>
                                <div class="col-3 text-right">
                                    <i class="ik ik-layers f-30"></i>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- page statustic chart end -->

            </div>
        </div>
        <!-- push external js -->
        @push('script')
            <script src="{{ asset('adm_assets/assets/plugins/owl.carousel/dist/owl.carousel.min.js') }}"></script>
            <script src="{{ asset('adm_assets/assets/plugins/chartist/dist/chartist.min.js') }}"></script>
            <script src="{{ asset('adm_assets/assets/plugins/flot-charts/jquery.flot.js') }}"></script>
            <!-- <script src="{{ asset('adm_assets/assets/plugins/flot-charts/jquery.flot.categories.js') }}"></script> -->
            <script src="{{ asset('plugins/flot-charts/curvedLines.js') }}"></script>
            <script src="{{ asset('adm_assets/assets/plugins/flot-charts/jquery.flot.tooltip.min.js') }}"></script>

            <script src="{{ asset('adm_assets/assets/plugins/amcharts/amcharts.js') }}"></script>
            <script src="{{ asset('adm_assets/assets/plugins/amcharts/serial.js') }}"></script>
            <script src="{{ asset('adm_assets/assets/plugins/amcharts/themes/light.js') }}"></script>


            <script src="{{ asset('adm_assets/assets/js/widget-statistic.js') }}"></script>
            <script src="{{ asset('adm_assets/assets/js/widget-data.js') }}"></script>
            <script src="{{ asset('adm_assets/assets/js/dashboard-charts.js') }}"></script>
            <script src="{{ asset('adm_assets/assets/js/widgets.js') }}"></script>
        @endpush
    @endsection
