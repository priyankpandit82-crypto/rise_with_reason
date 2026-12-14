@extends('admin.layouts.main')
@section('title', 'DAO Members')
@section('content')
    @push('head')
        <link rel="stylesheet" href="{{ asset('adm_assets/assets/plugins/DataTables/datatables.min.css') }}">
    @endpush
    <div class="container-fluid">
        <div class="page-header">
            <div class="row align-items-end">
                <div class="col-lg-8">
                    <div class="page-header-title">
                        <i class="ik ik-users bg-blue"></i>
                        <div class="d-inline">
                            <h5>{{ __('DAO Members') }}</h5>
                            <span>{{ __('All Active DAO Members (dao_status = 1)') }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <nav class="breadcrumb-container" aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#"><i class="ik ik-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="#">{{ __('Admin') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('DAO Members') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-12">
                @include('admin.partials.history-date-filter')
                <div class="card">
                    <div class="card-header"><h3>{{ __('DAO Members') }}</h3></div>
                    <div class="card-body px-5" style="overflow: auto">
                        <div class="responsive">
                            <table id="data_table" class="table">
                                <thead>
                                    <tr>
                                        <th>{{ __('S.No') }}</th>
                                        <th>{{ __('Joining Date') }}</th>
                                        <th>{{ __('Member ID') }}</th>
                                        <th>{{ __('Name') }}</th>
                                        <th>{{ __('Sponsor ID') }}</th>
                                        <th>{{ __('Email') }}</th>
                                        <th>{{ __('DAO Package') }}</th>
                                        <th>{{ __('DAO Self Biz') }}</th>
                                        <th>{{ __('DAO Team Biz') }}</th>
                                        <th>{{ __('DAO Status') }}</th>
                                        <th>{{ __('Account Status') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $i = 1; @endphp
                                    @foreach ($sdata as $list)
                                        @php
                                            $rowDate = data_get($list, 'created_at');
                                            $accStatus = data_get($list, 'status', 'Temp');
                                        @endphp
                                        <tr>
                                            <td>{{ $i }}</td>
                                            <td>{{ $rowDate ? date('d-m-Y', strtotime($rowDate)) : '-' }}</td>
                                            <td>{{ data_get($list, 'memberid') }}</td>
                                            <td>{{ data_get($list, 'name', '-') }}</td>
                                            <td>{{ data_get($list, 'sponsorid', '-') }}</td>
                                            <td>{{ data_get($list, 'email', '-') }}</td>
                                            <td>$ {{ number_format((float) data_get($list, 'dao_package', 0), 2) }}</td>
                                            <td>$ {{ number_format((float) data_get($list, 'dao_self_biz', 0), 2) }}</td>
                                            <td>$ {{ number_format((float) data_get($list, 'dao_team_biz', 0), 2) }}</td>
                                            <td><label class="btn btn-sm btn-success">{{ __('Active') }} (1)</label></td>
                                            <td>
                                                @if ($accStatus == 'Active')
                                                    <label class="btn btn-sm btn-success">{{ $accStatus }}</label>
                                                @else
                                                    <label class="btn btn-sm btn-danger">{{ $accStatus }}</label>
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
