@extends('layouts.auth.authheader')

<!-- start reactjs or vue.js -->
<div id="app">

    <!-- Page Wrapper -->
    
            <div class="vh-100 d-flex justify-content-center align-items-center">
                
                    <div class="col-3 bg-white p-4">
                        <!-- start inner content area -->
                        <h6>Forgot Password!</h6>

                        <div class="row">

                            <div >
                                <p>Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.</p>
                            </div>

                            @if (session('status'))
                                <small class="text-primary text-sm mb-4">
                                    A new verification link has been sent to the email address you provided during registration.
                                </small>
                            @endif

                            @if (session('status') == 'verification-link-sent')
                                <div class="mb-4 font-medium text-sm text-green-600">
                                    {{ __('A new verification link has been sent to the email address you provided during registration.') }}
                                </div>
                            @endif

                            <form action="{{ route('verification.send') }}" method="POST" >
                                @csrf                  

                                <div class="d-grid">
                                    <button type="submit" id="submitbtn" class="btn btn-info rounded-0">Resend Verification Email</button>
                                </div> 

                                
                            </form>

                            <div class="mt-4 flex items-center justify-between">
                                <small>Don't have an action ?</small>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <a href="{{route('logout')}}" class="small" onclick="event.preventDefault(); this.closest('form').submit();" >Sign Out</a>
                                    <button type="submit" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                                        {{ __('Log Out') }}
                                    </button>
                                </form>
                            </div>

                        </div>
                        <!-- end inner content area -->
                    </div>
                
            </div>
    <!-- Page Wrapper -->


</div>
<!-- end reactjs or vue.js -->

@extends('layouts.aut.authfooter')
            
    







<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-600">
            {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button>
                    {{ __('Resend Verification Email') }}
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

             <button type="submit" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                {{ __('Log Out') }}
            </button>
        </form>
    </div>
</x-guest-layout>
