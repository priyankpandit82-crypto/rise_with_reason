    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">
    <link href="https://cdn.datatables.net/2.1.5/css/dataTables.bootstrap5.css">
    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                    <div class="mb-4">
                        <h5 class="fw-medium mb-0">{{ $pageTitle ?? 'Binary Income' }}</h5>
                        <div class="text-muted fs-13 op-8 mb-3">{{ $sectionSubtitle ?? 'Earning Section' }}</div>
                    </div>
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card custom-card">
                                <div class="top-left"></div><div class="top-right"></div>
                                <div class="bottom-left"></div><div class="bottom-right"></div>
                                <div class="card-header"><div class="card-title">{{ $cardTitle ?? $pageTitle ?? 'Binary Income' }}</div></div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table id="basic-datatable" class="table dataTable table-bordered text-nowrap w-100">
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
                                                @foreach ($binaryData as $list)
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
            </div>
        </div>
    </div>
    @push('user-scripts')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
        <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
        <script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
        <script>new DataTable('#basic-datatable');</script>
        <link rel="modulepreload" href="{{ asset('mem_assets/datatables-_3Z3Rdpk.js') }}" />
        <script type="module" src="{{ asset('mem_assets/datatables-_3Z3Rdpk.js') }}"></script>
    @endpush
