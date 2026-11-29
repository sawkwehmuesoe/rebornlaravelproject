@extends('layouts.auth.authheader')

<!-- start reactjs or vue.js -->
<div id="app">

    <!-- Page Wrapper -->
    
            <div class="vh-100 d-flex justify-content-center align-items-center">
                
                    <div class="col-3 bg-white p-4">
                        <!-- start inner content area -->
                        <h6>New Password!</h6>

                        <div class="row">                                                  

                            <form action="{{ route('password.store') }}" method="POST" >
                                @csrf

                                <!-- Password Reset Token -->
                                <input type="hidden" name="token" value="{{ $request->route('token') }}">
                                    
                                <!-- Email Address -->
                                <div class="form-group mb-3">                    
                                    <input type="email" name="email" id="email" class="form-control form-control-sm rounded-0" placeholder="Email" value="{{old('email',$request->email)}}" autofocus/>                                  
                                </div>
                                
                                {{-- Password  --}}
                                <div class="form-group mb-3">                    
                                    <input type="password" name="password" id="password" class="form-control form-control-sm rounded-0" placeholder="Enter your new passowrd" value="{{old('password')}}"/>                                  
                                </div>

                                {{-- Confirm Password --}}
                                <div class="form-group mb-3">                    
                                    <input type="password" name="password_confirmation" id="password_confirmation" class="form-control form-control-sm rounded-0" placeholder="Enter your confirm password" value="{{old('password')}}"/>                                  
                                </div>

                                <div class="d-grid">
                                    <button type="submit" id="submitbtn" class="btn btn-info rounded-0">Reset Password</button>
                                </div>      
                            </form>
                        </div>
                        <!-- end inner content area -->
                    </div>
                
            </div>
    <!-- Page Wrapper -->


</div>
<!-- end reactjs or vue.js -->

@extends('layouts.aut.authfooter')
            
    








<x-guest-layout>
    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                                type="password"
                                name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Reset Password') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
