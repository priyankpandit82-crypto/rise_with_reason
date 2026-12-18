@extends('admin.layouts.main')
@section('title', 'Recovery Income')
@section('content')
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
                            <h5>{{ __('Recovery Income') }}</h5>
                            <span>{{ __('Recovery Income details') }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <nav class="breadcrumb-container" aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#"><i class="ik ik-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="#">{{ __('Admin') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('Recovery Income') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                @include('admin.partials.history-date-filter')
                <div class="card">
                    <div class="card-header"><h3>{{ __('Recovery Income') }}</h3></div>
                    <div class="card-body px-5" style="overflow: auto">
                        <div class="responsive">
                            <table id="data_table" class="table">
                                <thead>
                                    <tr>
                                        <th>{{ __('S.No') }}</th>
                                        <th>{{ __('Date') }}</th>
                                        <th>{{ __('Member ID') }}</th>
                                        <th>{{ __('Master ID') }}</th>
                                        <th>{{ __('Package Amount') }}</th>
                                        <th>{{ __('Rate') }}</th>
                                        <th>{{ __('Installment') }}</th>
                                        <th>{{ __('Amount') }}</th>
                                        <th>{{ __('Total Recovered') }}</th>
                                        <th>{{ __('Status') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $i = 1; @endphp
                                    @foreach ($sdata as $list)
                                        @php
                                            $rowDate = data_get($list, 'created_at');
                                            $rowStatus = data_get($list, 'status', 'Paid');
                                        @endphp
                                        <tr>
                                            <td>{{ $i }}</td>
                                            <td>{{ $rowDate ? date('d-m-Y', strtotime($rowDate)) : '-' }}</td>
                                            <td>{{ data_get($list, 'memberid') }}</td>
                                            <td>{{ data_get($list, 'masterid') ?: '-' }}</td>
                                            <td>$ {{ number_format((float) data_get($list, 'package_amount', 0), 2) }}</td>
                                            <td>{{ number_format((float) data_get($list, 'rate', 5), 2) }} %</td>
                                            <td>{{ (int) data_get($list, 'installment', 1) }}</td>
                                            <td>$ {{ number_format((float) data_get($list, 'amount', 0), 2) }}</td>
                                            <td>$ {{ number_format((float) data_get($list, 'total_recovered', 0), 2) }}</td>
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
@endsection
