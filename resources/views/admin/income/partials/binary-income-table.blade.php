    @push('head')
        <link rel="stylesheet" href="{{ asset('adm_assets/assets/plugins/DataTables/datatables.min.css') }}">
    @endpush
    <div class="container-fluid">
        <div class="page-header">
            <div class="row align-items-end">
                <div class="col-lg-8">
                    <div class="page-header-title">
                        <i class="ik ik-edit bg-blue"></i>
                        <div class="d-inline">
                            <h5>{{ $pageTitle ?? 'Binary Income' }}</h5>
                            <span>{{ $subTitle ?? 'Binary Income details' }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <nav class="breadcrumb-container" aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#"><i class="ik ik-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="#">{{ __('Admin') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ $pageTitle ?? 'Binary Income' }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                @include('admin.partials.history-date-filter')
                <div class="card">
                    <div class="card-header"><h3>{{ $pageTitle ?? 'Binary Income' }}</h3></div>
                    <div class="card-body px-5" style="overflow: auto">
                        <div class="responsive">
                            <table id="data_table" class="table">
                                <thead>
                                    <tr>
                                        <th>{{ __('S.No') }}</th>
                                        <th>{{ __('Date') }}</th>
                                        <th>{{ __('Member ID') }}</th>
                                        <th>{{ __('Master ID') }}</th>
                                        <th>{{ __('Left') }}</th>
                                        <th>{{ __('Right') }}</th>
                                        <th>{{ __('Matching') }}</th>
                                        <th>{{ __('Amount') }}</th>
                                        <th>{{ __('Status') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $i = 1; @endphp
                                    @foreach ($sdata as $list)
                                        @php
                                            $rowDate = data_get($list, 'closing_date') ?? data_get($list, 'created_at');
                                            $leftVal = data_get($list, 'left_new') ?? data_get($list, 'left') ?? data_get($list, 'total_left', 0);
                                            $rightVal = data_get($list, 'right_new') ?? data_get($list, 'right') ?? data_get($list, 'total_right', 0);
                                            $rowStatus = data_get($list, 'status', 'Paid');
                                        @endphp
                                        <tr>
                                            <td>{{ $i }}</td>
                                            <td>{{ $rowDate ? date('d-m-Y', strtotime($rowDate)) : '-' }}</td>
                                            <td>{{ data_get($list, 'memberid') }}</td>
                                            <td>{{ data_get($list, 'masterid') ?: '-' }}</td>
                                            <td>$ {{ number_format((float) $leftVal, 2) }}</td>
                                            <td>$ {{ number_format((float) $rightVal, 2) }}</td>
                                            <td>$ {{ number_format((float) data_get($list, 'matching', 0), 2) }}</td>
                                            <td>$ {{ number_format((float) data_get($list, 'amount', 0), 2) }}</td>
                                            <td>
                                                @if ($rowStatus == 'Paid')
                                                    <label class="btn btn-sm btn-success">{{ $rowStatus }}</label>
                                                @else
                                                    <label class="btn btn-sm btn-danger">{{ $rowStatus }}</label>
                                                @endif
                                            </td>
                                        </tr>
                                        @php $i++; @endphp
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('script')
        <script src="{{ asset('adm_assets/assets/plugins/DataTables/datatables.min.js') }}"></script>
        <script src="{{ asset('adm_assets/assets/js/datatables.js') }}"></script>
    @endpush
