@extends('layouts.admin.master')

@section('title', 'Profile')
@section('breadcrumb_parent', 'Admin')
@section('breadcrumb_current', 'Profile')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-xl-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Profile Information</h4>
                    <p class="f-m-light mt-1 mb-0">Update your account's profile information and email address.</p>
                </div>
                <div class="card-body">
                    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
                        @csrf
                    </form>

                    <form method="post" action="{{ route('profile.update') }}" class="row g-3">
                        @csrf
                        @method('patch')

                        <div class="col-12">
                            <label class="form-label" for="name">Name</label>
                            <input id="name" name="name" type="text" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name', $user->name) }}" required autocomplete="name" autofocus>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label class="form-label" for="email">Email</label>
                            <input id="email" name="email" type="email" class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email', $user->email) }}" required autocomplete="username">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror

                            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                                <p class="mt-2 mb-0 text-muted">
                                    Your email address is unverified.
                                    <button form="send-verification" class="btn btn-link p-0 align-baseline">
                                        Click here to re-send the verification email.
                                    </button>
                                </p>
                                @if (session('status') === 'verification-link-sent')
                                    <p class="mt-2 mb-0 text-success">A new verification link has been sent to your email address.</p>
                                @endif
                            @endif
                        </div>

                        <div class="col-12 d-flex align-items-center gap-3">
                            <button type="submit" class="btn btn-primary">Save</button>
                            @if (session('status') === 'profile-updated')
                                <span class="text-success">Saved.</span>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Update Password</h4>
                    <p class="f-m-light mt-1 mb-0">Ensure your account is using a long, random password to stay secure.</p>
                </div>
                <div class="card-body">
                    <form method="post" action="{{ route('password.update') }}" class="row g-3">
                        @csrf
                        @method('put')

                        <div class="col-12">
                            <label class="form-label" for="update_password_current_password">Current Password</label>
                            <input id="update_password_current_password" name="current_password" type="password"
                                   class="form-control @error('current_password', 'updatePassword') is-invalid @enderror"
                                   autocomplete="current-password">
                            @error('current_password', 'updatePassword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="update_password_password">New Password</label>
                            <input id="update_password_password" name="password" type="password"
                                   class="form-control @error('password', 'updatePassword') is-invalid @enderror"
                                   autocomplete="new-password">
                            @error('password', 'updatePassword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label" for="update_password_password_confirmation">Confirm Password</label>
                            <input id="update_password_password_confirmation" name="password_confirmation" type="password"
                                   class="form-control" autocomplete="new-password">
                        </div>

                        <div class="col-12 d-flex align-items-center gap-3">
                            <button type="submit" class="btn btn-primary">Save</button>
                            @if (session('status') === 'password-updated')
                                <span class="text-success">Saved.</span>
                            @endif
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">Delete Account</h4>
                    <p class="f-m-light mt-1 mb-0">Once your account is deleted, all of its resources and data will be permanently deleted.</p>
                </div>
                <div class="card-body">
                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#confirmUserDeletion">
                        Delete Account
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="confirmUserDeletion" tabindex="-1" aria-labelledby="confirmUserDeletionLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="post" action="{{ route('profile.destroy') }}" class="modal-content">
            @csrf
            @method('delete')
            <div class="modal-header">
                <h5 class="modal-title" id="confirmUserDeletionLabel">Are you sure you want to delete your account?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted">
                    Once your account is deleted, all of its resources and data will be permanently deleted.
                    Please enter your password to confirm.
                </p>
                <label class="form-label" for="password">Password</label>
                <input id="password" name="password" type="password"
                       class="form-control @error('password', 'userDeletion') is-invalid @enderror"
                       placeholder="Password">
                @error('password', 'userDeletion')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger">Delete Account</button>
            </div>
        </form>
    </div>
</div>
@endsection
