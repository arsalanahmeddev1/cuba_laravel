<x-guest-layout>
    <h1 class="font-serif text-3xl text-foreground">Verify email</h1>
    <p class="mt-2 mb-6 text-sm text-muted-foreground">
        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-accent">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between gap-3">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button>
                {{ __('Resend Verification Email') }}
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="link-underline text-sm text-muted-foreground hover:text-foreground">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
