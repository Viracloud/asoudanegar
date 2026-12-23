@extends('backend.layouts.app')
@section('title', __('common.profile'))

@section('content')
    <h1 class="h3 mb-4">{{ __('common.profile') }}</h1>

    <div class="row g-3">
        <div class="col-12 col-xl-6">
            <form method="POST" action="{{ route('profile.update') }}" class="card admin-form h-100">
                @csrf
                @method('PATCH')
                @include('backend.components.form-heading', [
                    'title' => __('profile.information'), 'description' => __('profile.update_name'),
                ])
                <div class="card-body">
                    <div class="card-custom-p d-grid gap-3">
                        <div>
                            @php($name = old('name', $user->name))
                            <label class="label-custom" for="name">{{ __('common.name') }}</label>
                            <input id="name" name="name" type="text" autocomplete="name" maxlength="255" required
                                value="{{ is_string($name) ? $name : $user->name }}"
                                @class(['form-control-custom', 'is-invalid' => $errors->has('name')])
                                @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                            @error('name')<div class="invalid-feedback" id="name-error">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label class="label-custom" for="email">{{ __('common.email') }}</label>
                            <input id="email" name="email" type="email" dir="ltr" autocomplete="username"
                                value="{{ $user->email }}" disabled
                                @class(['form-control-custom', 'is-invalid' => $errors->has('email')])
                                @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                            @error('email')<div class="invalid-feedback" id="email-error">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn-admin-primary">{{ __('common.save') }}</button>
                </div>
            </form>
        </div>

        <div class="col-12 col-xl-6">
            <form method="POST" action="{{ route('password.update') }}" class="card admin-form h-100">
                @csrf
                @method('PUT')
                @include('backend.components.form-heading', [
                    'title' => __('profile.update_password'), 'description' => __('profile.password_help'),
                ])
                <div class="card-body">
                    <div class="card-custom-p d-grid gap-3">
                        @foreach ([
                            'current_password' => ['profile.current_password', 'current-password'],
                            'password' => ['profile.new_password', 'new-password'],
                            'password_confirmation' => ['common.confirm_password', 'new-password'],
                        ] as $field => [$label, $autocomplete])
                            <div>
                                <label class="label-custom" for="{{ $field }}">{{ __($label) }}</label>
                                <input id="{{ $field }}" name="{{ $field }}" type="password" autocomplete="{{ $autocomplete }}" required
                                    @class(['form-control-custom', 'is-invalid' => $errors->updatePassword->has($field)])
                                    @error($field, 'updatePassword') aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror>
                                @error($field, 'updatePassword')
                                    <div class="invalid-feedback" id="{{ $field }}-error">{{ $message }}</div>
                                @enderror
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn-admin-primary">{{ __('common.save') }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection
