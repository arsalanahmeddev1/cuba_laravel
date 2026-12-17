@extends('layouts.admin.master')
@section('title', 'Email Settings')
@section('breadcrumb_parent', 'Settings')
@section('breadcrumb_current', 'Email Settings')

@section('content')
<div class="card">
    <div class="card-header card-no-border">
        <h4 class="mb-0">Email Settings</h4>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('admin.settings.email.update') }}" novalidate>
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label" for="host">SMTP host</label>
                    <input class="form-control" type="text" id="host" name="host" value="{{ old('host', $settings->host) }}" placeholder="smtp.example.com">
                    <div class="invalid-feedback d-block" data-error-for="host"></div>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="port">Port</label>
                    <input class="form-control" type="number" id="port" name="port" value="{{ old('port', $settings->port) }}" placeholder="587">
                    <div class="invalid-feedback d-block" data-error-for="port"></div>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="username">Username</label>
                    <input class="form-control" type="text" id="username" name="username" value="{{ old('username', $settings->username) }}" autocomplete="off">
                    <div class="invalid-feedback d-block" data-error-for="username"></div>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="password">Password</label>
                    <input class="form-control" type="password" id="password" name="password" value="" autocomplete="new-password" placeholder="{{ filled($settings->password) ? 'Leave blank to keep current' : '' }}">
                    <div class="invalid-feedback d-block" data-error-for="password"></div>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="encryption">Encryption</label>
                    <select class="form-select" id="encryption" name="encryption">
                        @php $enc = old('encryption', $settings->encryption ?? ''); @endphp
                        <option value="" @selected($enc === '' || $enc === null)>None</option>
                        <option value="tls" @selected($enc === 'tls')>TLS</option>
                        <option value="ssl" @selected($enc === 'ssl')>SSL</option>
                    </select>
                    <div class="invalid-feedback d-block" data-error-for="encryption"></div>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="from_email">From email</label>
                    <input class="form-control" type="email" id="from_email" name="from_email" value="{{ old('from_email', $settings->from_email) }}">
                    <div class="invalid-feedback d-block" data-error-for="from_email"></div>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="from_name">From name</label>
                    <input class="form-control" type="text" id="from_name" name="from_name" value="{{ old('from_name', $settings->from_name) }}">
                    <div class="invalid-feedback d-block" data-error-for="from_name"></div>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="notification_email">Notification email</label>
                    <input class="form-control" type="email" id="notification_email" name="notification_email" value="{{ old('notification_email', $settings->notification_email) }}">
                    <div class="invalid-feedback d-block" data-error-for="notification_email"></div>
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Save</button>
            </div>
        </form>
    </div>
</div>
@endsection
