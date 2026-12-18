@extends('member.layouts.main')
@section('title', 'DAO Income')
@section('container')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">
    <link href="https://cdn.datatables.net/2.1.5/css/dataTables.bootstrap5.css">

    <!-- MAIN-CONTENT -->

    <!-- Start::app-content -->
    <div class="main-content app-content">
        <div class="container-fluid">

            <!-- Start:: row-1 -->
            <div class="row justify-content-center">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                    <div class="mb-3 mt-5">
                        <h5 class="fw-medium mb-0">DAO Income</h5>
                        <div class="text-muted fs-13 op-8 mb-3">
                            DAO Section
                        </div>
                    </div>
                    <!-- Start::row-1 -->
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card custom-card">
                                <div class="top-left"></div>
                                <div class="top-right"></div>
                                <div class="bottom-left"></div>
                                <div class="bottom-right"></div>
                                <div class="card-header">
                                    <div class="card-title">DAO Income</div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table id="basic-datatable"
                                            class="table dataTable table-bordered text-nowrap w-100">
                                            <thead>
                                                <tr>
                                                    <th>{{ __('S.No') }}</th>
                                                    <th>{{ __('Date') }}</th>
                                                    <th>{{ __('Member ID') }}</th>
                                                    <th>{{ __('Master ID') }}</th>
                                                    <th>{{ __('Members') }}</th>
                                                    <th>{{ __('Monthly CTO') }}</th>
                                                    <th>{{ __('Total Amount') }}</th>
                                                    <th>{{ __('Amount') }}</th>
                                                    <th>{{ __('Status') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php
                                                    $i = 1;
                                                @endphp
                                                @foreach ($sData as $list)
                                                    @php
                                                        $rowStatus = $list['status'] ?? 'Paid';
                                                    @endphp
                                                    <tr>
                                                        <td>{{ $i }}</td>
                                                        <td>{{ !empty($list['created_at']) ? date('d-m-Y', strtotime($list['created_at'])) : '-' }}</td>
                                                        <td>{{ $list['memberid'] }}</td>
                                                        <td>{{ $list['masterid'] ?? '-' }}</td>
                                                        <td>{{ (int) ($list['members'] ?? 0) }}</td>
                                                        <td>$ {{ number_format((float) ($list['monthly_cto'] ?? 0), 2) }}</td>
                                                        <td>$ {{ number_format((float) ($list['total_amount'] ?? 0), 2) }}</td>
                                                        <td>$ {{ number_format((float) ($list['amount'] ?? 0), 2) }}</td>
                                                        <td>
                                                            @if ($rowStatus == 'Paid')
                                                                <label class="btn btn-sm btn-success">{{ $rowStatus }}</label>
                                                            @else
                                                                <label class="btn btn-sm btn-danger">{{ $rowStatus }}</label>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                    @php
                                                        $i++;
                                                    @endphp
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--End::row-1 -->
                </div>
            </div>
            <!-- End:: row-1 -->

        </div>
    </div>
    <!-- End::app-content -->

    <!-- END MAIN-CONTENT -->
    @push('user-scripts')
        <!-- Jquery Cdn -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

        <!-- Datatables Cdn -->
        <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
        <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
        <script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
        <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
        <script>
            new DataTable('#basic-datatable');
        </script>
        <!-- Internal Datatables JS -->
        <link rel="modulepreload" href="{{ asset('mem_assets/datatables-_3Z3Rdpk.js') }}" />
        <script type="module" src="{{ asset('mem_assets/datatables-_3Z3Rdpk.js') }}"></script>
    @endpush

@endsection
