@extends('admin.layouts.admin')

@section('content')
<div class="container-fluid mt-4">
    <div class="row justify-content-center">
        <div class="col-md-10">

            {{-- Add spacing above the card --}}
            <div class="mb-3"></div>

            <div class="card shadow bg-success py-3">
                <div class="card-header position-relative" style="padding-top: 1.25rem; padding-bottom: 1.25rem;">
                    <h4 class="card-title m-0 text-success">Export Contact Details</h4>
                    <a href="{{ route('exportcontactform.index') }}"
                    class="btn btn-success btn-sm position-absolute"
                    style="top: 1.25rem; right: 1.5rem;">
                        <i class="fas fa-arrow-left"></i> Back
                    </a>
                </div>




                <div class="card-body">
                    <table class="table table-bordered">
                        <tr>
                            <th>Name</th>
                            <td>{{ $exportdata->name }}</td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $exportdata->email }}</td>
                        </tr>
                        <tr>
                            <th>Phone</th>
                            <td>{{ $exportdata->phone }}</td>
                        </tr>
                        <tr>
                            <th>City</th>
                            <td>{{ $exportdata->city }}</td>
                        </tr>
                        <tr>
                            <th>District</th>
                            <td>{{ $exportdata->district }}</td>
                        </tr>
                        <tr>
                            <th>State</th>
                            <td>{{ $exportdata->state }}</td>
                        </tr>
                        <tr>
                            <th>Exported before</th>
                            <td>{{ $exportdata->is_interested }}</td>
                        </tr>
                        <tr>
                            <th>Submitted On</th>
                            <td>{{ optional($exportdata->created_at)->format('d M Y h:i A') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
