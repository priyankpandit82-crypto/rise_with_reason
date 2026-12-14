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
                            <h5>{{ __($pageTitle) }}</h5>
                            <span>{{ __($subTitle) }}</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <nav class="breadcrumb-container" aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item">
                                <a href="#"><i class="ik ik-home"></i></a>
                            </li>
                            <li class="breadcrumb-item"><a href="#">{{ __('Admin') }}</a></li>
                            <li class="breadcrumb-item active" aria-current="page">{{ __($pageTitle) }}</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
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
                        <h3>{{ __($pageTitle) }}</h3>
                        <span class="ml-auto mr-0"><a href="{{ url('admin/funds/add-funds-details') }}"
                                class="btn btn-sm btn-primary text-white"> Funds Details</a></span>
                    </div>
                    <div class="card-body">
                        <form action="{{ route($routeName) }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="form-group">
                                <label>Master Memberid </label>
                                <input type="text" class="form-control" name="memberid" id="memberid"
                                    value="{{ old('memberid') }}" placeholder="Enter Master Memberid" required>
                                <span id="memMsg"></span>
                                @error('memberid')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>Wallet Type</label>
                                <select class="form-control" name="wallet_type" required>
                                    <option value="Fund Wallet" selected>P2P Wallet</option>
                                </select>
                                @error('wallet_type')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div class="form-group">
                                <label>Amount </label>
                                <input type="text" class="form-control" name="amount"
                                    value="{{ old('amount') }}" placeholder="{{ $amountPlaceholder }}" required>
                                @error('amount')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                            <div>
                                <input type="hidden" id="csrf" value="{{ csrf_token() }}">
                                <button type="submit" id="submitFundBtn" class="btn btn-primary float-right">Submit</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('script')
        <script src="{{ asset('adm_assets/assets/plugins/DataTables/datatables.min.js') }}"></script>
        <script src="{{ asset('adm_assets/assets/js/datatables.js') }}"></script>
        <script src="{{ asset('adm_assets/assets/js/form-components.js') }}"></script>
        <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
        <script>
            $(document).ready(function() {
                $('#memberid').on('input', function() {
                    var memberid = $.trim($(this).val());
                    var csrf = $('#csrf').val();

                    if (memberid === '') {
                        $('#memMsg').html('');
                        $('#submitFundBtn').prop('disabled', false);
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
                            $('#submitFundBtn').prop('disabled', Number(response['code']) !== 1);
                        }
                    });
                });
            });
        </script>
    @endpush
