@extends('member.layouts.main')
@section('title', 'Binary Income')
@section('container')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/css/bootstrap.min.css">
    <link href="https://cdn.datatables.net/2.1.5/css/dataTables.bootstrap5.css">
    <div class="main-content app-content">
        <div class="container-fluid">
            <div class="row justify-content-center">
                <div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
                    <div class="mb-4">
                        <h5 class="fw-medium mb-0">Binary Income</h5>
                        <div class="text-muted fs-13 op-8 mb-3">Earning Section</div>
                    </div>
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card custom-card">
                                <div class="top-left"></div>
                                <div class="top-right"></div>
                                <div class="bottom-left"></div>
                                <div class="bottom-right"></div>
                                <div class="card-header">
                                    <div class="card-title">Binary Income</div>
                                </div>
                                <div class="card-body">
                                    <div>
                                        <table id="basic-datatable"
                                            class="table dataTable table-bordered text-nowrap w-100">
                                            <thead>
                                                <tr>
                                                    <th>{{ __('S.No') }}</th>
                                                    <th>{{ __('Memberid') }}</th>
                                                    <th>{{ __('Master ID') }}</th>
                                                    <th>{{ __('Left Forwarded') }}</th>
                                                    <th>{{ __('Left New') }}</th>
                                                    <th>{{ __('Total Left') }}</th>
                                                    <th>{{ __('Right Forwarded') }}</th>
                                                    <th>{{ __('Right New') }}</th>
                                                    <th>{{ __('Total Right') }}</th>
                                                    <th>{{ __('Matching') }}</th>
                                                    <th>{{ __('Total Amount') }}</th>
                                                    <th>{{ __('Flushout') }}</th>
                                                    <th>{{ __('Amount') }}</th>
                                                    <th>{{ __('Forward Left') }}</th>
                                                    <th>{{ __('Forward Right') }}</th>
                                                    <th>{{ __('Status') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @php $i = 1; @endphp
                                                @foreach ($binaryData as $list)
                                                    @php $rowStatus = data_get($list, 'status', 'Paid'); @endphp
                                                    <tr>
                                                        <td>{{ $i }}</td>
                                                        <td>{{ data_get($list, 'memberid') }}</td>
                                                        <td>{{ data_get($list, 'masterid') ?: '-' }}</td>
                                                        <td>$
                                                            {{ number_format((float) data_get($list, 'left_forwarded', 0), 2) }}
                                                        </td>
                                                        <td>$
                                                            {{ number_format((float) data_get($list, 'left_new', 0), 2) }}
                                                        </td>
                                                        <td>$
                                                            {{ number_format((float) data_get($list, 'total_left', 0), 2) }}
                                                        </td>
                                                        <td>$
                                                            {{ number_format((float) data_get($list, 'right_forwarded', 0), 2) }}
                                                        </td>
                                                        <td>$
                                                            {{ number_format((float) data_get($list, 'right_new', 0), 2) }}
                                                        </td>
                                                        <td>$
                                                            {{ number_format((float) data_get($list, 'total_right', 0), 2) }}
                                                        </td>
                                                        <td>$
                                                            {{ number_format((float) data_get($list, 'matching', 0), 2) }}
                                                        </td>
                                                        <td>$
                                                            {{ number_format((float) data_get($list, 'total_amount', 0), 2) }}
                                                        </td>
                                                        <td>$
                                                            {{ number_format((float) data_get($list, 'flushout', 0), 2) }}
                                                        </td>
                                                        <td>$ {{ number_format((float) data_get($list, 'amount', 0), 2) }}
                                                        </td>
                                                        <td>$
                                                            {{ number_format((float) data_get($list, 'forward_left', 0), 2) }}
                                                        </td>
                                                        <td>$
                                                            {{ number_format((float) data_get($list, 'forward_right', 0), 2) }}
                                                        </td>
                                                        <td>
                                                            @if ($rowStatus == 'Paid')
                                                                <label
                                                                    class="btn btn-sm btn-success">{{ $rowStatus }}</label>
                                                            @else
                                                                <label
                                                                    class="btn btn-sm btn-danger">{{ $rowStatus }}</label>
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
        <script>
            new DataTable('#basic-datatable', {
                scrollX: true
            });
        </script>
        <link rel="modulepreload" href="{{ asset('mem_assets/datatables-_3Z3Rdpk.js') }}" />
        <script type="module" src="{{ asset('mem_assets/datatables-_3Z3Rdpk.js') }}"></script>
    @endpush
@endsection
