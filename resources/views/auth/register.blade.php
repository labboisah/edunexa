<x-guest-layout>
    @section('title')
        Register
    @endsection
    @section('content')
        <div class="row">
            <div class="col-md-4"></div>
            <div class="col-md-4">
                <div class="card-body shadow">
                    <x-jet-authentication-card>
                        <x-slot name="logo">
                            <div class="text-center">
                                <img src="{{ asset('images/logo.png') }}" alt="Edunexa logo" width="100" height="100">
                            </div>
                            <h3 class="text-primary text-center">Create account</h3>
                        </x-slot>

                        <x-jet-validation-errors class="mb-4" />

                        <form method="POST" action="{{ route('register') }}">
                            @csrf

                            <div>
                                <x-jet-label for="name" value="{{ __('Name') }}" />
                                <x-jet-input id="name" class="form-control" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
                            </div>

                            <div class="mt-4">
                                <x-jet-label for="email" value="{{ __('Email') }}" />
                                <x-jet-input id="email" class="form-control" type="email" name="email" :value="old('email')" required autocomplete="username" />
                            </div>

                            <div class="mt-4">
                                <x-jet-label for="password" value="{{ __('Password') }}" />
                                <x-jet-input id="password" class="form-control" type="password" name="password" required autocomplete="new-password" />
                            </div>

                            <div class="mt-4">
                                <x-jet-label for="password_confirmation" value="{{ __('Confirm Password') }}" />
                                <x-jet-input id="password_confirmation" class="form-control" type="password" name="password_confirmation" required autocomplete="new-password" />
                            </div>

                            @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                                <div class="mt-4">
                                    <x-jet-label for="terms">
                                        <x-jet-checkbox name="terms" id="terms" required />
                                        <span class="ml-2 text-sm text-gray-600">
                                            {!! __('I agree to the :terms_of_service and :privacy_policy', [
                                                'terms_of_service' => '<a target="_blank" href="'.route('terms.show').'">'.__('Terms of Service').'</a>',
                                                'privacy_policy' => '<a target="_blank" href="'.route('policy.show').'">'.__('Privacy Policy').'</a>',
                                            ]) !!}
                                        </span>
                                    </x-jet-label>
                                </div>
                            @endif

                            <div class="flex items-center justify-end mt-4">
                                <a class="underline text-sm text-gray-600" href="{{ route('login') }}">{{ __('Already registered?') }}</a>
                                <x-jet-button class="ml-4 btn btn-primary">{{ __('Register') }}</x-jet-button>
                            </div>
                        </form>
                    </x-jet-authentication-card>
                </div>
            </div>
        </div>
    @endsection
</x-guest-layout>