@extends('admin.layouts.main')
@section('title', 'DAO Activation')
@section('content')
    @push('head')
        <link rel="stylesheet" href="{{ asset('adm_assets/assets/plugins/DataTables/datatables.min.css') }}">
    @endpush
    <div class="container-fluid">
        <div class="page-header">
            <div class="row align-items-end">
                <div class="col-lg-8">
                    <div class="page-header-title">
                        <i class="ik ik-award bg-blue"></i>
                        <div class="d-inline">
                            <h5>{{ __('DAO Activation') }}</h5>
                            <span>{{ __('All DAO Activation details') }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <nav class="breadcrumb-container" aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#"><i class="ik ik-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="#">{{ __('Admin') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('DAO Activation') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                @include('admin.partials.history-date-filter')
                <div class="card">
                    <div class="card-header"><h3>{{ __('DAO Activation Details') }}</h3></div>
                    <div class="card-body px-5" style="overflow: auto">
                        <div class="responsive">
                            <table id="data_table" class="table">
                                <thead>
                                    <tr>
                                        <th>{{ __('S.No') }}</th>
                                        <th>{{ __('Activation Date') }}</th>
                                        <th>{{ __('Member ID') }}</th>
                                        <th>{{ __('Name') }}</th>
                                        <th>{{ __('DAO Amount') }}</th>
                                        <th>{{ __('Package Type') }}</th>
                                        <th>{{ __('Status') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $i = 1; @endphp
                                    @foreach ($sdata as $list)
                                        @php
                                            $rowDate = data_get($list, 'created_at') ?? data_get($list, 'txn_date');
                                            $rowStatus = data_get($list, 'status', 'Active');
                                            $memberId = data_get($list, 'memberid');
                                            $memberName = $memberNames[$memberId] ?? '-';
                                        @endphp
                                        <tr>
                                            <td>{{ $i }}</td>
                                            <td>{{ $rowDate ? date('d-m-Y', strtotime($rowDate)) : '-' }}</td>
                                            <td>{{ $memberId }}</td>
                                            <td>{{ $memberName }}</td>
                                            <td>$ {{ number_format((float) data_get($list, 'package_value', 0), 2) }}</td>
                                            <td>{{ data_get($list, 'package_type', 'DAO') }}</td>
                                            <td>
                                                @if ($rowStatus == 'Active')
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
