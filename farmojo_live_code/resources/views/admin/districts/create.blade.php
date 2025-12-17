@extends('admin.layouts.admin')

@section('content')
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-success py-3">
                        <h4>Create District</h4>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('districts.store') }}" method="POST">
                            @csrf
                            <div class="form-group mb-3">
                                <label for="country_id">Country</label>
                                <select name="country_id" id="country_id"
                                    class="form-control @error('country_id') is-invalid @enderror"
                                   >
                                    <option value="">Select Country</option>
                                    @foreach ($countries as $country)
                                        <option value="{{ $country->id }}"
                                            {{ old('country_id') == $country->id ? 'selected' : '' }}>
                                            {{ $country->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('country_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="states_id">State</label>
                                <select name="states_id" id="states_id"
                                    class="form-control @error('states_id') is-invalid @enderror">
                                    {{-- name="state_id" id="state_id"> --}}
                                    <option value="">Select State</option>
                                </select>
                                @error('states_id')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group mb-3">
                                <label for="name">District Name</label>
                                <input type="text" name="name"
                                    class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
                                @error('name')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary">Create District</button>
                            <a href="{{ route('districts.index') }}" class="btn btn-secondary">Back</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $('#country_id').on('change', function() {
            var countryId = $(this).val();
            if (countryId) {
                $.ajax({
                    url: '/admin/get-states/' + countryId,
                    type: 'GET',
                    success: function(states) {
                        $('#states_id').empty();
                        $('#states_id').append('<option value="">Select State</option>');
                        $.each(states, function(key, state) {
                            $('#states_id').append('<option value="' + state.id + '">' + state
                                .name + '</option>');
                        });
                    }
                });
            } else {
                $('#states_id').empty();
                $('#states_id').append('<option value="">Select State</option>');
            }
        });
    </script>
@endsection
