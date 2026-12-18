@extends('admin.layouts.main')
@section('title', 'Fake IDs')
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
                            <h5>{{ __('Fake IDs') }}</h5>
                            <span>{{ __('Generate Fake Member IDs under Left or Right Leg (Max 500)') }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <nav class="breadcrumb-container" aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="#"><i class="ik ik-home"></i></a></li>
                            <li class="breadcrumb-item"><a href="#">{{ __('Admin') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __('Fake IDs') }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-5">
                @if (session()->has('failedMsg'))
                    <div class="alert alert-danger" role="alert">
                        {{ session('failedMsg') }}
                    </div>
                @endif
                @if (session()->has('successMsg'))
                    <div class="alert alert-success" role="alert">
                        {{ session('successMsg') }}
                    </div>
                @endif
                <div class="card">
                    <div class="card-header">
                        <h3>{{ __('Generate Fake IDs') }}</h3>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.fakeIds.store') }}" method="post">
                            @csrf
                            <div class="form-group">
                                <label>{{ __('Member ID (Sponsor ID)') }}</label>
                                <input type="text" class="form-control" name="sponsorid" id="sponsorid"
                                    value="{{ old('sponsorid') }}" placeholder="Enter Member ID (e.g. QRB123456)" required>
                                <span id="memMsg"></span>
                                @error('sponsorid')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>{{ __('Position (Left / Right)') }}</label>
                                <select class="form-control" name="position" required>
                                    <option value="Left" {{ old('position', 'Left') === 'Left' ? 'selected' : '' }}>Left</option>
                                    <option value="Right" {{ old('position') === 'Right' ? 'selected' : '' }}>Right</option>
                                </select>
                                @error('position')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label>{{ __('Number of IDs (Min 1 - Max 500)') }}</label>
                                <input type="number" class="form-control" name="count" id="count"
                                    min="1" max="500" value="{{ old('count', 1) }}" placeholder="Enter count (1 - 500)" required>
                                @error('count')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>

                            <div>
                                <input type="hidden" id="csrf" value="{{ csrf_token() }}">
                                <button type="submit" id="fakeSubmitBtn" class="btn btn-primary float-right">
                                    {{ __('Generate Fake IDs') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-7">
                <div class="card">
                    <div class="card-header">
                        <h3>{{ __('Generated Fake IDs') }}</h3>
                    </div>
                    <div class="card-body px-4" style="overflow: auto">
                        @php $createdIds = session('createdIds', []); @endphp
                        @if (!empty($createdIds))
                            <p class="text-muted mb-3">
                                Sponsor: <strong>{{ session('fakeSponsor') }}</strong> &bull;
                                Position: <strong>{{ session('fakePosition') }}</strong> &bull;
                                Count: <strong>{{ count($createdIds) }}</strong>
                            </p>
                            <table id="data_table" class="table">
                                <thead>
                                    <tr>
                                        <th>{{ __('S.No') }}</th>
                                        <th>{{ __('Generated Member ID') }}</th>
                                        <th>{{ __('Sponsor ID') }}</th>
                                        <th>{{ __('Position') }}</th>
                                        <th>{{ __('Package') }}</th>
                                        <th>{{ __('Status') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($createdIds as $index => $genId)
                                        <tr>
                                            <td>{{ $index + 1 }}</td>
                                            <td><strong>{{ $genId }}</strong></td>
                                            <td>{{ session('fakeSponsor') }}</td>
                                            <td>{{ session('fakePosition') }}</td>
                                            <td>$ 20.00</td>
                                            <td><span class="badge badge-success">Active</span></td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @else
                            <div class="text-muted py-4 text-center">
                                Select a Member ID, Position (Left or Right), and Count (1 to 500) to generate Fake IDs.
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('script')
        <script src="{{ asset('adm_assets/assets/plugins/DataTables/datatables.min.js') }}"></script>
        <script src="{{ asset('adm_assets/assets/js/datatables.js') }}"></script>
        <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
        <script>
            $(document).ready(function() {
                $('#sponsorid').on('input', function() {
                    var memberid = $.trim($(this).val());
                    var csrf = $('#csrf').val();

                    if (memberid === '') {
                        $('#memMsg').html('');
                        $('#fakeSubmitBtn').prop('disabled', false);
                        return;
                    }

                    $.ajax({
                        url: '{{ route('admin.getMasterMember') }}',
                        type: 'POST',
                        data: {
                            'memberid': memberid,
                            _token: csrf,
                        },
                        success: function(response) {
                            $('#memMsg').html(response['data']);
                            $('#fakeSubmitBtn').prop('disabled', response['code'] != 1);
                        }
                    });
                });
            });
        </script>
    @endpush
@endsection
