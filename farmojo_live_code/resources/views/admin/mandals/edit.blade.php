@extends('admin.layouts.admin')

@section('content')
    <div class="container-fluid mt-4">
        <div class="row justify-content-center">
            <div class="col-12">
                <div class="card shadow">
                    <div class="card-header bg-success py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h3 class="card-title m-0 font-weight-bold text-primary">Edit Mandal</h3>
                            <div class="card-tools">
                                <a href="{{ route('mandals.index') }}" class="btn btn-success">
                                    <i class="fas fa-arrow-left"></i> Back to List
                                </a>
                            </div>
                        </div>
                    </div>
                    <form action="{{ route('mandals.update', $mandal) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="country_id">Country</label>
                                        <select name="country_id" id="country_id"
                                            class="form-control @error('country_id') is-invalid @enderror" required>
                                            <option value="">Select Country</option>
                                            @foreach ($countries as $country)
                                                <option value="{{ $country->id }}"
                                                    {{ old('country_id', $mandal->country_id) == $country->id ? 'selected' : '' }}>
                                                    {{ $country->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('country_id')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="states_id">State</label>
                                        <select name="states_id" id="states_id"
                                            class="form-control @error('states_id') is-invalid @enderror" required>
                                            <option value="">Select State</option>
                                            @foreach ($states as $state)
                                                <option value="{{ $state->id }}"
                                                    {{ old('states_id', $mandal->states_id) == $state->id ? 'selected' : '' }}>
                                                    {{ $state->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('states_id')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="district_id">District</label>
                                        <select name="district_id" id="district_id"
                                            class="form-control @error('district_id') is-invalid @enderror" required>
                                            <option value="">Select District</option>
                                            @foreach ($districts as $district)
                                                <option value="{{ $district->id }}"
                                                    {{ old('district_id', $mandal->district_id) == $district->id ? 'selected' : '' }}>
                                                    {{ $district->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('district_id')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="name">Mandal Name</label>
                                        <input type="text" name="name" id="name"
                                            class="form-control @error('name') is-invalid @enderror"
                                            value="{{ old('name', $mandal->name) }}" required
                                            placeholder="Enter mandal name">
                                        @error('name')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer bg-white">
                            <div class="d-flex justify-content-end">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save"></i> Update Mandal
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function() {
        $('#country_id').on('change', function() {
            var countryId = $(this).val();
            if (countryId) {
                $.ajax({
                    url: '/admin/get-states/' + countryId,
                    type: 'GET',
                    success: function(states) {
                        $('#states_id').empty();
                        $('#states_id').append('<option value="">Select State</option>');
                        $('#district_id').empty();
                        $('#district_id').append(
                            '<option value="">Select District</option>');
                        $.each(states, function(key, state) {
                            $('#states_id').append('<option value="' + state.id +
                                '">' + state.name + '</option>');
                        });
                        var oldStateId = '{{ old('states_id', $mandal->states_id) }}';
                        if (oldStateId) {
                            $('#states_id').val(oldStateId).trigger('change');
                        }
                    }
                });
            } else {
                $('#states_id').empty();
                $('#states_id').append('<option value="">Select State</option>');
                $('#district_id').empty();
                $('#district_id').append('<option value="">Select District</option>');
            }
        });
        $('#states_id').on('change', function() {
            var stateId = $(this).val();
            if (stateId) {
                $.ajax({
                    url: '/admin/get-districts/' + stateId,
                    type: 'GET',
                    success: function(districts) {
                        $('#district_id').empty();
                        $('#district_id').append(
                            '<option value="">Select District</option>');
                        $.each(districts, function(key, district) {
                            $('#district_id').append('<option value="' + district
                                .id + '">' + district.name + '</option>');
                        });
                        var oldDistrictId =
                            '{{ old('district_id', $mandal->district_id) }}';
                        if (oldDistrictId) {
                            $('#district_id').val(oldDistrictId);
                        }
                    }
                });
            } else {
                $('#district_id').empty();
                $('#district_id').append('<option value="">Select District</option>');
            }
        });

        if ($('#country_id').val()) {
            $('#country_id').trigger('change');
        }
    });
</script>
